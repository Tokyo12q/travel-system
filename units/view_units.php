<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM units");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Units</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; }
        table {
            width: 90%;
            margin: 50px auto;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background: #0d6efd;
            color: white;
        }
        a { color: #0d6efd; text-decoration: none; }
    </style>
</head>
<body>

<h2 style="text-align:center">Units List</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Type</th>
        <th>Capacity</th>
        <th>Price</th>
        <th>Status</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['unit_id']; ?></td>
        <td><?php echo $row['unit_name']; ?></td>
        <td><?php echo $row['unit_type']; ?></td>
        <td><?php echo $row['capacity']; ?></td>
        <td><?php echo $row['price_per_day']; ?></td>
        <td><?php echo $row['status']; ?></td>
    </tr>
    <?php } ?>
</table>

<p style="text-align:center">
    <a href="../dashboard.php">Back to Dashboard</a>
</p>

</body>
</html>
