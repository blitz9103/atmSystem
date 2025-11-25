<?php
// logic/database.php

$configPath = __DIR__ . '/../config/config.json';
if (!file_exists($configPath)) {
    die("❌ Config file not found at: $configPath");
}

$config = json_decode(file_get_contents($configPath), true);
if ($config === null) {
    die("❌ Error parsing JSON: " . json_last_error_msg());
}

$server = $config['server'];
$database = $config['database'];
$username = $config['username'];
$password = $config['password'];

$dsn = "sqlsrv:Server={$server};Database={$database}";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("❌ Database connection failed: " . $e->getMessage());
}
