<?php
if (!session_id()) session_start(); // Tambahkan ini di baris paling atas
require_once '../app/config/config.php';
// ... sisa kode lainnya

$url = isset($_GET['url']) ? explode('/', rtrim($_GET['url'], '/')) : ['artikel'];
$controllerName = ucfirst($url[0]) . 'Controller';
$controllerFile = '../app/Controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();
} else {
    header('Location: ' . BASEURL . '/artikel');
    exit;
}

$method = isset($url[1]) ? $url[1] : 'index';
$params = array_slice($url, 2);

if (method_exists($controller, $method)) {
    call_user_func_array([$controller, $method], $params);
} else {
    // Jika method tidak ada, arahkan ke index sebagai fallback
    $controller->index();
}