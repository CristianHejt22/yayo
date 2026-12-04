<?php
// app/Models/TaxonomyModel.php

class TaxonomyModel {
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }

    // --- CATEGORÍAS ---
    public function getCategorias(bool $onlyActive = false, ?string $tipo = null): array {
        $sql = 'SELECT c.*, (SELECT COUNT(*) FROM productos p WHERE p.categoria_id = c.id) AS total_productos FROM categorias c WHERE 1=1';
        $params = [];
        if ($onlyActive) {
            $sql .= ' AND c.activo = 1';
        }
        if ($tipo !== null && in_array($tipo, ['botines', 'ropa'], true)) {
            $sql .= ' AND c.tipo = :tipo';
            $params[':tipo'] = $tipo;
        }
        $sql .= ' ORDER BY c.tipo ASC, c.orden ASC, c.nombre ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getCategoriaById(int $id) {
        $stmt = $this->db->prepare('SELECT * FROM categorias WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    private function ensureUniqueCategoriaSlug(string $baseSlug, ?int $ignoreId = null): string {
        $slug = $baseSlug ?: 'categoria';
        $candidate = $slug;
        $n = 2;
        while (true) {
            if ($ignoreId !== null) {
                $stmt = $this->db->prepare('SELECT id FROM categorias WHERE slug = :s AND id <> :id LIMIT 1');
                $stmt->execute([':s' => $candidate, ':id' => $ignoreId]);
            } else {
                $stmt = $this->db->prepare('SELECT id FROM categorias WHERE slug = :s LIMIT 1');
                $stmt->execute([':s' => $candidate]);
            }
            if (!$stmt->fetchColumn()) {
                return $candidate;
            }
            $candidate = $slug . '-' . $n;
            $n++;
        }
    }

    public function createCategoria(array $data): bool {
        $nombre = trim($data['nombre'] ?? '');
        $rawSlug = trim($data['slug'] ?? '') ?: slugify($nombre);
        $slug = $this->ensureUniqueCategoriaSlug(slugify($rawSlug));
        $stmt = $this->db->prepare('INSERT INTO categorias (tipo, nombre, slug, descripcion, orden, activo) VALUES (:tipo, :nombre, :slug, :desc, :orden, :activo)');
        return $stmt->execute([
            ':tipo'   => ($data['tipo'] ?? 'botines') === 'ropa' ? 'ropa' : 'botines',
            ':nombre' => $nombre,
            ':slug'   => $slug,
            ':desc'   => trim($data['descripcion'] ?? ''),
            ':orden'  => (int)($data['orden'] ?? 0),
            ':activo' => !empty($data['activo']) ? 1 : 0,
        ]);
    }

    public function updateCategoria(int $id, array $data): bool {
        $nombre = trim($data['nombre'] ?? '');
        $rawSlug = trim($data['slug'] ?? '') ?: slugify($nombre);
        $slug = $this->ensureUniqueCategoriaSlug(slugify($rawSlug), $id);
        $stmt = $this->db->prepare('UPDATE categorias SET tipo = :tipo, nombre = :nombre, slug = :slug, descripcion = :desc, orden = :orden, activo = :activo WHERE id = :id');
        return $stmt->execute([
            ':tipo'   => ($data['tipo'] ?? 'botines') === 'ropa' ? 'ropa' : 'botines',
            ':nombre' => $nombre,
            ':slug'   => $slug,
            ':desc'   => trim($data['descripcion'] ?? ''),
            ':orden'  => (int)($data['orden'] ?? 0),
            ':activo' => !empty($data['activo']) ? 1 : 0,
            ':id'     => $id,
        ]);
    }

    public function deleteCategoria(int $id): bool {
        return $this->db->prepare('DELETE FROM categorias WHERE id = :id')->execute([':id' => $id]);
    }

    // --- COLORES ---
    public function getColores(bool $onlyActive = false): array {
        $sql = 'SELECT * FROM colores';
        if ($onlyActive) {
            $sql .= ' WHERE activo = 1';
        }
        $sql .= ' ORDER BY orden ASC, nombre ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function getColorById(int $id) {
        $stmt = $this->db->prepare('SELECT * FROM colores WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function createColor(array $data): bool {
        $stmt = $this->db->prepare('INSERT INTO colores (nombre, hex_color, orden, activo) VALUES (:nombre, :hex, :orden, :activo)');
        return $stmt->execute([
            ':nombre' => trim($data['nombre']),
            ':hex'    => trim($data['hex_color'] ?? '#111115'),
            ':orden'  => (int)($data['orden'] ?? 0),
            ':activo' => !empty($data['activo']) ? 1 : 0,
        ]);
    }

    public function updateColor(int $id, array $data): bool {
        $stmt = $this->db->prepare('UPDATE colores SET nombre = :nombre, hex_color = :hex, orden = :orden, activo = :activo WHERE id = :id');
        return $stmt->execute([
            ':nombre' => trim($data['nombre']),
            ':hex'    => trim($data['hex_color'] ?? '#111115'),
            ':orden'  => (int)($data['orden'] ?? 0),
            ':activo' => !empty($data['activo']) ? 1 : 0,
            ':id'     => $id,
        ]);
    }

    public function deleteColor(int $id): bool {
        return $this->db->prepare('DELETE FROM colores WHERE id = :id')->execute([':id' => $id]);
    }

    // --- TECNOLOGÍAS / TAGS ---
    public function getTecnologias(bool $onlyActive = false): array {
        $sql = 'SELECT * FROM tecnologias';
        if ($onlyActive) {
            $sql .= ' WHERE activo = 1';
        }
        $sql .= ' ORDER BY orden ASC, nombre ASC';
        return $this->db->query($sql)->fetchAll();
    }

    public function createTecnologia(array $data): bool {
        $stmt = $this->db->prepare('INSERT INTO tecnologias (nombre, orden, activo) VALUES (:nombre, :orden, :activo)');
        return $stmt->execute([
            ':nombre' => trim($data['nombre']),
            ':orden'  => (int)($data['orden'] ?? 0),
            ':activo' => !empty($data['activo']) ? 1 : 0,
        ]);
    }

    public function updateTecnologia(int $id, array $data): bool {
        $stmt = $this->db->prepare('UPDATE tecnologias SET nombre = :nombre, orden = :orden, activo = :activo WHERE id = :id');
        return $stmt->execute([
            ':nombre' => trim($data['nombre']),
            ':orden'  => (int)($data['orden'] ?? 0),
            ':activo' => !empty($data['activo']) ? 1 : 0,
            ':id'     => $id,
        ]);
    }

    public function deleteTecnologia(int $id): bool {
        return $this->db->prepare('DELETE FROM tecnologias WHERE id = :id')->execute([':id' => $id]);
    }
}
