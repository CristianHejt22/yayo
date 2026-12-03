<?php
// index.php - Front Controller (BOTINES ALTA GAMA)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/database.php';
require_once 'core/Helpers.php';
require_once 'core/Controller.php';

$controller = isset($_GET['c']) ? preg_replace('/[^a-zA-Z0-9]/', '', $_GET['c']) : 'Home';
$action     = isset($_GET['a']) ? preg_replace('/[^a-zA-Z0-9_]/', '', $_GET['a']) : 'index';

$controllerName = ucfirst($controller ?: 'Home') . 'Controller';
$controllerFile = 'app/Controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controllerInstance = new $controllerName();

    if (method_exists($controllerInstance, $action)) {
        $controllerInstance->{$action}();
    } else {
        http_response_code(404);
        echo '404 - Acción no encontrada';
    }
} else {
    http_response_code(404);
    echo '404 - Controlador no encontrado';
}
