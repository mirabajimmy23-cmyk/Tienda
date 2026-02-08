<?php
// public/index.php

$controllerName = $_GET['controller'] ?? 'producto';
$action = $_GET['action'] ?? 'index';

$controllerClass = ucfirst(strtolower($controllerName)) . "Controller";
$controllerFile = __DIR__ . "/../controllers/" . $controllerClass . ".php";

if (!file_exists($controllerFile)) {
    die("Controlador no encontrado: " . htmlspecialchars($controllerClass));
}

require_once $controllerFile;

$controller = new $controllerClass();

if (!method_exists($controller, $action)) {
    die("Acción no encontrada: " . htmlspecialchars($action));
}

$controller->$action();