<?php
// index.php - Front Controller (BOTINES ALTA GAMA)

// Servir archivos estáticos de public/assets/* (o /assets/* tras rewrite) directamente si el runtime delegó la ruta a PHP
$reqUriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($reqUriPath === '/favicon.ico') {
    $reqUriPath = '/public/assets/img/panther-logo.png';
}
$relAsset = null;
if (strpos($reqUriPath, '/public/assets/') === 0) {
    $relAsset = substr($reqUriPath, strlen('/public/assets/'));
} elseif (strpos($reqUriPath, '/assets/') === 0) {
    $relAsset = substr($reqUriPath, strlen('/assets/'));
}
if ($relAsset !== null) {
    $assetsRoot = realpath(__DIR__ . '/public/assets');
    $fullAsset  = $assetsRoot ? realpath($assetsRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relAsset)) : false;
    if ($assetsRoot && $fullAsset && strpos($fullAsset, $assetsRoot . DIRECTORY_SEPARATOR) === 0 && is_file($fullAsset)) {
        $ext = strtolower(pathinfo($fullAsset, PATHINFO_EXTENSION));
        $mimeTypes = [
            'js'   => 'application/javascript; charset=utf-8',
            'css'  => 'text/css; charset=utf-8',
            'png'  => 'image/png',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'gif'  => 'image/gif',
            'svg'  => 'image/svg+xml',
            'ico'  => 'image/x-icon',
            'avif' => 'image/avif',
        ];
        if (isset($mimeTypes[$ext])) {
            header('Content-Type: ' . $mimeTypes[$ext]);
            header('Cache-Control: public, max-age=31536000, immutable');
            header('Content-Length: ' . filesize($fullAsset));
            readfile($fullAsset);
            exit;
        }
    }
    http_response_code(404);
    exit('Asset not found');
}

require_once 'config/database.php';
require_once 'core/Helpers.php';
require_once 'core/DbSessionHandler.php';
require_once 'core/Controller.php';

$reqHostOnly = strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? 'localhost')[0]);
$isProductionEnv = isServerless() || !in_array($reqHostOnly, ['localhost', '127.0.0.1', '::1'], true);
if ($isProductionEnv) {
    @ini_set('display_errors', '0');
    @ini_set('log_errors', '1');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
}

if ($reqUriPath === '/sitemap.xml') {
    $_GET['c'] = 'Home';
    $_GET['a'] = 'sitemap';
} elseif ($reqUriPath === '/robots.txt') {
    $_GET['c'] = 'Home';
    $_GET['a'] = 'robots';
}

$controller = isset($_GET['c']) ? preg_replace('/[^a-zA-Z0-9]/', '', $_GET['c']) : 'Home';
$action     = isset($_GET['a']) ? preg_replace('/[^a-zA-Z0-9_]/', '', $_GET['a']) : 'index';

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    if (in_array($controller, ['Admin', 'Checkout', 'Install'], true)) {
        header('X-Robots-Tag: noindex, nofollow');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    }
}

// Compresión HTTP gzip en vistas HTML/JSON (no en streams binarios media/media_proxy ni bots XML/TXT)
$isBinaryMediaAction = ($controller === 'Home' && in_array($action, ['media', 'media_proxy'], true));
$isStatelessBotRoute = ($controller === 'Home' && in_array($action, ['media', 'media_proxy', 'sitemap', 'robots'], true));
if (
    !$isBinaryMediaAction
    && !headers_sent()
    && !ini_get('zlib.output_compression')
    && extension_loaded('zlib')
    && stripos($_SERVER['HTTP_ACCEPT_ENCODING'] ?? '', 'gzip') !== false
) {
    ob_start('ob_gzhandler');
}

// Registrar sesión persistente en BD sin consultas previas SHOW TABLES (elimina round-trip extra)
if (!$isStatelessBotRoute) {
    $dbBoot = (new Database())->tryConnect();
    if ($dbBoot !== null) {
        session_set_save_handler(new DbSessionHandler($dbBoot), true);
    }

    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 86400 * 7,
            'path'     => '/',
            'secure'   => isHttpsRequest(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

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
        error_log('PDOException: ' . $e->getMessage());
        if (!$isProductionEnv) {
            throw $e;
        }
        http_response_code(500);
        echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Error Temporal</title></head><body style="background:#050505;color:#fff;font-family:system-ui,sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;text-align:center;padding:24px"><div><h1 style="color:#FFB800;margin-bottom:8px">Servicio temporalmente ocupado</h1><p style="color:#a1a1aa">Por favor, recargá la página en unos segundos.</p></div></body></html>';
    } catch (Throwable $e) {
        error_log('Unhandled exception: ' . $e->getMessage());
        if (!$isProductionEnv) {
            throw $e;
        }
        http_response_code(500);
        echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Error Temporal</title></head><body style="background:#050505;color:#fff;font-family:system-ui,sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;text-align:center;padding:24px"><div><h1 style="color:#FFB800;margin-bottom:8px">Ocurrió un inconveniente</h1><p style="color:#a1a1aa">Intentá nuevamente en unos instantes.</p></div></body></html>';
    }
} else {
    http_response_code(404);
    echo '404 - Controlador no encontrado';
}
