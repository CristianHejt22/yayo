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
        return $stmt->fetchAll();
    }

    public function getVarianteById(int $id) {
        $stmt = $this->db->prepare('SELECT * FROM producto_variantes WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function createVariante(array $data): bool {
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

        $sql = 'INSERT INTO producto_variantes (producto_id, talle, color_id, color_nombre, color_hex, stock, sku)
                VALUES (:pid, :talle, :cid, :cnombre, :chex, :stock, :sku)
                ON DUPLICATE KEY UPDATE stock = stock + VALUES(stock), color_id = COALESCE(VALUES(color_id), color_id), color_hex = VALUES(color_hex), sku = COALESCE(NULLIF(VALUES(sku), \'\'), sku)';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':pid'     => (int)$data['producto_id'],
            ':talle'   => trim($data['talle']),
            ':cid'     => $colorId,
            ':cnombre' => $colorNombre,
            ':chex'    => $colorHex,
            ':stock'   => max(0, (int)($data['stock'] ?? 0)),
            ':sku'     => trim($data['sku'] ?? '') ?: null,
        ]);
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

        $sql = 'UPDATE producto_variantes SET talle = :talle, color_id = :cid, color_nombre = :cnombre, color_hex = :chex, stock = :stock, sku = :sku WHERE id = :id';
        return $this->db->prepare($sql)->execute([
            ':talle'   => trim($data['talle']),
            ':cid'     => $colorId,
            ':cnombre' => $colorNombre,
            ':chex'    => $colorHex,
            ':stock'   => max(0, (int)($data['stock'] ?? 0)),
            ':sku'     => trim($data['sku'] ?? '') ?: null,
            ':id'      => $id,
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
