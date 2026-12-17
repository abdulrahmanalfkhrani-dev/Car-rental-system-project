<?php
// Update these values for your local MySQL installation.
define('DB_HOST', 'localhost');
define('DB_NAME', 'driveease_rental');
define('DB_USER', 'root');
define('DB_PASS', '');
define('APP_NAME', 'DriveEase');
session_start();
try {
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    die('Database connection failed. Import database.sql and check config.php.');
}
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function money($value) { return '$'.number_format((float)$value, 2); }
function redirect($url) { header('Location: '.$url); exit; }
function current_user() { return $_SESSION['user'] ?? null; }
function require_login() { if (!current_user()) redirect('login.php'); }
function require_admin() { require_login(); if (current_user()['role'] !== 'admin') { http_response_code(403); exit('Access denied'); } }
function flash($message, $type='success') { $_SESSION['flash'] = [$message, $type]; }
function show_flash() { if (!empty($_SESSION['flash'])) { [$m,$t]=$_SESSION['flash']; unset($_SESSION['flash']); echo '<div class="alert '.e($t).'">'.e($m).'</div>'; } }
