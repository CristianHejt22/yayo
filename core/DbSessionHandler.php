<?php
// core/DbSessionHandler.php

class DbSessionHandler implements SessionHandlerInterface {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function open(string $path, string $name): bool {
        return true;
    }

    public function close(): bool {
        return true;
    }

    public function read(string $id): string|false {
        try {
            $stmt = $this->db->prepare('SELECT data FROM app_sessions WHERE id = :id LIMIT 1');
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ? (string)$row['data'] : '';
        } catch (Throwable $e) {
            return '';
        }
    }

    public function write(string $id, string $data): bool {
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO app_sessions (id, data, last_access) VALUES (:id, :data, NOW())
                 ON DUPLICATE KEY UPDATE data = VALUES(data), last_access = NOW()'
            );
            return $stmt->execute([':id' => $id, ':data' => $data]);
        } catch (Throwable $e) {
            return false;
        }
    }

    public function destroy(string $id): bool {
        try {
            return $this->db->prepare('DELETE FROM app_sessions WHERE id = :id')->execute([':id' => $id]);
        } catch (Throwable $e) {
            return false;
        }
    }

    public function gc(int $max_lifetime): int|false {
        try {
            $stmt = $this->db->prepare('DELETE FROM app_sessions WHERE last_access < DATE_SUB(NOW(), INTERVAL :ttl SECOND)');
            $stmt->bindValue(':ttl', $max_lifetime, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->rowCount();
        } catch (Throwable $e) {
            return false;
        }
    }
}
