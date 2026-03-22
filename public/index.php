<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/HomeController.php';

$route = $_GET['route'] ?? '';

if ($route === '' || $route === 'home') {
    $controller = new HomeController();
    $controller->index();
    exit;
}

http_response_code(404);
echo '404 Not Found';
