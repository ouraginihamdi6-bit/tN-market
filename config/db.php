<?php
function db(): PDO {
    static $pdo;
    if ($pdo) return $pdo;

    $configFile = __DIR__ . '/database.php';
    if (!file_exists($configFile)) {
        throw new RuntimeException('قاعدة البيانات غير مهيأة. انسخ database.example.php إلى database.php.');
    }

    $config = require $configFile;
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $config['host'], $config['port'], $config['database']);

    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
