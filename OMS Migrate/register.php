<?php
require "db.php";

$msg = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $role = $_POST["role"];

    // Superadmin = auto active, Admin = pending approval
    $status = ($role == "superadmin") ? "active" : "pending";

    $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password, role, status)
                           VALUES (?, ?, ?, ?)");
    try {
        $stmt->execute([$username, $hashed_pass, $role, $status]);
        $msg = ($status == "pending")
            ? "✅ Registration successful. Please wait for superadmin approval."
            : "✅ Superadmin account created! You can now login.";
    } catch (Exception $e) {
        $msg = "❌ Username already exists!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register | POS System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background:#f8f9fa; }
.card { max-width:400px; margin:80px auto; }
</style>
</head>
<body>

<div class="card shadow-sm">
<div class="card-body">
<h3 class="text-center mb-3">Register</h3>

<?php if($msg): ?><div class="alert alert-info"><?=$msg?></div><?php endif; ?>

<form method="POST">
    <div class="mb-2">
        <label>Username</label>
        <input class="form-control" name="username" required>
    </div>

    <div class="mb-2">
        <label>Password</label>
        <input type="password" class="form-control" name="password" required>
    </div>

    <div class="mb-2">
        <label>Register as</label>
        <select class="form-control mb-2" name="role" required>
            <option value="admin">Admin (Needs Approval)</option>
            <option value="superadmin">Superadmin</option>
        </select>
    </div>

    <button class="btn btn-success w-100 mt-2">Create Account</button>
</form>

<a href="index.php" class="btn btn-link w-100 mt-2">Back to Login</a>
</div>
</div>

</body>
</html>
