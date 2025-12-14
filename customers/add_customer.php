<?php
session_start();
include("../config/db.php");

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_POST['add_customer'])) {
    $name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $id = $_POST['id_number'];

    $sql = "INSERT INTO customers (full_name, phone, id_number)
            VALUES ('$name', '$phone', '$id')";

    if (mysqli_query($conn, $sql)) {
        $success = "Customer added successfully";
    } else {
        $error = "Error adding customer";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Customer</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; }
        .box {
            width: 380px;
            margin: 80px auto;
            background: white;
            padding: 20px;
            border-radius: 6px;
        }
        input, button {
            width: 100%;
            padding: 8px;
            margin: 6px 0;
        }
        button {
            background: #198754;
            color: white;
            border: none;
        }
        a { color: #198754; text-decoration: none; }
    </style>
</head>
<body>

<div class="box">
    <h3>Add Customer</h3>

    <?php
    if (isset($success)) echo "<p style='color:green'>$success</p>";
    if (isset($error)) echo "<p style='color:red'>$error</p>";
    ?>

    <form method="POST">
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <input type="text" name="id_number" placeholder="ID / Passport">
        <button name="add_customer">Add Customer</button>
    </form>

    <p><a href="view_customers.php">View Customers</a></p>
</div>

</body>
</html>
