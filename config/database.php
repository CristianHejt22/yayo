<?php
// config/database.php

class Database {
    private static ?PDO $sharedConn = null;
    private static ?string $lastError = null;
    private static bool $schemaChecked = false;
    private string $host = 'localhost';
    private string $port = '3306';
    private string $db_name = 'tienda_calzado';
    private string $username = 'root';
    private string $password = '';
    private bool $forceSsl = false;
    private ?string $sslCaPath = null;
    private bool $sslVerify = false;
    private bool $hasCloudConfig = false;
    public ?PDO $conn = null;

    public function __construct() {
        $this->resolveConfig();
    }

    private static function env(string $key): ?string {
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            return (string)$_ENV[$key];
        }
        if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
            return (string)$_SERVER[$key];
        }
        $val = getenv($key);
        return ($val !== false && $val !== '') ? (string)$val : null;
    }

    private function resolveConfig(): void {
        $url = self::env('DATABASE_URL') ?? self::env('MYSQL_URL') ?? self::env('TIDB_URL') ?? self::env('DB_URL');
        if ($url !== null) {
            $parts = parse_url($url);
            if (is_array($parts) && !empty($parts['host'])) {
                $this->hasCloudConfig = true;
                $this->host = $parts['host'];
                $this->port = (string)($parts['port'] ?? 3306);
                $this->username = isset($parts['user']) ? urldecode($parts['user']) : 'root';
                $this->password = isset($parts['pass']) ? urldecode($parts['pass']) : '';
                if (!empty($parts['path'])) {
                    $this->db_name = ltrim($parts['path'], '/');
                }
                if (!empty($parts['query'])) {
                    parse_str($parts['query'], $q);
                    if (!empty($q['ssl-mode']) && stripos($q['ssl-mode'], 'DISABLED') === false) {
                        $this->forceSsl = true;
                    }
                    if (!empty($q['ssl']) && $q['ssl'] !== 'false') {
                        $this->forceSsl = true;
                    }
                }
            }
        }

        $envHost = self::env('DB_HOST') ?? self::env('MYSQLHOST') ?? self::env('TIDB_HOST');
        $envPort = self::env('DB_PORT') ?? self::env('MYSQLPORT') ?? self::env('TIDB_PORT');
        $envName = self::env('DB_NAME') ?? self::env('MYSQLDATABASE') ?? self::env('TIDB_DATABASE');
        $envUser = self::env('DB_USER') ?? self::env('MYSQLUSER') ?? self::env('TIDB_USER');
        $envPass = self::env('DB_PASS') ?? self::env('MYSQLPASSWORD') ?? self::env('TIDB_PASSWORD');

        if ($envHost !== null) {
            $this->hasCloudConfig = true;
            $this->host = $envHost;
        }
        if ($envPort !== null) {
            $this->port = $envPort;
        }
        if ($envName !== null) {
            $this->db_name = $envName;
        }
        if ($envUser !== null) {
            $this->username = $envUser;
        }
        if ($envPass !== null) {
            $this->password = $envPass;
        }

        $sslFlag = self::env('DB_SSL');
        if ($sslFlag === 'true' || $sslFlag === '1') {
            $this->forceSsl = true;
        }
        $this->sslVerify = (self::env('DB_SSL_VERIFY') === 'true');

        // Auto-detectar proveedores cloud que exigen TLS por defecto
        $hostLower = strtolower($this->host);
        if (
            $this->port === '4000' ||
            strpos($hostLower, 'tidbcloud.com') !== false ||
            strpos($hostLower, 'aivencloud.com') !== false ||
            strpos($hostLower, 'psdb.cloud') !== false
        ) {
            $this->forceSsl = true;
        }

        $caEnv = self::env('DB_SSL_CA');
        $caPem = self::env('DB_SSL_CA_PEM');
        if ($caPem !== null) {
            $tmpPem = sys_get_temp_dir() . '/bag_mysql_ca.pem';
            @file_put_contents($tmpPem, str_replace('\n', "\n", $caPem));
            if (file_exists($tmpPem)) {
                $this->sslCaPath = $tmpPem;
                $this->forceSsl = true;
            }
        } elseif ($caEnv !== null && file_exists($caEnv)) {
            $this->sslCaPath = $caEnv;
            $this->forceSsl = true;
        }
    }

    private function findSystemCaPath(): ?string {
        if ($this->sslCaPath !== null) {
            return $this->sslCaPath;
        }
        $candidates = [
            '/etc/ssl/certs/ca-certificates.crt',
            '/etc/pki/tls/certs/ca-bundle.crt',
            '/etc/ssl/cert.pem',
            '/etc/pki/ca-trust/extracted/pem/tls-ca-bundle.pem',
        ];
        if (function_exists('openssl_get_cert_locations')) {
            $locs = openssl_get_cert_locations();
            if (!empty($locs['default_cert_file'])) {
                array_unshift($candidates, $locs['default_cert_file']);
            }
            if (!empty($locs['ini_cafile'])) {
                array_unshift($candidates, $locs['ini_cafile']);
            }
        }
        foreach ($candidates as $candidate) {
            if ($candidate && @file_exists($candidate)) {
                return $candidate;
            }
        }
        return null;
    }

    private function buildPdoOptions(bool $withSsl): array {
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 5,
        ];

        if ($withSsl) {
            $ca = $this->findSystemCaPath();
            if ($ca !== null && defined('PDO::MYSQL_ATTR_SSL_CA')) {
                $options[PDO::MYSQL_ATTR_SSL_CA] = $ca;
            } elseif (defined('PDO::MYSQL_ATTR_SSL_CAPATH') && is_dir('/etc/ssl/certs')) {
                $options[PDO::MYSQL_ATTR_SSL_CAPATH] = '/etc/ssl/certs';
            }
            if (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
                $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = $this->sslVerify;
            }
        }

        return $options;
    }

    private static function isServerlessEnv(): bool {
        return self::env('VERCEL') !== null
            || self::env('VERCEL_ENV') !== null
            || self::env('VERCEL_URL') !== null
            || self::env('NOW_REGION') !== null;
    }

    public function tryConnect(): ?PDO {
        if (self::$sharedConn !== null) {
            $this->conn = self::$sharedConn;
            return $this->conn;
        }

        $isServerless = self::isServerlessEnv();
        if ($isServerless && !$this->hasCloudConfig && ($this->host === 'localhost' || $this->host === '127.0.0.1')) {
            self::$lastError = 'No se encontraron variables de entorno MySQL en Vercel (DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS o DATABASE_URL).';
            return null;
        }

        $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db_name};charset=utf8mb4";

        try {
            $this->conn = new PDO($dsn, $this->username, $this->password, $this->buildPdoOptions($this->forceSsl));
            self::$sharedConn = $this->conn;
            self::$lastError = null;
            return $this->conn;
        } catch (PDOException $e) {
            $msg = $e->getMessage();
            $isRemote = !in_array($this->host, ['localhost', '127.0.0.1'], true);
            $needsTlsFallback = !$this->forceSsl && $isRemote && (
                stripos($msg, 'secure transport') !== false ||
                stripos($msg, 'SSL') !== false ||
                stripos($msg, 'TLS') !== false
            );

            if ($needsTlsFallback) {
                try {
                    $this->conn = new PDO($dsn, $this->username, $this->password, $this->buildPdoOptions(true));
                    self::$sharedConn = $this->conn;
                    self::$lastError = null;
                    return $this->conn;
                } catch (PDOException $e2) {
                    $msg = $e2->getMessage();
                }
            }

            error_log("Database connection error ({$this->host}:{$this->port}/{$this->db_name}): {$msg}");
            self::$lastError = $msg;
            return null;
        }
    }

    /**
     * Adapta tablas existentes de forma idempotente (media_assets + columnas URL TEXT).
     */
    public static function ensureSchemaUpgrades(PDO $pdo): void {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            $hasProductos = (bool)$pdo->query("SHOW TABLES LIKE 'productos'")->fetchColumn();
            if (!$hasProductos) {
                return;
            }

            try {
                $hasVarImgCol = (bool)$pdo->query("SHOW COLUMNS FROM producto_variantes LIKE 'imagen_url'")->fetchColumn();
                if (!$hasVarImgCol) {
                    $pdo->exec('ALTER TABLE producto_variantes ADD COLUMN imagen_url TEXT DEFAULT NULL AFTER color_hex');
                }
            } catch (Throwable $ignored) {
            }

            try {
                $hasHeroModoCol = (bool)$pdo->query("SHOW COLUMNS FROM tienda_config LIKE 'hero_modo'")->fetchColumn();
                if (!$hasHeroModoCol) {
                    foreach ([
                        "ALTER TABLE tienda_config ADD COLUMN hero_modo VARCHAR(30) NOT NULL DEFAULT 'hibrido' AFTER footer_texto",
                        "ALTER TABLE tienda_config ADD COLUMN hero_rotar_orden TINYINT(1) NOT NULL DEFAULT 1 AFTER hero_modo",
                        "ALTER TABLE tienda_config ADD COLUMN hero_intervalo_seg INT NOT NULL DEFAULT 5 AFTER hero_rotar_orden",
                        "ALTER TABLE tienda_config ADD COLUMN inicio_sliders_categoria TINYINT(1) NOT NULL DEFAULT 1 AFTER hero_intervalo_seg",
                    ] as $cfgAlterSql) {
                        try {
                            $pdo->exec($cfgAlterSql);
                        } catch (Throwable $ignoredInner) {
                        }
                    }
                }
            } catch (Throwable $ignored) {
            }

            try {
                $hasPlacasCatCol = (bool)$pdo->query("SHOW COLUMNS FROM tienda_config LIKE 'placas_categoria_colores_json'")->fetchColumn();
                if (!$hasPlacasCatCol) {
                    $pdo->exec('ALTER TABLE tienda_config ADD COLUMN placas_categoria_colores_json TEXT DEFAULT NULL AFTER inicio_sliders_categoria');
                }
            } catch (Throwable $ignored) {
            }

            try {
                $hasOgProdCol = (bool)$pdo->query("SHOW COLUMNS FROM productos LIKE 'og_imagen_url'")->fetchColumn();
                if (!$hasOgProdCol) {
                    $pdo->exec('ALTER TABLE productos ADD COLUMN og_imagen_url TEXT DEFAULT NULL AFTER imagen_principal');
                }
            } catch (Throwable $ignored) {
            }

            $hasMedia = (bool)$pdo->query("SHOW TABLES LIKE 'media_assets'")->fetchColumn();
            if ($hasMedia) {
                return;
            }

            $pdo->exec(
                'CREATE TABLE IF NOT EXISTS media_assets (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    nombre_archivo VARCHAR(180) NOT NULL,
                    mime_type VARCHAR(80) NOT NULL,
                    size_bytes INT NOT NULL DEFAULT 0,
                    contenido LONGBLOB NOT NULL,
                    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
            );

            foreach ([
                'ALTER TABLE productos MODIFY COLUMN imagen_principal TEXT DEFAULT NULL',
                'ALTER TABLE producto_imagenes MODIFY COLUMN url_imagen TEXT NOT NULL',
                'ALTER TABLE reels MODIFY COLUMN imagen_portada TEXT NOT NULL',
                'ALTER TABLE reels MODIFY COLUMN video_url TEXT DEFAULT NULL',
                'ALTER TABLE pedidos MODIFY COLUMN comprobante_archivo TEXT DEFAULT NULL',
            ] as $alterSql) {
                try {
                    $pdo->exec($alterSql);
                } catch (Throwable $ignored) {
                }
            }
        } catch (Throwable $ignored) {
        }
    }

    public function getConnection(): PDO {
        $conn = $this->tryConnect();
        if ($conn !== null) {
            return $conn;
        }

        $this->renderConnectionErrorScreen();
        exit;
    }

    public function getDbSummary(): array {
        return [
            'host' => $this->host,
            'port' => $this->port,
            'name' => $this->db_name,
            'user' => $this->username,
            'hasCloudConfig' => $this->hasCloudConfig,
            'isServerless' => self::isServerlessEnv(),
            'error' => self::$lastError,
        ];
    }

    private function renderConnectionErrorScreen(): void {
        http_response_code(503);
        $info = $this->getDbSummary();
        $errTxt = (string)($info['error'] ?? '');

        $diagnostico = 'No se pudo establecer la conexión con el servidor MySQL.';
        if (!$info['hasCloudConfig'] && $info['isServerless']) {
            $diagnostico = 'Vercel no incluye un servidor MySQL local y aún no configuraste las variables de entorno de tu base de datos en la nube.';
        } elseif (stripos($errTxt, 'Unknown database') !== false) {
            $diagnostico = "La base de datos '{$info['name']}' no existe en el servidor conectado.";
        } elseif (stripos($errTxt, 'Access denied') !== false) {
            $diagnostico = 'Usuario o contraseña rechazados por el servidor MySQL (revisá DB_USER y DB_PASS).';
        } elseif (stripos($errTxt, 'timed out') !== false || stripos($errTxt, 'Connection refused') !== false || stripos($errTxt, 'getaddrinfo') !== false) {
            $diagnostico = "No se pudo alcanzar el host {$info['host']}:{$info['port']}. Verificá host, puerto y firewall/acceso público de tu proveedor MySQL.";
        } elseif (stripos($errTxt, 'SSL') !== false || stripos($errTxt, 'TLS') !== false || stripos($errTxt, 'secure transport') !== false) {
            $diagnostico = 'El servidor MySQL requiere conexión SSL/TLS. Probá configurar DB_SSL=true o cargar DB_SSL_CA_PEM.';
        }

        $safeHost = htmlspecialchars("{$info['host']}:{$info['port']} / {$info['name']}", ENT_QUOTES, 'UTF-8');
        $safeDiag = htmlspecialchars($diagnostico, ENT_QUOTES, 'UTF-8');

        echo <<<HTML
<!DOCTYPE html>
<html lang="es" class="dark">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Configuración de Base de Datos | BOTINES ALTA GAMA</title>
<style>
body{margin:0;background:#050505;color:#fff;font-family:system-ui,-apple-system,sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;padding:20px;box-sizing:border-box}
.card{max-width:640px;width:100%;background:#18181D;border:1px solid #26262C;border-radius:24px;padding:28px;box-shadow:0 20px 60px rgba(0,0,0,.85)}
.badge{display:inline-block;padding:4px 10px;border-radius:999px;background:rgba(245,166,35,.15);border:1px solid rgba(245,166,35,.4);color:#FFB800;font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase}
h1{font-size:24px;margin:12px 0 8px;color:#fff}
p{color:#D4D4D8;font-size:14px;line-height:1.55;margin:0 0 14px}
.box{background:#050505;border:1px solid #26262C;border-radius:14px;padding:14px;font-size:12px;color:#A1A1AA;margin-bottom:16px}
code{color:#FFB800;font-family:monospace}
ul{margin:8px 0 0;padding-left:18px;color:#D4D4D8;font-size:13px;line-height:1.7}
</style>
</head>
<body>
<div class="card">
  <span class="badge">Producción · Conexión MySQL</span>
  <h1>Base de datos no conectada todavía</h1>
  <p>{$safeDiag}</p>
  <div class="box">
    <strong>Destino actual:</strong> <code>{$safeHost}</code>
  </div>
  <p><strong>Variables requeridas en Vercel (Settings → Environment Variables):</strong></p>
  <ul>
    <li><code>DATABASE_URL</code> (ej. <code>mysql://usuario:clave@host:puerto/base</code>) — <em>o bien por separado:</em></li>
    <li><code>DB_HOST</code>, <code>DB_PORT</code>, <code>DB_NAME</code>, <code>DB_USER</code>, <code>DB_PASS</code></li>
    <li><code>DB_SSL=true</code> (si usás Aiven, TiDB Cloud o PlanetScale)</li>
  </ul>
  <p style="margin-top:14px;font-size:12px;color:#71717A">Una vez conectada una base vacía, la tienda te guiará automáticamente para crear todas las tablas en 1 clic.</p>
</div>
</body>
</html>
HTML;
    }
}
