<?php
// app/Models/ClienteModel.php

class ClienteModel {
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }

    public function getClientes(?string $search = null): array {
        $sql = "SELECT c.*,
                       COUNT(p.id) AS total_pedidos,
                       COALESCE(SUM(CASE WHEN p.estado_pago = 'pagado' THEN p.total ELSE 0 END), 0) AS total_gastado
                FROM clientes c
                LEFT JOIN pedidos p ON c.id = p.cliente_id
                WHERE 1=1";
        $params = [];
        $q = trim((string)($search ?? ''));
        if ($q !== '') {
            $term = '%' . $q . '%';
            $sql .= ' AND (c.nombre LIKE :q1 OR c.email LIKE :q2 OR c.telefono LIKE :q3 OR c.dni LIKE :q4 OR c.localidad LIKE :q5)';
            $params[':q1'] = $term;
            $params[':q2'] = $term;
            $params[':q3'] = $term;
            $params[':q4'] = $term;
            $params[':q5'] = $term;
        }
        $sql .= ' GROUP BY c.id ORDER BY c.fecha_registro DESC, c.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getClienteById(int $id) {
        $stmt = $this->db->prepare('SELECT * FROM clientes WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function getClienteByEmail(string $email) {
        $stmt = $this->db->prepare('SELECT * FROM clientes WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => trim($email)]);
        return $stmt->fetch();
    }

    public function createCliente(array $data): int {
        $sql = 'INSERT INTO clientes (nombre, email, telefono, dni, direccion, codigo_postal, localidad)
                VALUES (:nombre, :email, :telefono, :dni, :direccion, :cp, :localidad)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':nombre'    => trim($data['nombre']),
            ':email'     => trim($data['email']),
            ':telefono'  => trim($data['telefono'] ?? ''),
            ':dni'       => trim($data['dni'] ?? ''),
            ':direccion' => trim($data['direccion'] ?? ''),
            ':cp'        => trim($data['codigo_postal'] ?? ''),
            ':localidad' => trim($data['localidad'] ?? ''),
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function updateCliente(int $id, array $data): bool {
        $sql = "UPDATE clientes SET nombre = :nombre, email = COALESCE(NULLIF(:email, ''), email), telefono = :telefono, dni = :dni, direccion = :direccion, codigo_postal = :cp, localidad = :localidad WHERE id = :id";
        return $this->db->prepare($sql)->execute([
            ':nombre'    => trim($data['nombre']),
            ':email'     => trim($data['email'] ?? ''),
            ':telefono'  => trim($data['telefono'] ?? ''),
            ':dni'       => trim($data['dni'] ?? ''),
            ':direccion' => trim($data['direccion'] ?? ''),
            ':cp'        => trim($data['codigo_postal'] ?? ''),
            ':localidad' => trim($data['localidad'] ?? ''),
            ':id'        => $id,
        ]);
    }

    public function deleteCliente(int $id): bool {
        return $this->db->prepare('DELETE FROM clientes WHERE id = :id')->execute([':id' => $id]);
    }
}
