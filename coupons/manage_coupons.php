<?php
include("../auth/check_admin.php"); // Enforces Manager role access
require_once __DIR__ . '/../config/db.php';

// Handle form submission for adding a coupon
if (isset($_POST['add_coupon'])) {
    $code = strtoupper(trim($_POST['code']));
    $discount = $_POST['discount_amount'];

    if (!empty($code) && is_numeric($discount) && $discount > 0 && $discount <= 100) {
        $sql = "INSERT INTO coupons (code, discount_amount) VALUES ('$code', '$discount')";
        if (mysqli_query($conn, $sql)) {
            $success = "Coupon '$code' added successfully.";
        } else {
            if (mysqli_errno($conn) == 1062) {
                $error = "Coupon code '$code' already exists.";
            } else {
                $error = "Error adding coupon: " . mysqli_error($conn);
            }
        }
    } else {
        $error = "Invalid coupon data. Code cannot be empty and discount must be between 1 and 100.";
    }
}

// Fetch all coupons
$sql = "SELECT * FROM coupons ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<?php include("../includes/header.php"); ?>

<div class="dashboard-header">
    <div class="header-title">
        <h2>Manage Coupons</h2>
        <p>Create and monitor discount codes</p>
    </div>
</div>

<div class="main-container" style="display: flex; gap: 2rem; flex-wrap: wrap;">
    <!-- Add Coupon Form -->
    <div class="glass-card" style="flex: 1; min-width: 300px; height: fit-content;">
        <h3>Create New Coupon</h3>
        
        <?php if (isset($success)) echo "<div class='alert success'>$success</div>"; ?>
        <?php if (isset($error)) echo "<div class='alert error'>$error</div>"; ?>

        <form method="POST">
            <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Coupon Code</label>
            <input type="text" name="code" placeholder="e.g. VIP50" required style="text-transform: uppercase;">

            <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Discount Percentage (%)</label>
            <input type="number" step="1" name="discount_amount" placeholder="e.g. 20" required min="1" max="100">

            <button type="submit" name="add_coupon" style="margin-top: 1rem;">Add Coupon</button>
        </form>
    </div>

    <!-- View Coupons Table -->
    <div class="glass-card" style="flex: 2; min-width: 400px;">
        <h3>Existing Coupons</h3>
        <div class="table-responsive">
            <table>
                <tr>
                    <th>Code</th>
                    <th>Discount</th>
                    <th>Status</th>
                    <th>Created On</th>
                </tr>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><strong><?php echo $row['code']; ?></strong></td>
                    <td style="color: var(--success); font-weight: bold;"><?php echo number_format($row['discount_amount'], 0); ?>%</td>
                    <td>
                        <span class="badge <?php echo $row['status'] == 'Active' ? 'badge-success' : 'badge-danger'; ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
