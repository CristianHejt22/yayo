<?php
// index.php - Front Controller (BOTINES ALTA GAMA)

require_once 'config/database.php';
require_once 'core/Helpers.php';
require_once 'core/DbSessionHandler.php';
require_once 'core/Controller.php';

// En serverless (Vercel), persistir sesiones en MySQL para no perder login entre Lambdas
$dbBoot = (new Database())->tryConnect();
if ($dbBoot !== null) {
    try {
        $hasSessionsTable = (bool)$dbBoot->query("SHOW TABLES LIKE 'app_sessions'")->fetchColumn();
        if (!$hasSessionsTable) {
            $hasConfigTable = (bool)$dbBoot->query("SHOW TABLES LIKE 'tienda_config'")->fetchColumn();
            if ($hasConfigTable) {
                $dbBoot->exec(
                    'CREATE TABLE IF NOT EXISTS app_sessions (
                        id VARCHAR(128) NOT NULL PRIMARY KEY,
                        data MEDIUMTEXT NOT NULL,
                        last_access TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        KEY idx_sessions_last_access (last_access)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
                );
                $hasSessionsTable = true;
            }
        }
        if ($hasSessionsTable) {
            session_set_save_handler(new DbSessionHandler($dbBoot), true);
        }
    } catch (Throwable $e) {
        // Fallback silencioso al manejador estándar si aún no existe el esquema
    }
}

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params([
        'lifetime' => 86400 * 7,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

$controller = isset($_GET['c']) ? preg_replace('/[^a-zA-Z0-9]/', '', $_GET['c']) : 'Home';
$action     = isset($_GET['a']) ? preg_replace('/[^a-zA-Z0-9_]/', '', $_GET['a']) : 'index';

$controllerName = ucfirst($controller ?: 'Home') . 'Controller';
$controllerFile = 'app/Controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    try {
        require_once $controllerFile;
        $controllerInstance = new $controllerName();

        if (method_exists($controllerInstance, $action)) {
            $controllerInstance->{$action}();
        } else {
            http_response_code(404);
            echo '404 - Acción no encontrada';
        }
    } catch (PDOException $e) {
        if (($e->getCode() === '42S02' || strpos($e->getMessage(), '42S02') !== false) && $controllerName !== 'InstallController') {
            header('Location: ?c=Install&a=index');
            exit;
        }
        throw $e;
    }
} else {
    http_response_code(404);
    echo '404 - Controlador no encontrado';
}
