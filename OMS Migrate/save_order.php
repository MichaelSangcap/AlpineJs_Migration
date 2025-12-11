<?php
require "db.php";
requireLogin();

$u = user();
$cart = json_decode($_POST['cart'], true);
$cash = floatval($_POST['cash']);

$total = 0;
foreach($cart as $i){ $total += $i["qty"] * $i["price"]; }

$change = $cash - $total;

$pdo->prepare("INSERT INTO orders (total_amount, cash_tendered, change_amount, created_by)
VALUES (?,?,?,?)")->execute([$total,$cash,$change,$u["id"]]);

$order_id = $pdo->lastInsertId();

$stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, qty, price, subtotal)
VALUES (?,?,?,?,?)");

foreach($cart as $i){
    $stmt->execute([$order_id,$i["id"],$i["qty"],$i["price"],$i["qty"]*$i["price"]]);
}

echo "✅ Paid! Change: ".number_format($change,2)." PHP";
