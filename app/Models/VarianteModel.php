<?php
// app/Models/VarianteModel.php

class VarianteModel {
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }

    public function getVariantesByProducto(int $producto_id): array {
        $stmt = $this->db->prepare('SELECT * FROM producto_variantes WHERE producto_id = :pid ORDER BY color_nombre ASC, talle ASC, id ASC');
        $stmt->execute([':pid' => $producto_id]);
        $rows = $stmt->fetchAll();
        $sizeRank = ['XS' => 1, 'S' => 2, 'M' => 3, 'L' => 4, 'XL' => 5, 'XXL' => 6, 'XXXL' => 7, 'ÚNICO' => 8, 'UNICO' => 8];
        usort($rows, static function (array $a, array $b) use ($sizeRank): int {
            $cmpColor = strnatcasecmp((string)$a['color_nombre'], (string)$b['color_nombre']);
            if ($cmpColor !== 0) {
                return $cmpColor;
            }
            $ta = strtoupper(trim((string)$a['talle']));
            $tb = strtoupper(trim((string)$b['talle']));
            if (isset($sizeRank[$ta], $sizeRank[$tb])) {
                return $sizeRank[$ta] <=> $sizeRank[$tb];
            }
            return strnatcasecmp($ta, $tb);
        });
        return $rows;
    }

    public function getVarianteById(int $id) {
        $stmt = $this->db->prepare('SELECT * FROM producto_variantes WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function createVariante(array $data, bool $replaceStock = false): bool {
        $colorNombre = trim($data['color_nombre'] ?? '');
        $colorHex = trim($data['color_hex'] ?? '#111115');
        $colorId = !empty($data['color_id']) ? (int)$data['color_id'] : null;
        $imagenUrl = trim((string)($data['imagen_url'] ?? ''));

        if ($colorId) {
            $cStmt = $this->db->prepare('SELECT nombre, hex_color FROM colores WHERE id = :id LIMIT 1');
            $cStmt->execute([':id' => $colorId]);
            if ($cRow = $cStmt->fetch()) {
                $colorNombre = $cRow['nombre'];
                $colorHex = $cRow['hex_color'];
            }
        }
        if ($colorNombre === '') {
            $colorNombre = 'Único';
        }

        $stockExpr = $replaceStock ? 'VALUES(stock)' : 'stock + VALUES(stock)';
        $sql = "INSERT INTO producto_variantes (producto_id, talle, color_id, color_nombre, color_hex, imagen_url, stock, sku)
                VALUES (:pid, :talle, :cid, :cnombre, :chex, :img, :stock, :sku)
                ON DUPLICATE KEY UPDATE stock = {$stockExpr}, color_id = COALESCE(VALUES(color_id), color_id), color_hex = VALUES(color_hex), imagen_url = COALESCE(NULLIF(VALUES(imagen_url), ''), imagen_url), sku = COALESCE(NULLIF(VALUES(sku), ''), sku)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':pid'     => (int)$data['producto_id'],
            ':talle'   => trim($data['talle']),
            ':cid'     => $colorId,
            ':cnombre' => $colorNombre,
            ':chex'    => $colorHex,
            ':img'     => $imagenUrl !== '' ? $imagenUrl : null,
            ':stock'   => max(0, (int)($data['stock'] ?? 0)),
            ':sku'     => trim($data['sku'] ?? '') ?: null,
        ]);
    }

    public function bulkUpdateStock(int $productoId, array $rows): int {
        if ($productoId <= 0 || empty($rows)) {
            return 0;
        }
        $stmt = $this->db->prepare('UPDATE producto_variantes SET stock = :stock, sku = :sku WHERE id = :id AND producto_id = :pid');
        $updated = 0;
        $startedTx = !$this->db->inTransaction();
        if ($startedTx) {
            $this->db->beginTransaction();
        }
        try {
            foreach ($rows as $varId => $info) {
                $id = (int)$varId;
                if ($id <= 0 || !is_array($info)) {
                    continue;
                }
                $stmt->execute([
                    ':stock' => max(0, (int)($info['stock'] ?? 0)),
                    ':sku'   => trim((string)($info['sku'] ?? '')) ?: null,
                    ':id'    => $id,
                    ':pid'   => $productoId,
                ]);
                $updated++;
            }
            if ($startedTx) {
                $this->db->commit();
            }
            return $updated;
        } catch (Throwable $e) {
            if ($startedTx && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function updateVariante(int $id, array $data): bool {
        $colorNombre = trim($data['color_nombre'] ?? '');
        $colorHex = trim($data['color_hex'] ?? '#111115');
        $colorId = !empty($data['color_id']) ? (int)$data['color_id'] : null;

        if ($colorId) {
            $cStmt = $this->db->prepare('SELECT nombre, hex_color FROM colores WHERE id = :id LIMIT 1');
            $cStmt->execute([':id' => $colorId]);
            if ($cRow = $cStmt->fetch()) {
                $colorNombre = $cRow['nombre'];
                $colorHex = $cRow['hex_color'];
            }
        }

        $sql = 'UPDATE producto_variantes SET talle = :talle, color_id = :cid, color_nombre = :cnombre, color_hex = :chex, stock = :stock, sku = :sku';
        $params = [
            ':talle'   => trim($data['talle']),
            ':cid'     => $colorId,
            ':cnombre' => $colorNombre,
            ':chex'    => $colorHex,
            ':stock'   => max(0, (int)($data['stock'] ?? 0)),
            ':sku'     => trim($data['sku'] ?? '') ?: null,
            ':id'      => $id,
        ];
        if (array_key_exists('imagen_url', $data)) {
            $img = trim((string)($data['imagen_url'] ?? ''));
            $sql .= ', imagen_url = :img';
            $params[':img'] = $img !== '' ? $img : null;
        }
        $sql .= ' WHERE id = :id';
        return $this->db->prepare($sql)->execute($params);
    }

    public function syncImagenByColor(int $productoId, string $colorNombre, ?string $imagenUrl): void {
        $cleanName = trim($colorNombre);
        $cleanImg = trim((string)($imagenUrl ?? ''));
        if ($productoId <= 0 || $cleanName === '' || $cleanImg === '') {
            return;
        }
        $stmt = $this->db->prepare('UPDATE producto_variantes SET imagen_url = :img WHERE producto_id = :pid AND color_nombre = :cnombre');
        $stmt->execute([
            ':img'     => $cleanImg,
            ':pid'     => $productoId,
            ':cnombre' => $cleanName,
        ]);
    }

    public function deleteVariante(int $id): bool {
        return $this->db->prepare('DELETE FROM producto_variantes WHERE id = :id')->execute([':id' => $id]);
    }

    public function decrementStock(int $variante_id, int $qty): bool {
        $stmt = $this->db->prepare('UPDATE producto_variantes SET stock = GREATEST(0, stock - :qty) WHERE id = :id AND stock >= :qty_check');
        $stmt->execute([':qty' => $qty, ':id' => $variante_id, ':qty_check' => $qty]);
        return $stmt->rowCount() > 0;
    }

    public function getLowStockVariantes(int $threshold = 5, int $limit = 8): array {
        $stmt = $this->db->prepare("SELECT v.*, p.nombre AS producto_nombre, p.codigo
                                    FROM producto_variantes v
                                    JOIN productos p ON v.producto_id = p.id
                                    WHERE v.stock <= :th
                                    ORDER BY v.stock ASC, p.nombre ASC
                                    LIMIT :lim");
        $stmt->bindValue(':th', $threshold, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
