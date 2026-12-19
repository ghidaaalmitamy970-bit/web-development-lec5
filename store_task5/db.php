<?php
$host = "localhost";
$dbname = "store_task5_db";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE $dbname");

    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        user_id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(100) NOT NULL,
        account_type VARCHAR(20) NOT NULL
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        prod_id INT AUTO_INCREMENT PRIMARY KEY,
        prod_name VARCHAR(150) NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        coupon DECIMAL(10,2) NOT NULL,
        remaining DECIMAL(10,2) NOT NULL,
        prod_image VARCHAR(255) NOT NULL
    )");

    $checkAdmin = $pdo->query("SELECT user_id FROM users WHERE username = 'admin'")->fetch();
    if (!$checkAdmin) {
        $pdo->exec("INSERT INTO users (username, password, account_type) VALUES ('admin', '123', 'admin')");
    }
} catch (PDOException $e) {
    die("خطأ في الاتصال: " . $e->getMessage());
}
?>