    <?php
require "db.php";
requireLogin();
$u = user();

if($u["role"] != "superadmin"){
    die("Access denied");
}

$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

<a href="pos.php" class="btn btn-secondary mb-3">⬅ Back</a>

<div class="card shadow-sm">
<div class="card-header"><b>User Accounts</b></div>
<div class="card-body">

<table class="table table-bordered">
<tr>
<th>Username</th><th>Role</th><th>Status</th><th>Actions</th>
</tr>
<?php foreach($users as $r): ?>
<tr>
<td><?= htmlspecialchars($r["username"]) ?></td>
<td><?= $r["role"] ?></td>
<td><?= $r["status"] ?></td>
<td>
<?php if($r["id"] != $u["id"]): ?>
<a href="suspend_user.php?id=<?= $r["id"] ?>&action=<?= $r["status"]=='active'?'suspend':'activate' ?>"
class="btn btn-sm <?= $r['status']=='active'?'btn-warning':'btn-success' ?>">
<?= $r["status"]=='active'?'Suspend':'Activate' ?>
</a>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</table>

</div>
</div>

</div>
</body>
</html>
