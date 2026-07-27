<?php
require_once __DIR__ . '/../config/db.php';

$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

$sql = "SELECT u.unit_name, u.unit_type, u.status, u.price_per_day,
        (SELECT COUNT(*) FROM reservations r WHERE r.unit_id = u.unit_id AND r.status != 'Cancelled') as total_bookings
        FROM units u";

if ($status_filter) {
    $sql .= " WHERE u.status = '$status_filter'";
}

$result = mysqli_query($conn, $sql);
?>

<?php include("../includes/header.php"); ?>

<div class="dashboard-header">
    <div class="header-title">
        <h2>Occupancy Report</h2>
        <p>Current status and performance of all units</p>
    </div>
</div>

<div class="glass-card">
    <div class="search-box">
        <form method="GET" style="display: flex; gap: 1rem; align-items: flex-end; width: 100%;">
            <div style="flex: 1; max-width: 300px;">
                <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block; font-size: 0.85rem;">Filter by Status</label>
                <select name="status" style="margin-bottom: 0;">
                    <option value="">All Units</option>
                    <option value="Available" <?php if($status_filter == 'Available') echo 'selected'; ?>>Available</option>
                    <option value="Occupied" <?php if($status_filter == 'Occupied') echo 'selected'; ?>>Occupied</option>
                    <option value="Maintenance" <?php if($status_filter == 'Maintenance') echo 'selected'; ?>>Maintenance</option>
                </select>
            </div>
            <button type="submit" style="height: 44px; padding: 0 2rem; width: auto;">Filter</button>
        </form>
    </div>

    <div class="table-responsive">
        <table>
            <tr>
                <th>Unit</th>
                <th>Type</th>
                <th>Price/Day</th>
                <th>Total Past Bookings</th>
                <th>Current Status</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><strong><?php echo $row['unit_name']; ?></strong></td>
                <td><?php echo $row['unit_type']; ?></td>
                <td>$<?php echo number_format($row['price_per_day'], 2); ?></td>
                <td><?php echo $row['total_bookings']; ?></td>
                <td>
                    <span class="badge <?php 
                        echo $row['status'] == 'Available' ? 'badge-success' : 
                            ($row['status'] == 'Occupied' ? 'badge-warning' : 'badge-danger'); 
                    ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
