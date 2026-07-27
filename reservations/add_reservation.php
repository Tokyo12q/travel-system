<?php
require_once __DIR__ . '/../config/db.php';

// Fetch customers & units
$customers = mysqli_query($conn, "SELECT * FROM customers");
$units = mysqli_query($conn, "SELECT * FROM units WHERE status='Available'");

if (isset($_POST['add_reservation'])) {

    $customer_id = $_POST['customer_id'];
    $unit_id = $_POST['unit_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $guests = $_POST['guests'];

    // DOUBLE BOOKING CHECK
    $check = "SELECT * FROM reservations 
              WHERE unit_id = '$unit_id'
              AND status != 'Cancelled'
              AND (
                    '$check_in' < check_out 
                    AND '$check_out' > check_in
                  )";

    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        $error = "This unit is already booked for the selected dates.";
    } else {
        // Insert reservation
        $sql = "INSERT INTO reservations 
                (customer_id, unit_id, check_in, check_out, guests)
                VALUES 
                ('$customer_id', '$unit_id', '$check_in', '$check_out', '$guests')";

        if (mysqli_query($conn, $sql)) {
            // Update the unit's status so it's no longer available
            mysqli_query($conn, "UPDATE units SET status = 'Rented' WHERE unit_id = '$unit_id'");
            $success = "Reservation created successfully";
        } else {
            $error = "Error creating reservation: " . mysqli_error($conn);
        }
    }
}
?>

<?php include("../includes/header.php"); ?>

<div class="dashboard-header">
    <div class="header-title">
        <h2>Create Reservation</h2>
        <p>Book a unit for a customer</p>
    </div>
    <div class="quick-actions">
        <a href="view_reservations.php" class="action-btn">
            <span><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg></span>
            <span>View All</span>
        </a>
    </div>
</div>

<div class="glass-card" style="max-width: 600px; margin: 0 auto;">
    <h3>Booking Details</h3>

    <?php if (isset($success)) echo "<div class='alert success'>✅ $success</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert error'>❌ $error</div>"; ?>

    <form method="POST">
        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Customer</label>
        <select name="customer_id" required>
            <option value="">Select Customer</option>
            <?php while ($c = mysqli_fetch_assoc($customers)) { ?>
                <option value="<?php echo $c['customer_id']; ?>">
                    <?php echo $c['full_name']; ?> (<?php echo $c['phone']; ?>)
                </option>
            <?php } ?>
        </select>

        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Unit</label>
        <select name="unit_id" required>
            <option value="">Select Unit</option>
            <?php while ($u = mysqli_fetch_assoc($units)) { ?>
                <option value="<?php echo $u['unit_id']; ?>">
                    <?php echo $u['unit_name']; ?> - <?php echo $u['unit_type']; ?>
                </option>
            <?php } ?>
        </select>

        <div style="display: flex; gap: 1rem;">
            <div style="flex: 1;">
                <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Check-in Date</label>
                <input type="date" name="check_in" required>
            </div>
            <div style="flex: 1;">
                <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Check-out Date</label>
                <input type="date" name="check_out" required>
            </div>
        </div>

        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Number of Guests</label>
        <input type="number" name="guests" placeholder="1" required>

        <button type="submit" name="add_reservation" style="margin-top: 1rem;">Save Reservation</button>
    </form>
</div>

<?php include("../includes/footer.php"); ?>
