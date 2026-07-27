<?php
require_once __DIR__ . '/config/db.php';
$result = mysqli_query($conn, "SELECT * FROM users");
while($row = mysqli_fetch_assoc($result)) {
    print_r($row);
}
?>
