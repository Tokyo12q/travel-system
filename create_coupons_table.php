<?php
require_once __DIR__ . '/config/db.php';
$sql = "CREATE TABLE IF NOT EXISTS coupons (
    coupon_id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE,
    discount_amount DECIMAL(10,2),
    status VARCHAR(50) DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (mysqli_query($conn, $sql)) {
    echo "Coupons table created successfully.";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}
?>
