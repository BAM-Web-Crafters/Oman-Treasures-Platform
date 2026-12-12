<?php
// Database connection configuration for Oman Treasures (XAMPP local MySQL)
$host = "localhost";
$username = "root";
$password = "";
$dbname = "oman_treasures_db";

// Create MySQLi connection
$conn = new mysqli($host, $username, $password, $dbname);

// Verify connection status
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set UTF-8 character set for full text support
$conn->set_charset("utf8mb4");
?>