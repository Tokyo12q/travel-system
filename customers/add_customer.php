<?php
require_once __DIR__ . '/../config/db.php';

if (isset($_POST['add_customer'])) {
    $name = $_POST['full_name'];
    $phone = $_POST['phone'];
    $id_number = $_POST['id_number'];

    // Validation for Iraqi phone number (11 digits, starts with 07)
    if (!preg_match('/^07[0-9]{9}$/', $phone)) {
        $error = "Phone number must be exactly 11 digits and start with 07.";
    } else {
        // Check if phone number already exists
        $check_sql = "SELECT * FROM customers WHERE phone = '$phone'";
        $check_result = mysqli_query($conn, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = "A customer with this phone number already exists.";
        } else {
            $sql = "INSERT INTO customers (full_name, phone, id_number)
                    VALUES ('$name', '$phone', '$id_number')";

            if (mysqli_query($conn, $sql)) {
                $success = "Customer added successfully";
            } else {
                $error = "Error adding customer: " . mysqli_error($conn);
            }
        }
    }
}
?>

<?php include("../includes/header.php"); ?>

<div class="dashboard-header">
    <div class="header-title">
        <h2>Add Customer</h2>
        <p>Register a new customer profile</p>
    </div>
</div>

<div class="glass-card" style="max-width: 600px; margin: 0 auto;">
    <h3>Customer Information</h3>

    <?php if (isset($success)) echo "<div class='alert success'>$success</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert error'>$error</div>"; ?>

    <form method="POST">
        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Full Name</label>
        <input type="text" name="full_name" placeholder="John Doe" required>

        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Phone Number</label>
        <input type="text" name="phone" placeholder="07XXXXXXXXX" pattern="^07[0-9]{9}$" title="Must be exactly 11 digits starting with 07" maxlength="11" required>

        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">ID / Passport Number</label>
        <input type="text" name="id_number" placeholder="AB123456" required>

        <button type="submit" name="add_customer" style="margin-top: 1rem;">Save Customer</button>
    </form>
</div>

<?php include("../includes/footer.php"); ?>
