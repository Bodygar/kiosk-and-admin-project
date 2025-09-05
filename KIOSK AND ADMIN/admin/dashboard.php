<?php
include 'config.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Welcome Admin, <?php echo $_SESSION['admin']; ?>!</h2>
    <div class="dashboard-buttons">
        <button onclick="window.location.href='inventory.php'">Inventory Management</button>
        <button onclick="window.location.href='menu.php'">Menu Management</button>
        <button onclick="window.location.href='logout.php'">Logout</button>
    </div>
</body>
</html>