<?php
$host = "localhost";
$user = "root";
$pass = "";

// Connect without DB
$conn = mysqli_connect($host, $user, $pass);
if (!$conn) die("Connection failed: " . mysqli_connect_error());

// Create DB
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS tpms");
mysqli_select_db($conn, "tpms");

// Create Tables
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255),
    username VARCHAR(255) UNIQUE,
    password_hash VARCHAR(255),
    role VARCHAR(50)
)";
mysqli_query($conn, $sql_users);

$sql_customers = "CREATE TABLE IF NOT EXISTS customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255),
    phone VARCHAR(50),
    id_number VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql_customers);

$sql_units = "CREATE TABLE IF NOT EXISTS units (
    unit_id INT AUTO_INCREMENT PRIMARY KEY,
    unit_name VARCHAR(255) UNIQUE,
    unit_type VARCHAR(100),
    capacity INT,
    price_per_day DECIMAL(10,2),
    features TEXT,
    status VARCHAR(50) DEFAULT 'Available'
)";
mysqli_query($conn, $sql_units);

$sql_reservations = "CREATE TABLE IF NOT EXISTS reservations (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    unit_id INT,
    check_in DATE,
    check_out DATE,
    guests INT,
    status VARCHAR(50) DEFAULT 'Pending',
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id),
    FOREIGN KEY (unit_id) REFERENCES units(unit_id)
)";
mysqli_query($conn, $sql_reservations);

$sql_payments = "CREATE TABLE IF NOT EXISTS payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT,
    amount_paid DECIMAL(10,2),
    payment_type VARCHAR(50),
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reservation_id) REFERENCES reservations(reservation_id)
)";
mysqli_query($conn, $sql_payments);

$sql_coupons = "CREATE TABLE IF NOT EXISTS coupons (
    coupon_id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE,
    discount_amount DECIMAL(10,2),
    status VARCHAR(50) DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql_coupons);

// Create Default Manager
$manager_pass = password_hash("password123", PASSWORD_DEFAULT);
$insert_manager = "INSERT IGNORE INTO users (full_name, username, password_hash, role) VALUES ('System Manager', 'admin', '$manager_pass', 'Manager')";
mysqli_query($conn, $insert_manager);

echo "Database and tables created successfully. Manager user added.";
?>
