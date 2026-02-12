<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "config/database.php";
$c = $_GET['c'] ?? 'dashboard';
$a = $_GET['a'] ?? 'index';

if (!isset($_SESSION['user']) && $c !== 'auth') {
    header("Location: index.php?c=auth&a=login");
    exit;
}

$file = "app/controllers/" . ucfirst($c) . ".php";

if (file_exists($file)) {
    require_once $file;
    $controller = new $c();
    $controller->$a();
} else {
    echo "Controller tidak ditemukan";
}
