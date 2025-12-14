<?php
session_start();
include("../config/db.php");

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_POST['add_unit'])) {
    $name = $_POST['unit_name'];
    $type = $_POST['unit_type'];
    $capacity = $_POST['capacity'];
    $price = $_POST['price'];
    $features = $_POST['features'];

    $sql = "INSERT INTO units (unit_name, unit_type, capacity, price_per_day, features)
            VALUES ('$name', '$type', '$capacity', '$price', '$features')";

    if (mysqli_query($conn, $sql)) {
        $success = "Unit added successfully";
    } else {
        $error = "Error adding unit";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Unit</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; }
        .box {
            width: 400px;
            margin: 80px auto;
            background: white;
            padding: 20px;
            border-radius: 6px;
        }
        input, textarea, select, button {
            width: 100%;
            padding: 8px;
            margin: 6px 0;
        }
        button {
            background: #0d6efd;
            color: white;
            border: none;
        }
        a { text-decoration: none; color: #0d6efd; }
    </style>
</head>
<body>

<div class="box">
    <h3>Add New Unit</h3>

    <?php
    if (isset($success)) echo "<p style='color:green'>$success</p>";
    if (isset($error)) echo "<p style='color:red'>$error</p>";
    ?>

    <form method="POST">
        <input type="text" name="unit_name" placeholder="Unit Name" required>

        <select name="unit_type" required>
            <option value="">Select Type</option>
            <option>Garden</option>
            <option>House</option>
            <option>Chalet</option>
        </select>

        <input type="number" name="capacity" placeholder="Capacity" required>
        <input type="number" step="0.01" name="price" placeholder="Price Per Day" required>

        <textarea name="features" placeholder="Features"></textarea>

        <button name="add_unit">Add Unit</button>
    </form>

    <p><a href="view_units.php">View Units</a></p>
</div>

</body>
</html>
