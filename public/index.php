<?php
session_start();

define('BASE_PATH', dirname(__DIR__));

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function url(string $controller, string $action = 'index', array $params = []): string
{
    $query = array_merge(['controller' => $controller, 'action' => $action], $params);
    return 'index.php?' . http_build_query($query);
}

$controller = $_GET['controller'] ?? (!empty($_SESSION['user']) ? 'dashboard' : 'auth');
$action = $_GET['action'] ?? (!empty($_SESSION['user']) ? 'index' : 'login');

$allowedControllers = ['auth', 'dashboard', 'cliente', 'proyecto', 'reporte'];
if (!in_array($controller, $allowedControllers, true)) {
    http_response_code(404);
    exit('Controlador no permitido.');
}

$controllerClass = ucfirst($controller) . 'Controller';
$controllerFile = BASE_PATH . '/controllers/' . $controllerClass . '.php';

if (!file_exists($controllerFile)) {
    http_response_code(404);
    exit('Controlador no encontrado.');
}

require_once $controllerFile;

$controllerObject = new $controllerClass();

if (!method_exists($controllerObject, $action)) {
    http_response_code(404);
    exit('Acción no encontrada.');
}

$controllerObject->$action();
