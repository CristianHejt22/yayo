<?php
// app/Models/ProductoModel.php

class ProductoModel {
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }

    public function getProductos(array $filters = []): array {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre,
                       COALESCE((SELECT SUM(v.stock) FROM producto_variantes v WHERE v.producto_id = p.id), 0) AS stock_total,
                       COALESCE((SELECT COUNT(*) FROM producto_variantes v WHERE v.producto_id = p.id), 0) AS variantes_count
                FROM productos p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['tipo']) && in_array($filters['tipo'], ['botines', 'ropa'], true)) {
            $sql .= ' AND p.tipo = :tipo';
            $params[':tipo'] = $filters['tipo'];
        }
        if (!empty($filters['categoria_id']) && (int)$filters['categoria_id'] > 0) {
            $sql .= ' AND p.categoria_id = :cat_id';
            $params[':cat_id'] = (int)$filters['categoria_id'];
        }
        if (!empty($filters['estado']) && in_array($filters['estado'], ['activo', 'pausado', 'oculto'], true)) {
            $sql .= ' AND p.estado_publicacion = :estado';
            $params[':estado'] = $filters['estado'];
        }
        if (!empty($filters['oferta'])) {
            $sql .= ' AND p.es_oferta = 1';
        }
        if (!empty($filters['stock'])) {
            $stockSub = 'COALESCE((SELECT SUM(v2.stock) FROM producto_variantes v2 WHERE v2.producto_id = p.id), 0)';
            if ($filters['stock'] === 'con_stock') {
                $sql .= " AND {$stockSub} > 0";
            } elseif ($filters['stock'] === 'stock_bajo') {
                $sql .= " AND {$stockSub} BETWEEN 1 AND 5";
            } elseif ($filters['stock'] === 'sin_stock') {
                $sql .= " AND {$stockSub} <= 0";
            }
        }
        if (!empty($filters['search'])) {
            $term = '%' . trim($filters['search']) . '%';
            $sql .= ' AND (p.nombre LIKE :q1 OR p.marca LIKE :q2 OR p.codigo LIKE :q3)';
            $params[':q1'] = $term;
            $params[':q2'] = $term;
            $params[':q3'] = $term;
        }

        $orderMap = [
            'recientes'   => 'p.fecha_creacion DESC, p.id DESC',
            'precio_asc'  => 'p.precio_lista ASC, p.id DESC',
            'precio_desc' => 'p.precio_lista DESC, p.id DESC',
            'stock_asc'   => 'stock_total ASC, p.id DESC',
            'nombre_asc'  => 'p.nombre ASC, p.id DESC',
        ];
        $orderBy = $orderMap[$filters['orden'] ?? 'recientes'] ?? $orderMap['recientes'];
        $sql .= ' ORDER BY ' . $orderBy;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getProductoById(int $id) {
        $stmt = $this->db->prepare('SELECT p.*, c.nombre AS categoria_nombre FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id WHERE p.id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function createProducto(array $data): int {
        $codigo = trim($data['codigo'] ?? '');
        if ($codigo === '') {
            $prefix = ($data['tipo'] ?? 'botines') === 'ropa' ? 'ROPA-' : 'BOT-';
            do {
                $codigo = strtoupper($prefix . substr(bin2hex(random_bytes(3)), 0, 6));
                $chk = $this->db->prepare('SELECT id FROM productos WHERE codigo = :c LIMIT 1');
                $chk->execute([':c' => $codigo]);
            } while ($chk->fetchColumn());
        }

        $sql = 'INSERT INTO productos (codigo, tipo, categoria_id, nombre, marca, descripcion, precio_lista, es_oferta, calificacion, badges_json, specs_json, imagen_principal, estado_publicacion, destacado)
                VALUES (:codigo, :tipo, :categoria_id, :nombre, :marca, :descripcion, :precio_lista, :es_oferta, :calificacion, :badges_json, :specs_json, :imagen_principal, :estado_publicacion, :destacado)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':codigo' => $codigo,
            ':tipo' => ($data['tipo'] ?? 'botines') === 'ropa' ? 'ropa' : 'botines',
            ':categoria_id' => !empty($data['categoria_id']) ? (int)$data['categoria_id'] : null,
            ':nombre' => trim($data['nombre']),
            ':marca' => trim($data['marca'] ?? ''),
            ':descripcion' => trim($data['descripcion'] ?? ''),
            ':precio_lista' => max(0, (float)($data['precio_lista'] ?? 0)),
            ':es_oferta' => !empty($data['es_oferta']) ? 1 : 0,
            ':calificacion' => max(1.0, min(5.0, (float)($data['calificacion'] ?? 5.0))),
            ':badges_json' => json_encode(array_values($data['badges'] ?? []), JSON_UNESCAPED_UNICODE),
            ':specs_json' => json_encode(array_values($data['specs'] ?? []), JSON_UNESCAPED_UNICODE),
            ':imagen_principal' => trim($data['imagen_principal'] ?? ''),
            ':estado_publicacion' => in_array($data['estado_publicacion'] ?? 'activo', ['activo', 'pausado', 'oculto'], true) ? $data['estado_publicacion'] : 'activo',
            ':destacado' => !empty($data['destacado']) ? 1 : 0,
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function updateProducto(int $id, array $data): bool {
        $sql = 'UPDATE productos SET
                    codigo = :codigo,
                    tipo = :tipo,
                    categoria_id = :categoria_id,
                    nombre = :nombre,
                    marca = :marca,
                    descripcion = :descripcion,
                    precio_lista = :precio_lista,
                    es_oferta = :es_oferta,
                    calificacion = :calificacion,
                    badges_json = :badges_json,
                    specs_json = :specs_json,
                    estado_publicacion = :estado_publicacion,
                    destacado = :destacado';

        $params = [
            ':codigo' => trim($data['codigo'] ?? '') ?: 'PRD-' . $id,
            ':tipo' => ($data['tipo'] ?? 'botines') === 'ropa' ? 'ropa' : 'botines',
            ':categoria_id' => !empty($data['categoria_id']) ? (int)$data['categoria_id'] : null,
            ':nombre' => trim($data['nombre']),
            ':marca' => trim($data['marca'] ?? ''),
            ':descripcion' => trim($data['descripcion'] ?? ''),
            ':precio_lista' => max(0, (float)($data['precio_lista'] ?? 0)),
            ':es_oferta' => !empty($data['es_oferta']) ? 1 : 0,
            ':calificacion' => max(1.0, min(5.0, (float)($data['calificacion'] ?? 5.0))),
            ':badges_json' => json_encode(array_values($data['badges'] ?? []), JSON_UNESCAPED_UNICODE),
            ':specs_json' => json_encode(array_values($data['specs'] ?? []), JSON_UNESCAPED_UNICODE),
            ':estado_publicacion' => in_array($data['estado_publicacion'] ?? 'activo', ['activo', 'pausado', 'oculto'], true) ? $data['estado_publicacion'] : 'activo',
            ':destacado' => !empty($data['destacado']) ? 1 : 0,
            ':id' => $id,
        ];

        if (array_key_exists('imagen_principal', $data) && $data['imagen_principal'] !== null) {
            $sql .= ', imagen_principal = :imagen_principal';
            $params[':imagen_principal'] = trim((string)$data['imagen_principal']);
        }

        $sql .= ' WHERE id = :id';
        return $this->db->prepare($sql)->execute($params);
    }

    public function deleteProducto(int $id): bool {
        return $this->db->prepare('DELETE FROM productos WHERE id = :id')->execute([':id' => $id]);
    }

    public function setImagenPrincipal(int $id, string $url): bool {
        $clean = trim($url);
        if ($id <= 0 || $clean === '') {
            return false;
        }
        return $this->db->prepare('UPDATE productos SET imagen_principal = :img WHERE id = :id')->execute([
            ':img' => $clean,
            ':id'  => $id,
        ]);
    }

    public function updateQuickFields(int $id, array $fields): bool {
        if ($id <= 0) {
            return false;
        }
        $sets = [];
        $params = [':id' => $id];

        if (isset($fields['estado_publicacion']) && in_array($fields['estado_publicacion'], ['activo', 'pausado', 'oculto'], true)) {
            $sets[] = 'estado_publicacion = :estado';
            $params[':estado'] = $fields['estado_publicacion'];
        }
        if (array_key_exists('es_oferta', $fields)) {
            $sets[] = 'es_oferta = :oferta';
            $params[':oferta'] = !empty($fields['es_oferta']) ? 1 : 0;
        }
        if (array_key_exists('destacado', $fields)) {
            $sets[] = 'destacado = :dest';
            $params[':dest'] = !empty($fields['destacado']) ? 1 : 0;
        }
        if (array_key_exists('precio_lista', $fields) && $fields['precio_lista'] !== '' && is_numeric($fields['precio_lista'])) {
            $sets[] = 'precio_lista = :precio';
            $params[':precio'] = max(0, round((float)$fields['precio_lista']));
        }

        if (empty($sets)) {
            return false;
        }
        $sql = 'UPDATE productos SET ' . implode(', ', $sets) . ' WHERE id = :id';
        return $this->db->prepare($sql)->execute($params);
    }

    public function bulkUpdate(array $ids, string $action, float $percent = 0.0): int {
        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $ids), static fn($x) => $x > 0)));
        if (empty($cleanIds)) {
            return 0;
        }
        $ph = implode(',', array_fill(0, count($cleanIds), '?'));

        switch ($action) {
            case 'activar':
            case 'pausar':
            case 'ocultar':
                $stateMap = ['activar' => 'activo', 'pausar' => 'pausado', 'ocultar' => 'oculto'];
                $stmt = $this->db->prepare("UPDATE productos SET estado_publicacion = ? WHERE id IN ({$ph})");
                $stmt->execute(array_merge([$stateMap[$action]], $cleanIds));
                return $stmt->rowCount();
            case 'oferta_on':
            case 'oferta_off':
                $val = $action === 'oferta_on' ? 1 : 0;
                $stmt = $this->db->prepare("UPDATE productos SET es_oferta = ? WHERE id IN ({$ph})");
                $stmt->execute(array_merge([$val], $cleanIds));
                return $stmt->rowCount();
            case 'destacado_on':
            case 'destacado_off':
                $val = $action === 'destacado_on' ? 1 : 0;
                $stmt = $this->db->prepare("UPDATE productos SET destacado = ? WHERE id IN ({$ph})");
                $stmt->execute(array_merge([$val], $cleanIds));
                return $stmt->rowCount();
            case 'ajuste_precio':
                $pct = max(-90.0, min(500.0, $percent));
                if (abs($pct) < 0.01) {
                    return 0;
                }
                $factor = 1.0 + ($pct / 100.0);
                $stmt = $this->db->prepare("UPDATE productos SET precio_lista = GREATEST(0, ROUND(precio_lista * ?)) WHERE id IN ({$ph})");
                $stmt->execute(array_merge([$factor], $cleanIds));
                return $stmt->rowCount();
            case 'eliminar':
                $stmt = $this->db->prepare("DELETE FROM productos WHERE id IN ({$ph})");
                $stmt->execute($cleanIds);
                return $stmt->rowCount();
            default:
                return 0;
        }
    }

    public function duplicateProducto(int $id): int {
        $src = $this->getProductoById($id);
        if (!$src) {
            return 0;
        }
        $startedTx = !$this->db->inTransaction();
        if ($startedTx) {
            $this->db->beginTransaction();
        }
        try {
            $newId = $this->createProducto([
                'codigo'             => '',
                'tipo'               => $src['tipo'] ?? 'botines',
                'categoria_id'       => $src['categoria_id'] ?? null,
                'nombre'             => mb_substr(trim((string)$src['nombre']), 0, 185) . ' (Copia)',
                'marca'              => $src['marca'] ?? '',
                'descripcion'        => $src['descripcion'] ?? '',
                'precio_lista'       => $src['precio_lista'] ?? 0,
                'es_oferta'          => !empty($src['es_oferta']),
                'calificacion'       => $src['calificacion'] ?? 5.0,
                'badges'             => json_decode($src['badges_json'] ?: '[]', true) ?: [],
                'specs'              => json_decode($src['specs_json'] ?: '[]', true) ?: [],
                'imagen_principal'   => $src['imagen_principal'] ?? '',
                'estado_publicacion' => 'pausado',
                'destacado'          => !empty($src['destacado']),
            ]);
            if ($newId > 0) {
                $this->db->prepare('INSERT INTO producto_tecnologias (producto_id, tecnologia_id) SELECT ?, tecnologia_id FROM producto_tecnologias WHERE producto_id = ?')
                    ->execute([$newId, $id]);
                $this->db->prepare('INSERT INTO producto_imagenes (producto_id, url_imagen, orden) SELECT ?, url_imagen, orden FROM producto_imagenes WHERE producto_id = ?')
                    ->execute([$newId, $id]);
                $this->db->prepare("INSERT INTO producto_variantes (producto_id, talle, color_id, color_nombre, color_hex, stock, sku)
                                    SELECT ?, talle, color_id, color_nombre, color_hex, stock,
                                           CASE WHEN sku IS NOT NULL AND sku <> '' THEN CONCAT(LEFT(sku, 80), '-C', ?) ELSE NULL END
                                    FROM producto_variantes WHERE producto_id = ?")
                    ->execute([$newId, $newId, $id]);
            }
            if ($startedTx) {
                $this->db->commit();
            }
            return $newId;
        } catch (Throwable $e) {
            if ($startedTx && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    // --- GALERÍA MULTI-IMAGEN ---
    public function getImagenes(int $producto_id): array {
        $stmt = $this->db->prepare('SELECT * FROM producto_imagenes WHERE producto_id = :pid ORDER BY orden ASC, id ASC');
        $stmt->execute([':pid' => $producto_id]);
        return $stmt->fetchAll();
    }

    public function addImagen(int $producto_id, string $url, int $orden = 0): bool {
        $stmt = $this->db->prepare('INSERT INTO producto_imagenes (producto_id, url_imagen, orden) VALUES (:pid, :url, :orden)');
        return $stmt->execute([':pid' => $producto_id, ':url' => trim($url), ':orden' => $orden]);
    }

    public function deleteImagen(int $img_id, int $producto_id): bool {
        return $this->db->prepare('DELETE FROM producto_imagenes WHERE id = :id AND producto_id = :pid')->execute([':id' => $img_id, ':pid' => $producto_id]);
    }

    // --- TECNOLOGÍAS / TAGS ---
    public function getTecnologiaIds(int $producto_id): array {
        $stmt = $this->db->prepare('SELECT tecnologia_id FROM producto_tecnologias WHERE producto_id = :pid');
        $stmt->execute([':pid' => $producto_id]);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    public function syncTecnologias(int $producto_id, array $techIds): void {
        $this->db->prepare('DELETE FROM producto_tecnologias WHERE producto_id = :pid')->execute([':pid' => $producto_id]);
        $stmt = $this->db->prepare('INSERT IGNORE INTO producto_tecnologias (producto_id, tecnologia_id) VALUES (:pid, :tid)');
        foreach ($techIds as $tid) {
            $tidInt = (int)$tid;
            if ($tidInt > 0) {
                $stmt->execute([':pid' => $producto_id, ':tid' => $tidInt]);
            }
        }
    }

    // --- HIDRATACIÓN COMPLETA PARA STOREFRONT / PLACAS ---
    public function getStorefrontCatalog(bool $onlyActive = true, bool $withReviews = true): array {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre, c.orden AS categoria_orden, c.descripcion AS categoria_descripcion
                FROM productos p
                LEFT JOIN categorias c ON p.categoria_id = c.id";
        if ($onlyActive) {
            $sql .= " WHERE p.estado_publicacion = 'activo'";
        }
        $sql .= " ORDER BY p.destacado DESC, p.fecha_creacion DESC, p.id DESC";
        $productos = $this->db->query($sql)->fetchAll();
        if (empty($productos)) {
            return [];
        }

        $ids = array_column($productos, 'id');
        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        // Galería
        $stmtImgs = $this->db->prepare("SELECT * FROM producto_imagenes WHERE producto_id IN ($placeholders) ORDER BY orden ASC, id ASC");
        $stmtImgs->execute($ids);
        $imgsByProd = [];
        foreach ($stmtImgs->fetchAll() as $img) {
            $imgsByProd[$img['producto_id']][] = resolveMediaUrl($img['url_imagen']);
        }

        // Tecnologías
        $stmtTech = $this->db->prepare("SELECT pt.producto_id, t.nombre FROM producto_tecnologias pt JOIN tecnologias t ON pt.tecnologia_id = t.id WHERE pt.producto_id IN ($placeholders) AND t.activo = 1 ORDER BY t.orden ASC");
        $stmtTech->execute($ids);
        $techByProd = [];
        foreach ($stmtTech->fetchAll() as $t) {
            $techByProd[$t['producto_id']][] = $t['nombre'];
        }

        // Variantes
        $stmtVar = $this->db->prepare("SELECT * FROM producto_variantes WHERE producto_id IN ($placeholders) ORDER BY id ASC");
        $stmtVar->execute($ids);
        $varsByProd = [];
        foreach ($stmtVar->fetchAll() as $v) {
            $varsByProd[$v['producto_id']][] = $v;
        }

        // Reseñas aprobadas
        $revsByProd = [];
        if ($withReviews) {
            $stmtRev = $this->db->prepare("SELECT * FROM resenas WHERE producto_id IN ($placeholders) AND aprobado = 1 ORDER BY fecha_creacion DESC");
            $stmtRev->execute($ids);
            foreach ($stmtRev->fetchAll() as $r) {
                $revsByProd[$r['producto_id']][] = [
                    'name' => $r['autor'],
                    'stars' => (int)$r['estrellas'],
                    'text' => $r['comentario'],
                    'date' => date('d/m/Y', strtotime($r['fecha_creacion'])),
                ];
            }
        }

        $catalog = [];
        foreach ($productos as $p) {
            $pid = (int)$p['id'];
            $images = [];
            if (!empty($p['imagen_principal'])) {
                $images[] = resolveMediaUrl($p['imagen_principal']);
            }
            foreach (($imgsByProd[$pid] ?? []) as $extraImg) {
                if ($extraImg !== '' && !in_array($extraImg, $images, true)) {
                    $images[] = $extraImg;
                }
            }

            $variants = $varsByProd[$pid] ?? [];
            $colors = [];
            $sizes = [];
            $colorImages = [];
            $totalStock = 0;
            $variantMatrix = [];
            foreach ($variants as $v) {
                $st = (int)$v['stock'];
                $totalStock += $st;
                if (!in_array($v['color_nombre'], $colors, true)) {
                    $colors[] = $v['color_nombre'];
                }
                if (!in_array($v['talle'], $sizes, true)) {
                    $sizes[] = $v['talle'];
                }
                $varImg = !empty($v['imagen_url']) ? resolveMediaUrl((string)$v['imagen_url']) : '';
                if ($varImg !== '') {
                    if (!in_array($varImg, $images, true)) {
                        $images[] = $varImg;
                    }
                    if (!isset($colorImages[$v['color_nombre']])) {
                        $colorImages[$v['color_nombre']] = $varImg;
                    }
                }
                $variantMatrix[] = [
                    'id' => (int)$v['id'],
                    'talle' => $v['talle'],
                    'color' => $v['color_nombre'],
                    'hex' => $v['color_hex'],
                    'img' => $varImg,
                    'stock' => $st,
                    'sku' => $v['sku'],
                ];
            }

            $badges = json_decode($p['badges_json'] ?: '[]', true);
            $specs = json_decode($p['specs_json'] ?: '[]', true);

            $catalog[] = [
                'id' => (string)$pid,
                'dbId' => $pid,
                'codigo' => $p['codigo'],
                'type' => $p['tipo'],
                'name' => $p['nombre'],
                'marca' => $p['marca'],
                'categoryId' => !empty($p['categoria_id']) ? (int)$p['categoria_id'] : 0,
                'category' => $p['categoria_nombre'] ?: ($p['tipo'] === 'ropa' ? 'Ropa Deportiva' : 'Botines'),
                'categoryOrder' => isset($p['categoria_orden']) ? (int)$p['categoria_orden'] : 9999,
                'categoryDesc' => (string)($p['categoria_descripcion'] ?? ''),
                'isFeatured' => !empty($p['destacado']),
                'listPrice' => (float)$p['precio_lista'],
                'isOffer' => (bool)$p['es_oferta'],
                'rating' => (float)$p['calificacion'],
                'badges' => is_array($badges) ? $badges : [],
                'tags' => $techByProd[$pid] ?? [],
                'colors' => $colors,
                'colorImages' => $colorImages,
                'sizes' => $sizes,
                'variants' => $variantMatrix,
                'totalStock' => $totalStock,
                'images' => $images,
                'ogImage' => !empty($p['og_imagen_url']) ? resolveMediaUrl((string)$p['og_imagen_url']) : '',
                'desc' => $p['descripcion'] ?? '',
                'specs' => is_array($specs) ? $specs : [],
                'reviews' => $revsByProd[$pid] ?? [],
            ];
        }

        return $catalog;
    }
}
