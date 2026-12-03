<?php
// app/Models/UsuarioAdminModel.php

class UsuarioAdminModel {
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }

    public function getByEmail(string $email) {
        $stmt = $this->db->prepare('SELECT * FROM usuarios_admin WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => trim($email)]);
        return $stmt->fetch();
    }

    public function getById(int $id) {
        $stmt = $this->db->prepare('SELECT id, nombre, email, rol, activo, ultimo_acceso, fecha_creacion FROM usuarios_admin WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function getAll(): array {
        return $this->db->query('SELECT id, nombre, email, rol, activo, ultimo_acceso, fecha_creacion FROM usuarios_admin ORDER BY id ASC')->fetchAll();
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare('INSERT INTO usuarios_admin (nombre, email, password_hash, rol, activo) VALUES (:nombre, :email, :hash, :rol, :activo)');
        return $stmt->execute([
            ':nombre' => trim($data['nombre']),
            ':email'  => trim($data['email']),
            ':hash'   => password_hash($data['password'], PASSWORD_BCRYPT),
            ':rol'    => in_array($data['rol'] ?? 'editor', ['superadmin', 'editor', 'operador'], true) ? $data['rol'] : 'editor',
            ':activo' => !empty($data['activo']) ? 1 : 0,
        ]);
    }

    public function update(int $id, array $data): bool {
        $sql = 'UPDATE usuarios_admin SET nombre = :nombre, email = :email, rol = :rol, activo = :activo';
        $params = [
            ':nombre' => trim($data['nombre']),
            ':email'  => trim($data['email']),
            ':rol'    => in_array($data['rol'] ?? 'editor', ['superadmin', 'editor', 'operador'], true) ? $data['rol'] : 'editor',
            ':activo' => !empty($data['activo']) ? 1 : 0,
            ':id'     => $id,
        ];

        if (!empty($data['password'])) {
            $sql .= ', password_hash = :hash';
            $params[':hash'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }

        $sql .= ' WHERE id = :id';
        return $this->db->prepare($sql)->execute($params);
    }

    public function updateLastLogin(int $id): void {
        $this->db->prepare('UPDATE usuarios_admin SET ultimo_acceso = NOW() WHERE id = :id')->execute([':id' => $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM usuarios_admin WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
