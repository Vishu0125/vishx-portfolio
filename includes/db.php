<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "portfolio_db";

// Suppress warning if DB doesn't exist yet, we'll try to connect without dbname first
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure database exists
$conn->query("CREATE DATABASE IF NOT EXISTS portfolio_db");
$conn->select_db($dbname);

// Ensure tables exist
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL,
    tech_stack VARCHAR(255) NOT NULL,
    demo_link VARCHAR(255),
    source_link VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Auto-initialize admin user if not exists
$result = $conn->query("SELECT * FROM users WHERE username = 'vishu'");
if ($result->num_rows == 0) {
    $hashed_password = password_hash('vishu', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $username = 'vishu';
    $stmt->bind_param("ss", $username, $hashed_password);
    $stmt->execute();
    $stmt->close();
}
?>
