<?php
require_once __DIR__ . '/../config/db.php';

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

<?php include("../includes/header.php"); ?>

<div class="dashboard-header">
    <div class="header-title">
        <h2>Customers List</h2>
        <p>Manage all registered customers</p>
    </div>
    <div class="quick-actions">
        <a href="add_customer.php" class="action-btn">
            <span>➕</span>
            <span>Add Customer</span>
        </a>
    </div>
</div>

<div class="glass-card">
    <div class="search-box">
        <form method="GET" style="display: flex; gap: 1rem; width: 100%;">
            <input type="text" name="search" placeholder="Search by name or phone" value="<?php echo htmlspecialchars($search); ?>" style="flex: 1; margin-bottom: 0;">
            <button type="submit" style="width: auto;">Search</button>
        </form>
    </div>

    <div class="table-responsive">
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>ID Number</th>
                <th>Registered Date</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td>#<?php echo $row['customer_id']; ?></td>
                <td><strong><?php echo $row['full_name']; ?></strong></td>
                <td><?php echo $row['phone']; ?></td>
                <td><?php echo $row['id_number']; ?></td>
                <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
