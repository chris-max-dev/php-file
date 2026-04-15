<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="dashboard.php" class="nav-logo">Logo</a>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="#">Profile</a></li>
                <li><a href="#">Settings</a></li>
                <li><a href="#">Help</a></li>
            </ul>
            <div class="user-menu">
                <span class="user-name"><?php echo $_SESSION['username']; ?></span>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="dashboard-card">
            <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
            <p>You have successfully logged in.</p>
            <div class="user-info">
                <p><strong>Email:</strong> <?php echo $_SESSION['email']; ?></p>
                <p><strong>Member since:</strong> <?php echo date('F j, Y'); ?></p>
            </div>
        </div>
    </div>
</body>
</html>