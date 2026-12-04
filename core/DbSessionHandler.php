<?php
// core/DbSessionHandler.php

class DbSessionHandler implements SessionHandlerInterface {
    private PDO $db;
    private string $lastReadId = '';
    private string $lastReadData = '';
    private bool $missingTableHandled = false;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function open(string $path, string $name): bool {
        return true;
    }

    public function close(): bool {
        return true;
    }

    private function ensureSessionsTableIfStoreExists(): bool {
        if ($this->missingTableHandled) {
            return false;
        }
        $this->missingTableHandled = true;
        try {
            $hasConfig = (bool)$this->db->query("SHOW TABLES LIKE 'tienda_config'")->fetchColumn();
            if (!$hasConfig) {
                return false;
            }
            $this->db->exec(
                'CREATE TABLE IF NOT EXISTS app_sessions (
                    id VARCHAR(128) NOT NULL PRIMARY KEY,
                    data MEDIUMTEXT NOT NULL,
                    last_access TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    KEY idx_sessions_last_access (last_access)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
            );
            return true;
        } catch (Throwable $e) {
            return false;
        }
    }

    public function read(string $id): string|false {
        $this->lastReadId = $id;
        try {
            $stmt = $this->db->prepare('SELECT data FROM app_sessions WHERE id = :id LIMIT 1');
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->lastReadData = $row ? (string)$row['data'] : '';
            return $this->lastReadData;
        } catch (Throwable $e) {
            if (strpos($e->getMessage(), '42S02') !== false) {
                $this->ensureSessionsTableIfStoreExists();
            }
            $this->lastReadData = '';
            return '';
        }
    }

    public function write(string $id, string $data): bool {
        // Evitar escrituras SQL en visitantes anónimos sin sesión o cuando el payload no cambió
        if ($data === '' && $this->lastReadData === '') {
            return true;
        }
        if ($id === $this->lastReadId && $data === $this->lastReadData && mt_rand(1, 20) !== 1) {
            return true;
        }

        try {
            $stmt = $this->db->prepare(
                'INSERT INTO app_sessions (id, data, last_access) VALUES (:id, :data, NOW())
                 ON DUPLICATE KEY UPDATE data = VALUES(data), last_access = NOW()'
            );
            $ok = $stmt->execute([':id' => $id, ':data' => $data]);
            if ($ok) {
                $this->lastReadId = $id;
                $this->lastReadData = $data;
            }
            return $ok;
        } catch (Throwable $e) {
            if (strpos($e->getMessage(), '42S02') !== false && $this->ensureSessionsTableIfStoreExists()) {
                try {
                    $stmt = $this->db->prepare(
                        'INSERT INTO app_sessions (id, data, last_access) VALUES (:id, :data, NOW())
                         ON DUPLICATE KEY UPDATE data = VALUES(data), last_access = NOW()'
                    );
                    return $stmt->execute([':id' => $id, ':data' => $data]);
                } catch (Throwable $e2) {
                    return false;
                }
            }
            return false;
        }
    }

    public function destroy(string $id): bool {
        $this->lastReadId = '';
        $this->lastReadData = '';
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
