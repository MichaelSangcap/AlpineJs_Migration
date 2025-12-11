<?php
require 'db.php';
requirelogin();

$id = intval($_GET['id']);

$stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if($p){
    if($p['image'] && file_exists("uploads/".$p['image'])){
        unlink("uploads/".$p['image']);
    }
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
}

header("Location: products.php");
exit;
