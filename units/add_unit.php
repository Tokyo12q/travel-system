<?php
require_once __DIR__ . '/../config/db.php';

if (isset($_POST['add_unit'])) {
    $name = $_POST['unit_name'];
    $type = $_POST['unit_type'];
    $capacity = $_POST['capacity'];
    $price = $_POST['price_per_day'];
    $features = $_POST['features'];

    $sql = "INSERT INTO units (unit_name, unit_type, capacity, price_per_day, features)
            VALUES ('$name', '$type', '$capacity', '$price', '$features')";

    if (mysqli_query($conn, $sql)) {
        $success = "Unit added successfully";
    } else {
        if (mysqli_errno($conn) == 1062) {
            $error = "A unit with this name already exists. Please choose a unique name.";
        } else {
            $error = "Error adding unit: " . mysqli_error($conn);
        }
    }
}
?>

<?php include("../includes/header.php"); ?>

<div class="dashboard-header">
    <div class="header-title">
        <h2>Add Unit</h2>
        <p>Register a new room, suite, or apartment</p>
    </div>
</div>

<div class="glass-card" style="max-width: 600px; margin: 0 auto;">
    <h3>Unit Details</h3>

    <?php if (isset($success)) echo "<div class='alert success'>$success</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert error'>$error</div>"; ?>

    <form method="POST">
        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Unit Name/Number</label>
        <input type="text" name="unit_name" placeholder="e.g. Room 101 or Presidential Suite" required>

        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Unit Type</label>
        <select name="unit_type" required>
            <option value="">Select Type</option>
            <option>Single Room</option>
            <option>Double Room</option>
            <option>Suite</option>
            <option>Apartment</option>
            <option>Villa</option>
        </select>

        <div style="display: flex; gap: 1rem;">
            <div style="flex: 1;">
                <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Capacity (Persons)</label>
                <input type="number" name="capacity" placeholder="2" required>
            </div>
            <div style="flex: 1;">
                <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Price per Day ($)</label>
                <input type="number" step="0.01" name="price_per_day" placeholder="100.00" required>
            </div>
        </div>

        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Features</label>
        <textarea name="features" rows="4" placeholder="WiFi, AC, Sea View, Balcony..."></textarea>

        <button type="submit" name="add_unit" style="margin-top: 1rem;">Save Unit</button>
    </form>
</div>

<?php include("../includes/footer.php"); ?>
