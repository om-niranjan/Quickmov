<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

// Delete User
if (isset($_GET["delete"])) {
    $userId = $_GET["delete"];

    // Delete related bookings first to avoid FK error
    $pdo->prepare("DELETE FROM ticket_bookings WHERE user_id = ?")->execute([$userId]);

    // Delete user account
    $pdo->prepare("DELETE FROM user_accounts WHERE id = ?")->execute([$userId]);

    header("Location: users.php");
    exit;
}

// Fetch users list
$users = $pdo->query("
  SELECT id, name, email, created_at 
  FROM user_accounts
  ORDER BY id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users | Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#0d0d0d;color:white;">
<?php include "sidebar.php"; ?>
<div style="margin-left:240px; padding:25px;">

<h2>👥 Manage Users</h2>
<hr>

<table class="table table-dark table-bordered table-hover align-middle">
  <thead class="text-center">
    <tr>
      <th>#</th>
      <th>User Name</th>
      <th>Email Address</th>
      <th>Registered On</th>
      <th>Action</th>
    </tr>
  </thead>

  <?php foreach ($users as $u): ?>
  <tr>
    <td class="text-center"><?= $u["id"] ?></td>
    <td><?= $u["name"] ?></td>
    <td><?= $u["email"] ?></td>
    <td><?= $u["created_at"] ?></td>
    <td class="text-center">
      <a href="users.php?delete=<?= $u['id'] ?>" 
         class="btn btn-danger btn-sm"
         onclick="return confirm('Are you sure you want to delete this user and their bookings?');">
         Delete
      </a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

</div>
</body>
</html>
