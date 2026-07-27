<?php
require_once __DIR__ . '/../config/db.php';

if (!isset($_GET['id'])) {
    header("Location: view_reservations.php");
    exit();
}

$id = $_GET['id'];
$res = mysqli_fetch_assoc(mysqli_query($conn, "SELECT r.*, c.full_name, u.unit_name FROM reservations r JOIN customers c ON r.customer_id = c.customer_id JOIN units u ON r.unit_id = u.unit_id WHERE r.reservation_id='$id'"));

if (isset($_POST['update'])) {
    $status = $_POST['status'];
    $sql = "UPDATE reservations SET status='$status' WHERE reservation_id='$id'";

    if (mysqli_query($conn, $sql)) {
        // If confirmed, update unit status to Occupied
        if ($status == 'Confirmed') {
            mysqli_query($conn, "UPDATE units SET status='Occupied' WHERE unit_id='{$res['unit_id']}'");
        } 
        // If checked out or cancelled, free the unit
        elseif ($status == 'Checked Out' || $status == 'Cancelled') {
            mysqli_query($conn, "UPDATE units SET status='Available' WHERE unit_id='{$res['unit_id']}'");
        }
        
        $success = "Status updated successfully";
        $res['status'] = $status; // update local var to reflect change
    } else {
        $error = "Error updating status";
    }
}
?>

<?php include("../includes/header.php"); ?>

<div class="dashboard-header">
    <div class="header-title">
        <h2>Update Reservation Status</h2>
        <p>Booking #<?php echo $res['reservation_id']; ?></p>
    </div>
    <div class="quick-actions">
        <a href="view_reservations.php" class="action-btn">
            <span>🔙</span>
            <span>Back</span>
        </a>
    </div>
</div>

<div class="glass-card" style="max-width: 600px; margin: 0 auto;">
    <h3>Status Update</h3>

    <?php if (isset($success)) echo "<div class='alert success'>$success</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert error'>$error</div>"; ?>

    <div style="background: rgba(99, 102, 241, 0.1); padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
        <p style="margin-bottom: 0.5rem;"><strong>Customer:</strong> <?php echo $res['full_name']; ?></p>
        <p style="margin-bottom: 0.5rem;"><strong>Unit:</strong> <?php echo $res['unit_name']; ?></p>
        <p style="margin-bottom: 0.5rem;"><strong>Check-in:</strong> <?php echo $res['check_in']; ?></p>
        <p><strong>Current Status:</strong> 
            <span class="badge <?php 
                echo $res['status'] == 'Confirmed' ? 'badge-success' : 
                    ($res['status'] == 'Pending' ? 'badge-warning' : 'badge-danger'); 
            ?>">
                <?php echo $res['status']; ?>
            </span>
        </p>
    </div>

    <form method="POST">
        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">New Status</label>
        <select name="status" required>
            <option <?php if($res['status']=='Pending') echo 'selected'; ?>>Pending</option>
            <option <?php if($res['status']=='Confirmed') echo 'selected'; ?>>Confirmed</option>
            <option <?php if($res['status']=='Checked Out') echo 'selected'; ?>>Checked Out</option>
            <option <?php if($res['status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
        </select>

        <button type="submit" name="update" style="margin-top: 1rem;">Update Status</button>
    </form>
</div>

<?php include("../includes/footer.php"); ?>
