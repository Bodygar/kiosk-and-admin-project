<?php
include 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['login'])) {
        // Login logic
        $username = $_POST['username'];
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT password_hash, verified FROM admins WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($hash, $verified);
        if ($stmt->fetch() && password_verify($password, $hash)) {
            if ($verified) {
                $_SESSION['admin'] = $username;
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Account not verified. Please check your email for OTP.";
            }
        } else {
            $error = "Invalid credentials!";
        }
        $stmt->close();
    } elseif (isset($_POST['register'])) {
        // Register logic
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $otp = rand(100000, 999999);

        $stmt = $conn->prepare("INSERT INTO admins (username, email, password_hash, otp, verified) VALUES (?, ?, ?, ?, 0)");
        $stmt->bind_param("ssss", $username, $email, $password, $otp);
        if ($stmt->execute()) {
            // Send OTP via email
            $subject = "Your OTP for Admin Registration";
            $message = "Your OTP is: $otp";
            $headers = "From: noreply@yourdomain.com";
            mail($email, $subject, $message, $headers);
            $_SESSION['verify_username'] = $username;
            $_SESSION['otp'] = $otp;
            header("Location: verify.php");
            exit();
        } else {
            $error = "Registration failed: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-tabs">
            <button class="tab-btn active" onclick="showTab('login')">Login</button>
            <button class="tab-btn" onclick="showTab('register')">Register</button>
        </div>

        <div id="login" class="tab-content active">
            <h2>Admin Login</h2>
            <?php if (isset($error) && !isset($_POST['register'])): ?>
                <p style="color: red;"><?php echo $error; ?></p>
            <?php endif; ?>
            <form method="post">
                <label>Username:</label>
                <input type="text" name="username" required><br>
                <label>Password:</label>
                <input type="password" name="password" required><br>
                <div style="text-align: center;">
                    <button type="submit" name="login">Login</button>
                </div>
            </form>
        </div>

        <div id="register" class="tab-content">
            <h2>Admin Register</h2>
            <?php if (isset($error) && isset($_POST['register'])): ?>
                <p style="color: red;"><?php echo $error; ?></p>
            <?php endif; ?>
            <form method="post">
                <label>Username:</label>
                <input type="text" name="username" required><br>
                <label>Email:</label>
                <input type="email" name="email" required><br>
                <label>Password:</label>
                <input type="password" name="password" required><br>
                <div style="text-align: center;">
                    <button type="submit" name="register">Register & Send OTP</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });

            // Remove active class from all tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Show selected tab
            document.getElementById(tabName).classList.add('active');

            // Add active class to clicked button
            event.target.classList.add('active');
        }

        // Initialize - show login tab by default
        document.addEventListener('DOMContentLoaded', function() {
            showTab('login');
        });
    </script>
</body>
</html>