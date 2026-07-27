<?php
require_once __DIR__ . '/config/db.php';
$sql = "UPDATE users SET role = 'Manager' WHERE role = 'Admin'";
if (mysqli_query($conn, $sql)) {
    echo "Roles updated successfully.";
} else {
    echo "Error updating roles: " . mysqli_error($conn);
}
?>
