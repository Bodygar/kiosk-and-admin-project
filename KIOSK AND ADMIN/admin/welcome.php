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
    <title>Admin Welcome</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div style="border: 2px solid yellow; padding: 20px; background-color: #ffffe0; display: inline-block; border-radius: 10px;">
        <h2>Welcome to Admin</h2>
        <div style="text-align: center;">
            <button onclick="window.location.href='dashboard.php'">Go to Dashboard</button>
        </div>
    </div>
</body>
</html>