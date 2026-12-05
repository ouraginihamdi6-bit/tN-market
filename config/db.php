<?php
function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    $configFile = __DIR__ . '/database.php';
    if (!is_file($configFile)) {
        throw new RuntimeException('إعداد قاعدة البيانات غير مكتمل. انسخ config/database.example.php إلى config/database.php وأضف بيانات الاستضافة.');
    }

    $config = require $configFile;
    foreach (['host', 'database', 'username', 'password'] as $key) {
        if (!isset($config[$key]) || $config[$key] === '' || str_starts_with((string)$config[$key], 'YOUR_')) {
            throw new RuntimeException('يرجى إكمال إعدادات MySQL في config/database.php.');
        }
    }

    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $config['host'], (int)($config['port'] ?? 3306), $config['database']);
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
