<?php
// app/Models/CuponModel.php

class CuponModel {
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }

    public function getAll(): array {
        return $this->db->query('SELECT * FROM cupones ORDER BY id DESC')->fetchAll();
    }

    public function getByCodigo(string $codigo) {
        $stmt = $this->db->prepare('SELECT * FROM cupones WHERE UPPER(codigo) = UPPER(:cod) LIMIT 1');
        $stmt->execute([':cod' => trim($codigo)]);
        return $stmt->fetch();
    }

    public function validateForSubtotal(string $codigo, float $subtotal): array {
        $cupon = $this->getByCodigo($codigo);
        if (!$cupon || empty($cupon['activo'])) {
            return ['valid' => false, 'message' => 'Cupón inválido o inactivo.'];
        }
        if (!empty($cupon['fecha_expiracion']) && strtotime($cupon['fecha_expiracion'] . ' 23:59:59') < time()) {
            return ['valid' => false, 'message' => 'Este cupón ha expirado.'];
        }
        if ($cupon['usos_maximos'] !== null && (int)$cupon['usos_actuales'] >= (int)$cupon['usos_maximos']) {
            return ['valid' => false, 'message' => 'Este cupón alcanzó el límite de usos.'];
        }
        if ($subtotal < (float)$cupon['monto_minimo']) {
            return ['valid' => false, 'message' => 'El monto mínimo para este cupón es ' . formatARS($cupon['monto_minimo']) . '.'];
        }
        return [
            'valid' => true,
            'codigo' => $cupon['codigo'],
            'porcentaje' => (float)$cupon['porcentaje_descuento'],
            'cupon' => $cupon,
        ];
    }

    public function incrementUsage(string $codigo): void {
        $this->db->prepare('UPDATE cupones SET usos_actuales = usos_actuales + 1 WHERE UPPER(codigo) = UPPER(:cod)')->execute([':cod' => trim($codigo)]);
    }

    public function create(array $data): bool {
        $sql = 'INSERT INTO cupones (codigo, descripcion, porcentaje_descuento, monto_minimo, usos_maximos, fecha_expiracion, activo)
                VALUES (:cod, :desc, :pct, :min, :max, :exp, :act)';
        return $this->db->prepare($sql)->execute([
            ':cod'  => strtoupper(trim($data['codigo'])),
            ':desc' => trim($data['descripcion'] ?? ''),
            ':pct'  => max(1, min(100, (float)($data['porcentaje_descuento'] ?? 10))),
            ':min'  => max(0, (float)($data['monto_minimo'] ?? 0)),
            ':max'  => !empty($data['usos_maximos']) ? (int)$data['usos_maximos'] : null,
            ':exp'  => !empty($data['fecha_expiracion']) ? $data['fecha_expiracion'] : null,
            ':act'  => !empty($data['activo']) ? 1 : 0,
        ]);
    }

    public function update(int $id, array $data): bool {
        $sql = 'UPDATE cupones SET codigo = :cod, descripcion = :desc, porcentaje_descuento = :pct, monto_minimo = :min, usos_maximos = :max, fecha_expiracion = :exp, activo = :act WHERE id = :id';
        return $this->db->prepare($sql)->execute([
            ':cod'  => strtoupper(trim($data['codigo'])),
            ':desc' => trim($data['descripcion'] ?? ''),
            ':pct'  => max(1, min(100, (float)($data['porcentaje_descuento'] ?? 10))),
            ':min'  => max(0, (float)($data['monto_minimo'] ?? 0)),
            ':max'  => !empty($data['usos_maximos']) ? (int)$data['usos_maximos'] : null,
            ':exp'  => !empty($data['fecha_expiracion']) ? $data['fecha_expiracion'] : null,
            ':act'  => !empty($data['activo']) ? 1 : 0,
            ':id'   => $id,
        ]);
    }

    public function delete(int $id): bool {
        return $this->db->prepare('DELETE FROM cupones WHERE id = :id')->execute([':id' => $id]);
    }
}
