<?php
// app/Models/ClienteModel.php

class ClienteModel {
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }

    public function getClientes(): array {
        $sql = "SELECT c.*,
                       COUNT(p.id) AS total_pedidos,
                       COALESCE(SUM(CASE WHEN p.estado_pago = 'pagado' THEN p.total ELSE 0 END), 0) AS total_gastado
                FROM clientes c
                LEFT JOIN pedidos p ON c.id = p.cliente_id
                GROUP BY c.id
                ORDER BY c.fecha_registro DESC";
        return $this->db->query($sql)->fetchAll();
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
        $sql = 'UPDATE clientes SET nombre = :nombre, telefono = :telefono, dni = :dni, direccion = :direccion, codigo_postal = :cp, localidad = :localidad WHERE id = :id';
        return $this->db->prepare($sql)->execute([
            ':nombre'    => trim($data['nombre']),
            ':telefono'  => trim($data['telefono'] ?? ''),
            ':dni'       => trim($data['dni'] ?? ''),
            ':direccion' => trim($data['direccion'] ?? ''),
            ':cp'        => trim($data['codigo_postal'] ?? ''),
            ':localidad' => trim($data['localidad'] ?? ''),
            ':id'        => $id,
        ]);
    }
}
