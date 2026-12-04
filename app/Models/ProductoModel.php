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
        if (!empty($filters['estado']) && in_array($filters['estado'], ['activo', 'pausado', 'oculto'], true)) {
            $sql .= ' AND p.estado_publicacion = :estado';
            $params[':estado'] = $filters['estado'];
        }
        if (!empty($filters['oferta'])) {
            $sql .= ' AND p.es_oferta = 1';
        }
        if (!empty($filters['search'])) {
            $sql .= ' AND (p.nombre LIKE :q OR p.marca LIKE :q OR p.codigo LIKE :q)';
            $params[':q'] = '%' . trim($filters['search']) . '%';
        }

        $sql .= ' ORDER BY p.fecha_creacion DESC, p.id DESC';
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
        $sql = "SELECT p.*, c.nombre AS categoria_nombre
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
                $variantMatrix[] = [
                    'id' => (int)$v['id'],
                    'talle' => $v['talle'],
                    'color' => $v['color_nombre'],
                    'hex' => $v['color_hex'],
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
                'category' => $p['categoria_nombre'] ?: ($p['tipo'] === 'ropa' ? 'Ropa Deportiva' : 'Botines'),
                'listPrice' => (float)$p['precio_lista'],
                'isOffer' => (bool)$p['es_oferta'],
                'rating' => (float)$p['calificacion'],
                'badges' => is_array($badges) ? $badges : [],
                'tags' => $techByProd[$pid] ?? [],
                'colors' => $colors,
                'sizes' => $sizes,
                'variants' => $variantMatrix,
                'totalStock' => $totalStock,
                'images' => $images,
                'desc' => $p['descripcion'] ?? '',
                'specs' => is_array($specs) ? $specs : [],
                'reviews' => $revsByProd[$pid] ?? [],
            ];
        }

        return $catalog;
    }
}
