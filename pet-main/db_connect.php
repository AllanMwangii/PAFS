<?php
// Database connection file for PAFS project

$host = 'localhost';     // Database host
$user = 'root';          // Default XAMPP MySQL username
$pass = '';              // Default XAMPP MySQL password (empty)
$db   = 'pet_adoption';  // Database name (make sure this matches your DB)

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
