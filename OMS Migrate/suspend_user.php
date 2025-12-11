<?php
require "db.php";
requireLogin();
$u = user();

if($u["role"] != "superadmin"){
    die("Access denied");
}

$id = $_GET["id"];
$action = $_GET["action"];

$status = ($action == "suspend") ? "suspended" : "active";

$pdo->prepare("UPDATE users SET status=? WHERE id=?")->execute([$status,$id]);

header("Location: users.php");
exit;
