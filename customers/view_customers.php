<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $sql = "SELECT * FROM customers 
            WHERE full_name LIKE '%$search%' 
            OR phone LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM customers";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customers</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; }
        table {
            width: 90%;
            margin: 30px auto;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        th {
            background: #198754;
            color: white;
        }
        .search-box {
            width: 90%;
            margin: 20px auto;
            text-align: right;
        }
        input {
            padding: 6px;
        }
        a { color: #198754; text-decoration: none; }
    </style>
</head>
<body>

<h2 style="text-align:center">Customers List</h2>

<div class="search-box">
    <form method="GET">
        <input type="text" name="search" placeholder="Search by name or phone">
        <button>Search</button>
    </form>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>ID Number</th>
        <th>Created</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['customer_id']; ?></td>
        <td><?php echo $row['full_name']; ?></td>
        <td><?php echo $row['phone']; ?></td>
        <td><?php echo $row['id_number']; ?></td>
        <td><?php echo $row['created_at']; ?></td>
    </tr>
    <?php } ?>
</table>

<p style="text-align:center">
    <a href="../dashboard.php">Back to Dashboard</a>
</p>

</body>
</html>
