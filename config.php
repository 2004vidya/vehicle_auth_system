<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Change to your MySQL username
define('DB_PASS', '');           // Change to your MySQL password
define('DB_NAME', 'vehicle_auth');

// $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn = mysqli_connect("localhost", "root", "", "vehicle_auth");

if ($conn->connect_error) {
    die(json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]));
}

$conn->set_charset('utf8mb4');

// Session config
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Admin credentials (change these!)
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin123');

// ── SQL to create tables (run once) ──────────────────────────────────────────
// CREATE DATABASE IF NOT EXISTS vehicle_auth;
// USE vehicle_auth;

// CREATE TABLE IF NOT EXISTS vehicles (
//     id          INT AUTO_INCREMENT PRIMARY KEY,
//     vehicle_no  VARCHAR(20) NOT NULL UNIQUE,
//     owner_name  VARCHAR(100) NOT NULL,
//     department  VARCHAR(100) NOT NULL,
//     vehicle_type ENUM('Car','Bike','Scooter','Truck','Other') NOT NULL DEFAULT 'Car',
//     pass_expiry DATE NOT NULL,
//     status      ENUM('active','inactive') NOT NULL DEFAULT 'active',
//     created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
// );

// CREATE TABLE IF NOT EXISTS entry_logs (
//     id          INT AUTO_INCREMENT PRIMARY KEY,
//     vehicle_no  VARCHAR(20) NOT NULL,
//     result      ENUM('authorized','unauthorized','expired') NOT NULL,
//     guard_note  VARCHAR(255),
//     checked_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
// );
?>