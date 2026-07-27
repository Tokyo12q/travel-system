<?php
require_once __DIR__ . '/../config/db.php';

$sql = "SELECT p.*, c.full_name, u.unit_name 
        FROM payments p
        JOIN reservations r ON p.reservation_id = r.reservation_id
        JOIN customers c ON r.customer_id = c.customer_id
        JOIN units u ON r.unit_id = u.unit_id
        ORDER BY p.payment_id DESC";
$result = mysqli_query($conn, $sql);
?>

<?php include("../includes/header.php"); ?>

<div class="dashboard-header">
    <div class="header-title">
        <h2>Payments List</h2>
        <p>Review all financial transactions</p>
    </div>
    <div class="quick-actions">
        <a href="add_payment.php" class="action-btn">
            <span>➕</span>
            <span>Add Payment</span>
        </a>
    </div>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table>
            <tr>
                <th>Receipt ID</th>
                <th>Reservation</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Date</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td>#<?php echo $row['payment_id']; ?></td>
                <td>Booking #<?php echo $row['reservation_id']; ?> (<?php echo $row['unit_name']; ?>)</td>
                <td><strong><?php echo $row['full_name']; ?></strong></td>
                <td style="color: var(--success); font-weight: bold;">$<?php echo number_format($row['amount_paid'], 2); ?></td>
                <td>
                    <span class="badge <?php 
                        echo $row['payment_type'] == 'Cash' ? 'badge-warning' : 
                            ($row['payment_type'] == 'Card' ? 'badge-primary' : 'badge-success'); 
                    ?>">
                        <?php echo $row['payment_type']; ?>
                    </span>
                </td>
                <td><?php echo date('M d, Y H:i', strtotime($row['payment_date'])); ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
