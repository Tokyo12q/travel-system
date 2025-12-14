<?php
session_start();
include("../config/db.php");

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch customers & units
$customers = mysqli_query($conn, "SELECT * FROM customers");
$units = mysqli_query($conn, "SELECT * FROM units WHERE status='Available'");

if (isset($_POST['add_reservation'])) {

    $customer_id = $_POST['customer_id'];
    $unit_id = $_POST['unit_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $guests = $_POST['guests'];

    // 🔴 DOUBLE BOOKING CHECK
    $check = "SELECT * FROM reservations 
              WHERE unit_id = '$unit_id'
              AND status != 'Cancelled'
              AND (
                    '$check_in' < check_out 
                    AND '$check_out' > check_in
                  )";

    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        $error = "❌ This unit is already booked for the selected dates.";
    } else {
        // Insert reservation
        $sql = "INSERT INTO reservations 
                (customer_id, unit_id, check_in, check_out, guests)
                VALUES 
                ('$customer_id', '$unit_id', '$check_in', '$check_out', '$guests')";

        if (mysqli_query($conn, $sql)) {
            $success = "✅ Reservation created successfully";
        } else {
            $error = "❌ Error creating reservation";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Reservation</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; }
        .box {
            width: 420px;
            margin: 60px auto;
            background: white;
            padding: 20px;
            border-radius: 6px;
        }
        select, input, button {
            width: 100%;
            padding: 8px;
            margin: 6px 0;
        }
        button {
            background: #0d6efd;
            color: white;
            border: none;
        }
        a { text-decoration: none; color: #0d6efd; }
    </style>
</head>
<body>

<div class="box">
    <h3>Create Reservation</h3>

    <?php
    if (isset($success)) echo "<p style='color:green'>$success</p>";
    if (isset($error)) echo "<p style='color:red'>$error</p>";
    ?>

    <form method="POST">
        <select name="customer_id" required>
            <option value="">Select Customer</option>
            <?php while ($c = mysqli_fetch_assoc($customers)) { ?>
                <option value="<?php echo $c['customer_id']; ?>">
                    <?php echo $c['full_name']; ?> (<?php echo $c['phone']; ?>)
                </option>
            <?php } ?>
        </select>

        <select name="unit_id" required>
            <option value="">Select Unit</option>
            <?php while ($u = mysqli_fetch_assoc($units)) { ?>
                <option value="<?php echo $u['unit_id']; ?>">
                    <?php echo $u['unit_name']; ?> - <?php echo $u['unit_type']; ?>
                </option>
            <?php } ?>
        </select>

        <input type="date" name="check_in" required>
        <input type="date" name="check_out" required>
        <input type="number" name="guests" placeholder="Number of Guests" required>

        <button name="add_reservation">Save Reservation</button>
    </form>

    <p><a href="view_reservations.php">View Reservations</a></p>
</div>

</body>
</html>
