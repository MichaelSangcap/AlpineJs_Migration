<?php
require "db.php";
requireLogin();

$id = $_POST["id"];
$name = trim($_POST["name"]);
$price = floatval($_POST["price"]);

$stmt = $pdo->prepare("SELECT image FROM products WHERE id=?");
$stmt->execute([$id]);
$old = $stmt->fetch();

$image = $old["image"];

if(!empty($_FILES["image"]["name"])) {
    if($image && file_exists("assets/uploads/".$image)) {
        unlink("assets/uploads/".$image);
    }
    $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
    $image = time()."_".bin2hex(random_bytes(4)).".".$ext;
    move_uploaded_file($_FILES["image"]["tmp_name"], "assets/uploads/".$image);
}

$pdo->prepare("UPDATE products SET name=?,price=?,image=? WHERE id=?")
->execute([$name,$price,$image,$id]);

header("Location: products.php");
exit;
