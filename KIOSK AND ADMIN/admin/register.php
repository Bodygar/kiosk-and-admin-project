<?php
include 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $otp = rand(100000, 999999);

    $stmt = $conn->prepare("INSERT INTO admins (username, email, password_hash, otp, verified) VALUES (?, ?, ?, ?, 0)");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("ssss", $username, $email, $password, $otp);
    if ($stmt->execute()) {
        // Ito taga handle para mamg Send OTP via email
        $subject = "Your OTP for Admin Registration";
        $message = "Your OTP is: $otp";
        $headers = "From: noreply@yourdomain.com";
        mail($email, $subject, $message, $headers);
        $_SESSION['verify_username'] = $username;
        $_SESSION['otp'] = $otp;
        header("Location: verify.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <h1>Register Admin</h1>
        <form method="post">
            <label>Username:</label>
            <input type="text" name="username" required><br>
            <label>Email:</label>
            <input type="email" name="email" required><br>
            <label>Password:</label>
            <input type="password" name="password" required><br>
            <div style="text-align: center;">
                <button type="submit">Register & Send OTP</button>
            </div>
            <div style="text-align: center; margin-top: 10px;">
                <a href="login.php">Login</a>
            </div>
        </form>
    </div>
</body>
</html>