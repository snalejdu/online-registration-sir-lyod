<?php
// Database connection
$host = "localhost";
$db   = "event_db";
$user = "root";
$pass = "";

try {
    // Connect to database
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);

    // Set error mode
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Show error if connection fails
    die("Connection failed: " . $e->getMessage());
}
?>