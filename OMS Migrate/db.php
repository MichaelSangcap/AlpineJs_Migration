<?php
// db.php - DB + session

session_start();

$DB_HOST = "localhost"; // 
$DB_NAME = "oms_db";
$DB_USER = "root";
$DB_PASS = ""; // XAMPP default. If using MAMP, set to "root"

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (Exception $e) {
    die("Database Connection Error: " . $e->getMessage());
}

function isLoggedIn() {
    return isset($_SESSION["user"]);
}

function requireLogin() {
    if(!isLoggedIn()){
        header("Location: index.php");
        exit;
    }
}

function user() {
    return $_SESSION["user"] ?? null;
}
