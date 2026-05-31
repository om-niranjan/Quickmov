<?php
session_start();
require "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $query = $pdo->prepare("SELECT * FROM admin_accounts WHERE username=?");
    $query->execute([$username]);
    $admin = $query->fetch(PDO::FETCH_ASSOC);

    if ($admin && $admin["password"] === md5($password)) {
        $_SESSION["admin"] = $admin["username"];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login | QuickMov</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light d-flex justify-content-center align-items-center" style="height: 100vh;">

<div class="card p-4 shadow" style="width:350px;">
    <h3 class="text-center">Admin Login</h3>
    <?php if(isset($error)) echo "<p class='text-danger'>$error</p>"; ?>

    <form method="POST">
        <div class="mt-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mt-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-primary w-100 mt-3">Login</button>
    </form>
</div>

</body>
</html>
