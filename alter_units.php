<?php
require_once __DIR__ . '/config/db.php';
if(mysqli_query($conn, "ALTER TABLE units ADD UNIQUE(unit_name)")) {
    echo "UNIQUE constraint added to unit_name.";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
