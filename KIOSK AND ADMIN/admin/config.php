<?php

$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "kioskapp_admin";

$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if (!$conn->query("CREATE DATABASE IF NOT EXISTS $dbname")) {
    die("Create DB failed: " . $conn->error);
}
if (!$conn->select_db($dbname)) {
    die("Select DB failed: " . $conn->error);
}


if (!$conn->query("CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    otp VARCHAR(6),
    verified TINYINT DEFAULT 0
)")) {
    die("Create admins table failed: " . $conn->error);
}

if (!$conn->query("CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(255) NOT NULL,
    stock INT NOT NULL
)")) {
    die("Create products table failed: " . $conn->error);
}

if (!$conn->query("CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    items TEXT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(255) NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    synced TINYINT DEFAULT 0
)")) {
    die("Create orders table failed: " . $conn->error);
}
?>
