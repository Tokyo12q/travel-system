<?php
require_once __DIR__ . '/../config/db.php';

// Fetch reservations
$reservations = mysqli_query($conn, "
    SELECT r.reservation_id, c.full_name, u.unit_name,
           DATEDIFF(r.check_out, r.check_in) * u.price_per_day AS total_amount
    FROM reservations r
    JOIN customers c ON r.customer_id = c.customer_id
    JOIN units u ON r.unit_id = u.unit_id
    WHERE r.status != 'Cancelled'
");

if (isset($_POST['add_payment'])) {
    $reservation_id = $_POST['reservation_id'];
    $amount = $_POST['amount_paid'];
    $type = $_POST['payment_type'];
    $coupon_code = trim($_POST['coupon_code']);
    
    // 1. Get total cost for this reservation
    $res_sql = "SELECT DATEDIFF(r.check_out, r.check_in) * u.price_per_day AS total_amount
                FROM reservations r
                JOIN units u ON r.unit_id = u.unit_id
                WHERE r.reservation_id = '$reservation_id'";
    $res_result = mysqli_query($conn, $res_sql);
    $res_data = mysqli_fetch_assoc($res_result);
    $total_amount = $res_data['total_amount'];
    
    $discount_amount = 0;
    $coupon_valid = false;
    $coupon_error = "";
    
    // 2. Process Coupon
    if (!empty($coupon_code)) {
        $coupon_sql = "SELECT * FROM coupons WHERE code = '$coupon_code'";
        $coupon_res = mysqli_query($conn, $coupon_sql);
        if (mysqli_num_rows($coupon_res) > 0) {
            $coupon_data = mysqli_fetch_assoc($coupon_res);
            if ($coupon_data['status'] == 'Active') {
                $discount_percentage = $coupon_data['discount_amount'];
                $discount_amount = $total_amount * ($discount_percentage / 100);
                $coupon_valid = true;
            } else {
                $coupon_error = "Coupon '$coupon_code' has already been used or is inactive.";
            }
        } else {
            $coupon_error = "Invalid coupon code.";
        }
    }
    
    if ($coupon_error) {
        $error = $coupon_error;
    } else {
        $final_price = max(0, $total_amount - $discount_amount);
        
        // 3. Validate Budget
        if ($amount < $final_price) {
            $error = "Budget is not enough. You must pay $" . number_format($final_price, 2) . " (Original: $" . number_format($total_amount, 2) . ", Discount: " . (isset($discount_percentage) ? $discount_percentage . "%" : "$0") . "). You paid $" . number_format($amount, 2) . ".";
        } else {
            $sql = "INSERT INTO payments (reservation_id, amount_paid, payment_type)
                    VALUES ('$reservation_id', '$amount', '$type')";

            if (mysqli_query($conn, $sql)) {
                if ($coupon_valid) {
                    mysqli_query($conn, "UPDATE coupons SET status = 'Used' WHERE code = '$coupon_code'");
                }
                $success = "Payment recorded successfully" . ($coupon_valid ? " with coupon '$coupon_code' applied!" : "!");
            } else {
                $error = "Error recording payment: " . mysqli_error($conn);
            }
        }
    }
}
?>

<?php include("../includes/header.php"); ?>

<div class="dashboard-header">
    <div class="header-title">
        <h2>Add Payment</h2>
        <p>Record a new transaction</p>
    </div>
    <div class="quick-actions">
        <a href="view_payments.php" class="action-btn">
            <span><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg></span>
            <span>View Payments</span>
        </a>
    </div>
</div>

<div class="glass-card" style="max-width: 600px; margin: 0 auto;">
    <h3>Payment Details</h3>

    <?php if (isset($success)) echo "<div class='alert success'>$success</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert error'>$error</div>"; ?>

    <form method="POST">
        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Select Reservation</label>
        <select name="reservation_id" required>
            <option value="">Choose Booking...</option>
            <?php while ($r = mysqli_fetch_assoc($reservations)) { ?>
                <option value="<?php echo $r['reservation_id']; ?>">
                    #<?php echo $r['reservation_id']; ?> - 
                    <?php echo $r['full_name']; ?> 
                    (<?php echo $r['unit_name']; ?>)
                    - Total: $<?php echo number_format($r['total_amount'], 2); ?>
                </option>
            <?php } ?>
        </select>

        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Amount Paid ($)</label>
        <input type="number" step="0.01" name="amount_paid" placeholder="0.00" required>

        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Coupon Code (Optional)</label>
        <input type="text" name="coupon_code" placeholder="Enter discount code" style="text-transform: uppercase;">

        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Payment Method</label>
        <select name="payment_type">
            <option>Cash</option>
            <option>Card</option>
            <option>Transfer</option>
        </select>

        <button type="submit" name="add_payment" style="margin-top: 1rem;">Process Payment</button>
    </form>
</div>

<?php include("../includes/footer.php"); ?>
