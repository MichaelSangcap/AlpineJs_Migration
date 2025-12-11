<?php
require "db.php";
requireLogin();

$id = $_GET["id"];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if(!$p) die("Product not found");
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width:500px;">

<a href="products.php" class="btn btn-secondary mb-3">⬅ Back</a>

<div class="card shadow-sm">
<div class="card-header"><b>Edit Product</b></div>
<div class="card-body">

<form action="update_product.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?= $p['id'] ?>">

<div class="mb-2">
<label>Name</label>
<input class="form-control" name="name" value="<?= htmlspecialchars($p['name']) ?>" required>
</div>

<div class="mb-2">
<label>Price</label>
<input class="form-control" name="price" type="number" step="0.01" value="<?= $p['price'] ?>" required>
</div>

<div class="mb-2">
<label>Current Image</label><br>
<img src="assets/uploads/<?= $p['image'] ?: 'noimage.jpg' ?>" height="100">
</div>

<div class="mb-2">
<label>Upload New Image (optional)</label>
<input class="form-control" type="file" name="image" accept="image/*">
</div>

<button class="btn btn-primary w-100 mt-2">Update</button>

</form>
</div>
</div>
</div>

</body>
</html>
