<?php
require "db.php";

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $usr = $stmt->fetch();

    if($usr && password_verify($password, $usr["password"])) {

        if($usr["status"] == "pending"){
            $error = "⏳ Your account is awaiting superadmin approval.";
        } 
        else if($usr["status"] == "suspended"){
            $error = "❌ Your account has been suspended.";
        }
        else {
            $_SESSION["user"] = [
                "id" => $usr["id"],
                "username" => $usr["username"],
                "role" => $usr["role"]
            ];
            header("Location: pos.php");
            exit;
        }

    } else {
        $error = "⚠️ Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login | POS System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f5f5f5; }
.card { max-width:400px; margin:80px auto; }
</style>
</head>
<body>

<div class="card shadow-sm">
<div class="card-body">

<h3 class="text-center mb-4">Login</h3>

<?php if($error): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>

<form method="POST">
    <input class="form-control mb-3" name="username" placeholder="Username" required>
    <input class="form-control mb-3" name="password" type="password" placeholder="Password" required>
    <button class="btn btn-primary w-100">Login</button>
</form>

<a href="register.php" class="btn btn-outline-secondary w-100 mt-2">Create Account</a>

</div>
</div>

</body>
</html>
