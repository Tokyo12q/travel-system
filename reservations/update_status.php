<?php
session_start();
include("../config/db.php");

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Handle status update
if (isset($_POST['update_status'])) {
    $reservation_id = $_POST['reservation_id'];
    $status = $_POST['status'];

    $sql = "UPDATE reservations SET status='$status' WHERE reservation_id='$reservation_id'";
    if (mysqli_query($conn, $sql)) {
        $success = "Status updated successfully";
    } else {
        $error = "Error updating status";
    }
}

// Fetch reservations
$reservations = mysqli_query($conn, "
    SELECT r.*, c.full_name, u.unit_name
    FROM reservations r
    JOIN customers c ON r.customer_id = c.customer_id
    JOIN units u ON r.unit_id = u.unit_id
    ORDER BY r.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Reservation Status</title>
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
        th { background: #ffc107; color: white; }
        select, button {
            padding: 6px;
            margin: 2px;
        }
        .msg { text-align:center; margin: 10px; }
        a { text-decoration: none; color: #0d6efd; }
    </style>
</head>
<body>

<h2 style="text-align:center">Update Reservation Status</h2>

<?php
if (isset($success)) echo "<p class='msg' style='color:green'>$success</p>";
if (isset($error)) echo "<p class='msg' style='color:red'>$error</p>";
?>

<table>
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Unit</th>
        <th>Check In</th>
        <th>Check Out</th>
        <th>Current Status</th>
        <th>Update Status</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($reservations)) { ?>
    <tr>
        <td><?php echo $row['reservation_id']; ?></td>
        <td><?php echo $row['full_name']; ?></td>
        <td><?php echo $row['unit_name']; ?></td>
        <td><?php echo $row['check_in']; ?></td>
        <td><?php echo $row['check_out']; ?></td>
        <td><?php echo $row['status']; ?></td>
        <td>
            <form method="POST">
                <input type="hidden" name="reservation_id" value="<?php echo $row['reservation_id']; ?>">
                <select name="status" required>
                    <option value="">Select</option>
                    <option value="Booked">Booked</option>
                    <option value="Checked-In">Checked-In</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
                <button name="update_status">Update</button>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>

<p style="text-align:center">
    <a href="../dashboard.php">Back to Dashboard</a>
</p>

</body>
</html>
