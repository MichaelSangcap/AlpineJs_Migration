<?php
require "db.php";
requireLogin();
$u = user();

// Only admins & superadmins
if(!in_array($u["role"], ["admin","superadmin"])) {
    die("Access denied");
}

$products = $pdo->query("SELECT p.*, u.username AS added_by FROM products p 
LEFT JOIN users u ON p.added_by = u.id ORDER BY p.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

<a href="pos.php" class="btn btn-secondary mb-3">⬅ Back</a>

<div class="row">
<div class="col-md-8">
<div class="card shadow-sm">
<div class="card-header"><b>Products</b></div>
<div class="card-body">

<table class="table table-bordered">
<tr>
<th>Image</th><th>Name</th><th>Price</th><th>Added By</th><th>Action</th>
</tr>
<?php foreach($products as $p): ?>
<tr>
<td><img src="assets/uploads/<?= $p['image'] ?: 'noimage.jpg' ?>" height="50"></td>
<td><?= htmlspecialchars($p['name']) ?></td>
<td><?= number_format($p['price'],2) ?> PHP</td>
<td><?= $p['added_by'] ?></td>
<td>
<a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
<a onclick="return confirm('Delete product?')" 
href="delete_product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</table>

</div>
</div>
</div>

<div class="col-md-4">
<div class="card shadow-sm">
<div class="card-header"><b>Add Product</b></div>
<div class="card-body">

<form action="save_product.php" method="post" enctype="multipart/form-data">
<div class="mb-2">
<label>Product Name</label>
<input name="name" class="form-control" required>
</div>

<div class="mb-2">
<label>Price</label>
<input name="price" type="number" step="0.01" class="form-control" required>
</div>

<div class="mb-2">
<label>Image</label>
<input type="file" name="image" class="form-control" accept="image/*">
</div>

<button class="btn btn-success w-100">Save</button>
</form>

</div>
</div>
</div>

</div>
</div>
</body>
</html>
