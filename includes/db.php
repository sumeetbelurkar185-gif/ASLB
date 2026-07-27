<?php
// File: includes/db.php
// Purpose: Establish a secure database connection using PDO

// Database credentials
$host = 'localhost';       // Database server (XAMPP default)
$dbname = 'aslb';          // Database name created earlier
$username = 'root';        // Default user for XAMPP
$password = '';            // No password for root in XAMPP by default

try {
    // Create a new PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    // Enable exception mode for better error reporting
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Set character encoding to UTF-8 for multi-language bird data
    $pdo->exec("SET NAMES utf8mb4");

    // Optional: Uncomment for testing connection success
    // echo "Database connected successfully!";
} catch (PDOException $e) {
    // Display user-friendly error if connection fails
    die("Database Connection Failed: " . $e->getMessage());
}
?>
