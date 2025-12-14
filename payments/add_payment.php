<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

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

    $sql = "INSERT INTO payments (reservation_id, amount_paid, payment_type)
            VALUES ('$reservation_id', '$amount', '$type')";

    if (mysqli_query($conn, $sql)) {
        $success = "Payment recorded successfully";
    } else {
        $error = "Error recording payment";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Payment</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; }
        .box {
            width: 450px;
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
            background: #198754;
            color: white;
            border: none;
        }
    </style>
</head>
<body>

<div class="box">
    <h3>Add Payment</h3>

    <?php
    if (isset($success)) echo "<p style='color:green'>$success</p>";
    if (isset($error)) echo "<p style='color:red'>$error</p>";
    ?>

    <form method="POST">
        <select name="reservation_id" required>
            <option value="">Select Reservation</option>
            <?php while ($r = mysqli_fetch_assoc($reservations)) { ?>
                <option value="<?php echo $r['reservation_id']; ?>">
                    #<?php echo $r['reservation_id']; ?> - 
                    <?php echo $r['full_name']; ?> 
                    (<?php echo $r['unit_name']; ?>)
                    - Total: <?php echo $r['total_amount']; ?>
                </option>
            <?php } ?>
        </select>

        <input type="number" step="0.01" name="amount_paid" placeholder="Amount Paid" required>

        <select name="payment_type">
            <option>Cash</option>
            <option>Card</option>
            <option>Transfer</option>
        </select>

        <button name="add_payment">Save Payment</button>
    </form>
</div>

</body>
</html>
