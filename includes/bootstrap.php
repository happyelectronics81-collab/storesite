<?php
session_start();

$config = require __DIR__ . '/../config/app.php';
$dbConfig = require __DIR__ . '/../config/database.php';

date_default_timezone_set($config['timezone']);

define('BASE_PATH', dirname(__DIR__));

if (!empty($config['url'])) {
    define('APP_URL', rtrim($config['url'], '/'));
} else {
    $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
    $projectPath = str_replace('\\', '/', realpath(BASE_PATH));
    $urlPath = $docRoot && $projectPath ? str_replace($docRoot, '', $projectPath) : '';
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    define('APP_URL', rtrim($protocol . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $urlPath, '/'));
}

try {
    $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['dbname']};charset={$dbConfig['charset']}";
    $pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    if (file_exists(BASE_PATH . '/install/setup.php')) {
        header('Location: ' . APP_URL . '/install/setup.php');
        exit;
    }
    die('Database connection failed. Please run install/setup.php');
}

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';
