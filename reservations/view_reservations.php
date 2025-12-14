<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$sql = "SELECT r.*, c.full_name, u.unit_name
        FROM reservations r
        JOIN customers c ON r.customer_id = c.customer_id
        JOIN units u ON r.unit_id = u.unit_id
        ORDER BY r.created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reservations</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; }
        table {
            width: 95%;
            margin: 40px auto;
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

<h2 style="text-align:center">Reservations List</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Unit</th>
        <th>Check In</th>
        <th>Check Out</th>
        <th>Guests</th>
        <th>Status</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['reservation_id']; ?></td>
        <td><?php echo $row['full_name']; ?></td>
        <td><?php echo $row['unit_name']; ?></td>
        <td><?php echo $row['check_in']; ?></td>
        <td><?php echo $row['check_out']; ?></td>
        <td><?php echo $row['guests']; ?></td>
        <td><?php echo $row['status']; ?></td>
    </tr>
    <?php } ?>
</table>

<p style="text-align:center">
    <a href="../dashboard.php">Back to Dashboard</a>
</p>

</body>
</html>
