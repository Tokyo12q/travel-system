<?php
require_once __DIR__ . '/../config/db.php';

$sql = "SELECT r.*, c.full_name, u.unit_name 
        FROM reservations r 
        JOIN customers c ON r.customer_id = c.customer_id 
        JOIN units u ON r.unit_id = u.unit_id 
        ORDER BY r.reservation_id DESC";
$result = mysqli_query($conn, $sql);
?>

<?php include("../includes/header.php"); ?>

<div class="dashboard-header">
    <div class="header-title">
        <h2>Reservations List</h2>
        <p>Manage all bookings</p>
    </div>
    <div class="quick-actions">
        <a href="add_reservation.php" class="action-btn">
            <span>➕</span>
            <span>New Booking</span>
        </a>
    </div>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Unit</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Guests</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td>#<?php echo $row['reservation_id']; ?></td>
                <td><strong><?php echo $row['full_name']; ?></strong></td>
                <td><?php echo $row['unit_name']; ?></td>
                <td><?php echo $row['check_in']; ?></td>
                <td><?php echo $row['check_out']; ?></td>
                <td><?php echo $row['guests']; ?></td>
                <td>
                    <span class="badge <?php 
                        echo $row['status'] == 'Confirmed' ? 'badge-success' : 
                            ($row['status'] == 'Pending' ? 'badge-warning' : 'badge-danger'); 
                    ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
                <td>
                    <a href="update_status.php?id=<?php echo $row['reservation_id']; ?>" style="font-size: 0.85rem; padding: 0.3rem 0.6rem; background: rgba(99, 102, 241, 0.2); border-radius: 6px;">Update</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
