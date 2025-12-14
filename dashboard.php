<?php
session_start();

// Protect dashboard
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        /* Top Navbar */
        .nav {
            background: #0d6efd;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav span {
            font-weight: bold;
        }

        .nav a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
        }

        /* Layout */
        .container {
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 220px;
            background: #212529;
            min-height: 100vh;
            padding-top: 20px;
        }

        .sidebar h3 {
            color: #adb5bd;
            text-align: center;
            margin-bottom: 15px;
        }

        .sidebar a {
            display: block;
            color: #f8f9fa;
            padding: 12px 20px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #0d6efd;
        }

        /* Main Content */
        .content {
            flex: 1;
            padding: 25px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 6px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        ul {
            padding-left: 20px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="nav">
    <span>
        Welcome, <?php echo $_SESSION['name']; ?>
        (<?php echo $_SESSION['role']; ?>)
    </span>
    <a href="auth/logout.php">Logout</a>
</div>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h3>Menu</h3>

        <a href="dashboard.php">Dashboard</a>

        <?php if ($_SESSION['role'] == 'Admin') { ?>
            <a href="auth/add_user.php">Add User</a>
        <?php } ?>

        <a href="#">Manage Units</a>
        <a href="#">Manage Customers</a>
        <a href="#">Reservations</a>
        <a href="#">Payments</a>
        <a href="#">Reports</a>
        <a href="units/add_unit.php">Add Unit</a>
        <a href="units/view_units.php">View Units</a>
        <a href="customers/add_customer.php">Add Customer</a>
        <a href="customers/view_customers.php">View Customers</a>
        <a href="reservations/add_reservation.php">Create Reservation</a>
        <a href="reservations/view_reservations.php">View Reservations</a>
        <a href="payments/add_payment.php">Add Payment</a>
        <a href="payments/view_payments.php">View Payments</a>
        <a href="reservations/update_status.php">Update Reservation Status</a>
        <a href="reports/income_report.php">Income Report</a>
        <a href="reports/occupancy_report.php">Occupancy Report</a>





    </div>

    <!-- CONTENT -->
    <div class="content">
        <div class="card">
            <h2>Dashboard</h2>
            <p>Travel Booking & Reservation System</p>

            <ul>
                <li>✔ Secure role-based access</li>
                <li>✔ Manage tourist units</li>
                <li>✔ Handle reservations</li>
                <li>✔ Track payments & reports</li>
            </ul>
        </div>
    </div>

</div>

</body>
</html>
