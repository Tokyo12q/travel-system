<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] !== 'Manager') {
    echo "<h3>Access Denied</h3>";
    echo "<p>You do not have permission to access this page.</p>";
    exit();
}
