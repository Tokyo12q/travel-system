<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$sql = "
SELECT 
    r.reservation_id,
    c.full_name,
    u.unit_name,
    DATEDIFF(r.check_out, r.check_in) * u.price_per_day AS total_amount,
    IFNULL(SUM(p.amount_paid),0) AS paid_amount
FROM reservations r
JOIN customers c ON r.customer_id = c.customer_id
JOIN units u ON r.unit_id = u.unit_id
LEFT JOIN payments p ON r.reservation_id = p.reservation_id
GROUP BY r.reservation_id
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payments</title>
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
            background: #198754;
            color: white;
        }
    </style>
</head>
<body>

<h2 style="text-align:center">Payment Summary</h2>

<table>
    <tr>
        <th>Reservation</th>
        <th>Customer</th>
        <th>Unit</th>
        <th>Total</th>
        <th>Paid</th>
        <th>Remaining</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { 
        $remaining = $row['total_amount'] - $row['paid_amount'];
    ?>
    <tr>
        <td>#<?php echo $row['reservation_id']; ?></td>
        <td><?php echo $row['full_name']; ?></td>
        <td><?php echo $row['unit_name']; ?></td>
        <td><?php echo $row['total_amount']; ?></td>
        <td><?php echo $row['paid_amount']; ?></td>
        <td><?php echo $remaining; ?></td>
    </tr>
    <?php } ?>
</table>

<p style="text-align:center">
    <a href="../dashboard.php">Back to Dashboard</a>
</p>

</body>
</html>
