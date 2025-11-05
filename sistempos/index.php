<?php
session_start();

require_once 'config.php';
require_once 'Core/Database.php';
require_once 'Core/Controller.php';

// Jika akses root URL tanpa parameter, redirect ke halaman login
if (!isset($_GET['url'])) {
    header('Location: Views/auth/login.php');
    exit;
}

// Routing
$url = explode('/', $_GET['url']);
$controllerName = ucfirst($url[0]) . 'Controller';
$method = $url[1] ?? 'index';

$controllerFile = "Controllers/$controllerName.php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName;
    
    if (method_exists($controller, $method)) {
        call_user_func([$controller, $method]);
    } else {
        die("Method $method tidak ditemukan");
    }
} else {
    die("Controller tidak ditemukan");
}
?>
