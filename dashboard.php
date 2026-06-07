<?php
include("includes/header.php");
include("config/db.php");

// Fetch stats
$res_count = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) FROM reservations"))[0];
$unit_count = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) FROM units"))[0];
$cust_count = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) FROM customers"))[0];
$income = mysqli_fetch_array(mysqli_query($conn, "SELECT SUM(amount_paid) FROM payments"))[0];

// Fetch recent reservations
$recent_res = mysqli_query($conn, "SELECT r.*, c.full_name, u.unit_name FROM reservations r JOIN customers c ON r.customer_id = c.customer_id JOIN units u ON r.unit_id = u.unit_id ORDER BY r.reservation_id DESC LIMIT 5");
?>

<div class="dashboard-header">
    <div class="header-title">
        <h2>Welcome to Dashboard </h2>
        <p>Overview of today's activities</p>
    </div>
    <div class="quick-actions">
        <a href="reservations/add_reservation.php" class="action-btn">
            <span>➕</span>
            <span>New Booking</span>
        </a>
        <a href="reports/income_report.php" class="action-btn">
            <span>📊</span>
            <span>Reports</span>
        </a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon">📅</div>
        </div>
        <div class="stat-title">Total Reservations</div>
        <div class="stat-value"><?php echo $res_count; ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon">🏢</div>
        </div>
        <div class="stat-title">Total Units</div>
        <div class="stat-value"><?php echo $unit_count; ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon">👥</div>
        </div>
        <div class="stat-title">Total Customers</div>
        <div class="stat-value"><?php echo $cust_count; ?></div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon">💰</div>
        </div>
        <div class="stat-title">Total Income</div>
        <div class="stat-value">$<?php echo number_format($income ?: 0, 2); ?></div>
    </div>
</div>

<div class="glass-card">
    <h3>Recent Reservations</h3>
    <div class="table-responsive">
        <table>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Unit</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Status</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($recent_res)) { ?>
            <tr>
                <td>#<?php echo $row['reservation_id']; ?></td>
                <td><?php echo $row['full_name']; ?></td>
                <td><?php echo $row['unit_name']; ?></td>
                <td><?php echo $row['check_in']; ?></td>
                <td><?php echo $row['check_out']; ?></td>
                <td>
                    <span class="badge <?php 
                        echo $row['status'] == 'Confirmed' ? 'badge-success' : 
                            ($row['status'] == 'Pending' ? 'badge-warning' : 'badge-danger'); 
                    ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include("includes/footer.php"); ?>