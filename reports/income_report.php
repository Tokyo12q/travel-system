<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Default: current month
$period = $_GET['period'] ?? 'monthly';

switch($period) {
    case 'daily':
        $sql = "
        SELECT DATE(p.payment_date) AS date, SUM(p.amount_paid) AS total
        FROM payments p
        GROUP BY DATE(p.payment_date)
        ORDER BY date DESC
        ";
        break;
    case 'yearly':
        $sql = "
        SELECT YEAR(p.payment_date) AS year, SUM(p.amount_paid) AS total
        FROM payments p
        GROUP BY YEAR(p.payment_date)
        ORDER BY year DESC
        ";
        break;
    case 'monthly':
    default:
        $sql = "
        SELECT DATE_FORMAT(p.payment_date, '%Y-%m') AS month, SUM(p.amount_paid) AS total
        FROM payments p
        GROUP BY DATE_FORMAT(p.payment_date, '%Y-%m')
        ORDER BY month DESC
        ";
        break;
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Income Report</title>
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
        th { background: #0d6efd; color: white; }
        .filter { width: 80%; margin: 20px auto; text-align: right; }
        select { padding: 6px; }
        a { text-decoration: none; color: #0d6efd; }
    </style>
</head>
<body>

<h2 style="text-align:center">Income Report</h2>

<div class="filter">
    <form method="GET">
        <label>Period:</label>
        <select name="period" onchange="this.form.submit()">
            <option value="daily" <?php if($period=='daily') echo 'selected'; ?>>Daily</option>
            <option value="monthly" <?php if($period=='monthly') echo 'selected'; ?>>Monthly</option>
            <option value="yearly" <?php if($period=='yearly') echo 'selected'; ?>>Yearly</option>
        </select>
    </form>
</div>

<table>
    <tr>
        <th><?php echo ucfirst($period); ?></th>
        <th>Total Income</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row[array_keys($row)[0]]; ?></td>
        <td><?php echo $row['total']; ?></td>
    </tr>
    <?php } ?>
</table>

<p style="text-align:center"><a href="../dashboard.php">Back to Dashboard</a></p>

</body>
</html>
