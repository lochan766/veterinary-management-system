<?php
// config/db.php
$host = "localhost";
$db   = "vet_site";
$user = "root";
$pass = ""; // XAMPP default

try {
  $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
  die("Database connection failed: " . $e->getMessage());
}