<?php
// Database configuration
$host = "localhost"; // or your database host
$dbname = "foodfolio"; // your database name
$username = "root"; // your database username
$password = ""; // your database password

try {
    // Create a new PDO instance
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    // Set PDO to throw exceptions on error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Handle the connection error
    die("Database connection failed: " . $e->getMessage());
}
