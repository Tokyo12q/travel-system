<?php
require_once __DIR__ . '/../config/db.php';

$start = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');

$sql = "SELECT p.*, c.full_name, u.unit_name 
        FROM payments p
        JOIN reservations r ON p.reservation_id = r.reservation_id
        JOIN customers c ON r.customer_id = c.customer_id
        JOIN units u ON r.unit_id = u.unit_id
        WHERE DATE(p.payment_date) BETWEEN '$start' AND '$end'";

$result = mysqli_query($conn, $sql);

$total_income = 0;
?>

<?php include("../includes/header.php"); ?>

<div class="dashboard-header">
    <div class="header-title">
        <h2>Income Report</h2>
        <p>Financial overview from <?php echo date('M d', strtotime($start)); ?> to <?php echo date('M d, Y', strtotime($end)); ?></p>
    </div>
</div>

<div class="glass-card">
    <div class="search-box">
        <form method="GET" style="display: flex; gap: 1rem; width: 100%; align-items: flex-end;">
            <div style="flex: 1;">
                <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block; font-size: 0.85rem;">Start Date</label>
                <input type="date" name="start_date" value="<?php echo $start; ?>" style="margin-bottom: 0;">
            </div>
            <div style="flex: 1;">
                <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block; font-size: 0.85rem;">End Date</label>
                <input type="date" name="end_date" value="<?php echo $end; ?>" style="margin-bottom: 0;">
            </div>
            <button type="submit" style="height: 44px; padding: 0 2rem;">Generate Report</button>
        </form>
    </div>

    <div class="table-responsive">
        <table>
            <tr>
                <th>Date</th>
                <th>Reservation</th>
                <th>Customer</th>
                <th>Method</th>
                <th>Amount</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { 
                $total_income += $row['amount_paid'];
            ?>
            <tr>
                <td><?php echo date('M d, Y', strtotime($row['payment_date'])); ?></td>
                <td>Booking #<?php echo $row['reservation_id']; ?> (<?php echo $row['unit_name']; ?>)</td>
                <td><?php echo $row['full_name']; ?></td>
                <td><?php echo $row['payment_type']; ?></td>
                <td style="color: var(--success); font-weight: bold;">$<?php echo number_format($row['amount_paid'], 2); ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <div style="margin-top: 2rem; text-align: right; border-top: 1px solid rgba(99, 102, 241, 0.2); padding-top: 1.5rem;">
        <h3 style="color: var(--text-dark); font-size: 1.2rem; border-bottom: none;">
            Total Income for Period: <span style="color: var(--success); font-size: 1.8rem; margin-left: 1rem;">$<?php echo number_format($total_income, 2); ?></span>
        </h3>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
