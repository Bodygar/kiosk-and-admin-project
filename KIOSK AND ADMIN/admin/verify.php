<?php
include 'config.php';
session_start();

if (!isset($_SESSION['verify_username']) || !isset($_SESSION['otp'])) {
    header("Location: register.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entered_otp = $_POST['otp'];
    if ($entered_otp == $_SESSION['otp']) {
        $username = $_SESSION['verify_username'];
        $stmt = $conn->prepare("UPDATE admins SET verified = 1 WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->close();
        unset($_SESSION['verify_username']);
        unset($_SESSION['otp']);
        header("Location: login.php");
        exit();
    } else {
        echo "Invalid OTP!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Verify OTP</h2>
    <p>For testing, your OTP is: <?php echo $_SESSION['otp']; ?></p>
    <form method="post">
        <label>Enter OTP:</label>
        <input type="text" name="otp" required><br>
        <div style="text-align: center;">
            <button type="submit">Verify</button>
        </div>
    </form>
</body>
</html>