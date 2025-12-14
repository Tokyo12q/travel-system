<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch units occupancy
$sql = "
SELECT u.unit_name, u.unit_type,
       COUNT(r.reservation_id) AS total_bookings
FROM units u
LEFT JOIN reservations r 
ON u.unit_id = r.unit_id AND r.status != 'Cancelled'
GROUP BY u.unit_id
ORDER BY total_bookings DESC
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Unit Occupancy Report</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; }
        table {
            width: 80%;
            margin: 40px auto;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th { background: #198754; color: white; }
        a { text-decoration: none; color: #198754; }
    </style>
</head>
<body>

<h2 style="text-align:center">Unit Occupancy Report</h2>

<table>
    <tr>
        <th>Unit Name</th>
        <th>Type</th>
        <th>Total Bookings</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['unit_name']; ?></td>
        <td><?php echo $row['unit_type']; ?></td>
        <td><?php echo $row['total_bookings']; ?></td>
    </tr>
    <?php } ?>
</table>

<p style="text-align:center"><a href="../dashboard.php">Back to Dashboard</a></p>

</body>
</html>
