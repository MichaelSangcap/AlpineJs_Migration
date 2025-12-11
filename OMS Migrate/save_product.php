<?php
require "db.php";
requireLogin();
$u = user();

$name = trim($_POST["name"]);
$price = floatval($_POST["price"]);
$image = null;

if(!empty($_FILES["image"]["name"])) {
    $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
    $image = time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;
    move_uploaded_file($_FILES["image"]["tmp_name"], "assets/uploads/" . $image);
}

$stmt = $pdo->prepare("INSERT INTO products (name,price,image,added_by) VALUES (?,?,?,?)");
$stmt->execute([$name,$price,$image,$u["id"]]);

header("Location: products.php");
exit;
