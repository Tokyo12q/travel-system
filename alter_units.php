<?php
$conn = mysqli_connect('localhost', 'root', '', 'tpms');
if(mysqli_query($conn, "ALTER TABLE units ADD UNIQUE(unit_name)")) {
    echo "UNIQUE constraint added to unit_name.";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
