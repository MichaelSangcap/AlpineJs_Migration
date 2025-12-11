<?php
require "db.php";
requireLogin();
$u = user();

if($u["role"] != "superadmin"){
    die("Access denied");
}

$id = $_GET["id"];
$pdo->prepare("UPDATE users SET status='active' WHERE id=?")->execute([$id]);

header("Location: users.php");
exit;
