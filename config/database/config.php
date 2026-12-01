<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 0);
// ini_set('log_errors', 1);

$serverName = "localhost"; 
$db_name    = "";      
$db_user    = "root";      
$db_pass    = '';          

try {
    $pdo = new PDO("mysql:host=$serverName;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    error_log("Database Error: " . $e->getMessage());
    die("❌ خطا در اتصال به دیتابیس!");
}

$token        = "8554";
$admin        = "544316811";
$bot_username = "ovochat_bot";
$cartNumber = '4444';