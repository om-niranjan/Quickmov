<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

// fetch stats
$totalMovies = $pdo->query("SELECT COUNT(*) FROM movie_list")->fetchColumn();
$totalShows = $pdo->query("SELECT COUNT(*) FROM movie_shows")->fetchColumn();
$totalBookings = $pdo->query("SELECT COUNT(*) FROM ticket_bookings")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM user_accounts")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard | QuickMov</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #0d0d0d; color: #fff; }
        .sidebar {
            width: 230px;
            height: 100vh;
            background: #111;
            position: fixed;
            padding-top: 25px;
        }
        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: #ccc;
            text-decoration: none;
            font-size: 16px;
            border-bottom: 1px solid #222;
        }
        .sidebar a:hover {
            background: #4da3ff;
            color: #000;
            font-weight: 600;
        }
        .content {
            margin-left: 240px;
            padding: 25px;
        }
        .card-box {
            background: #1b1b1b;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #333;
        }
        .card-box h2 {
            font-size: 48px;
            margin-bottom: -5px;
            color: #4da3ff;
        }
        .logout-btn {
            background: #b80000;
            color: #fff;
            padding: 8px 18px;
            border-radius: 6px;
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h3 class="text-center text-primary fw-bold mb-4">Admin Panel</h3>

    <a href="dashboard.php">📊 Dashboard</a>
    <a href="movies.php">🎬 Manage Movies</a>
    <a href="shows.php">🕒 Manage Shows</a>
    <a href="bookings.php">📑 All Bookings</a>
    <a href="logout.php" class="text-danger fw-bold">🚪 Logout</a>
</div>

<div class="content">
    <div class="d-flex justify-content-between">
        <h2>Welcome, Admin</h2>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <hr>

    <div class="row mt-4">
        <div class="col-md-3 mb-3">
            <div class="card-box">
                <h2><?php echo $totalMovies; ?></h2>
                <p>Total Movies</p>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card-box">
                <h2><?php echo $totalShows; ?></h2>
                <p>Total Shows</p>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card-box">
                <h2><?php echo $totalBookings; ?></h2>
                <p>Total Bookings</p>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card-box">
                <h2><?php echo $totalUsers; ?></h2>
                <p>Total Users</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
