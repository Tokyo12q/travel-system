<?php
require_once __DIR__ . '/../config/db.php';

// Handle Mark Available
if (isset($_GET['mark_available'])) {
    $uid = $_GET['mark_available'];
    mysqli_query($conn, "UPDATE units SET status = 'Available' WHERE unit_id = '$uid'");
    header("Location: view_units.php");
    exit();
}

// Handle Archive Unit
if (isset($_GET['archive_unit'])) {
    $uid = $_GET['archive_unit'];
    if (mysqli_query($conn, "UPDATE units SET status = 'Archived' WHERE unit_id = '$uid'")) {
        header("Location: view_units.php?msg=archived");
    } else {
        header("Location: view_units.php?error=cannot_archive");
    }
    exit();
}

// Handle Restore Unit
if (isset($_GET['restore_unit'])) {
    $uid = $_GET['restore_unit'];
    if (mysqli_query($conn, "UPDATE units SET status = 'Available' WHERE unit_id = '$uid'")) {
        header("Location: view_units.php?msg=restored");
    }
    exit();
}

// Handle Delete Unit (Cascade)
if (isset($_GET['delete_unit'])) {
    $uid = $_GET['delete_unit'];
    try {
        // Delete related payments first
        $res_query = mysqli_query($conn, "SELECT reservation_id FROM reservations WHERE unit_id = '$uid'");
        while ($res = mysqli_fetch_assoc($res_query)) {
            $rid = $res['reservation_id'];
            mysqli_query($conn, "DELETE FROM payments WHERE reservation_id = '$rid'");
        }
        // Delete related reservations
        mysqli_query($conn, "DELETE FROM reservations WHERE unit_id = '$uid'");
        // Delete the unit
        if (mysqli_query($conn, "DELETE FROM units WHERE unit_id = '$uid'")) {
            header("Location: view_units.php?msg=deleted");
        } else {
            header("Location: view_units.php?error=cannot_delete");
        }
    } catch (mysqli_sql_exception $e) {
        header("Location: view_units.php?error=cannot_delete");
    }
    exit();
}

// Handle Filtering
$type_filter = isset($_GET['type']) ? $_GET['type'] : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'active';

$query = "SELECT * FROM units WHERE 1=1";

if ($status_filter == 'archived') {
    $query .= " AND status = 'Archived'";
} else {
    $query .= " AND status != 'Archived'";
}

if (!empty($type_filter)) {
    $query .= " AND unit_type = '$type_filter'";
}
$result = mysqli_query($conn, $query);

// All possible unit types
$all_types = ['Single Room', 'Double Room', 'Suite', 'Apartment', 'Villa'];
?>

<?php include("../includes/header.php"); ?>

<div class="dashboard-header">
    <div class="header-title">
        <h2><?php echo $status_filter == 'archived' ? 'Archived Units' : 'Units List'; ?></h2>
        <p>Manage all registered units and their statuses</p>
    </div>
    <div class="quick-actions">
        <a href="view_units.php?status=<?php echo $status_filter == 'archived' ? 'active' : 'archived'; ?>" class="action-btn" style="background: #d4af37; color: #fff; margin-right: 10px;">
            <span><?php echo $status_filter == 'archived' ? '📋' : '📦'; ?></span>
            <span><?php echo $status_filter == 'archived' ? 'View Active' : 'View Archived'; ?></span>
        </a>
        <a href="add_unit.php" class="action-btn">
            <span>➕</span>
            <span>Add Unit</span>
        </a>
    </div>
</div>

<div class="glass-card" style="margin-bottom: 2rem;">
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'archived') echo "<div class='alert success' style='margin-bottom: 1rem;'>Unit archived successfully.</div>"; ?>
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'restored') echo "<div class='alert success' style='margin-bottom: 1rem;'>Unit restored successfully.</div>"; ?>
    <?php if (isset($_GET['error']) && $_GET['error'] == 'cannot_archive') echo "<div class='alert error' style='margin-bottom: 1rem;'>Error archiving unit.</div>"; ?>
    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') echo "<div class='alert success' style='margin-bottom: 1rem;'>Unit and all linked reservations deleted successfully.</div>"; ?>
    <?php if (isset($_GET['error']) && $_GET['error'] == 'cannot_delete') echo "<div class='alert error' style='margin-bottom: 1rem;'>Cannot delete unit. An unexpected error occurred.</div>"; ?>
    <form method="GET" style="display: flex; gap: 1rem; align-items: center;">
        <input type="hidden" name="status" value="<?php echo $status_filter; ?>">
        <label style="color: var(--text-dark); font-weight: 600;">Filter by Type:</label>
        <select name="type" style="width: auto; margin-bottom: 0;" onchange="this.form.submit()">
            <option value="">All Units</option>
            <?php foreach ($all_types as $t) { ?>
                <option value="<?php echo $t; ?>" <?php echo $type_filter == $t ? 'selected' : ''; ?>>
                    <?php echo $t; ?>
                </option>
            <?php } ?>
        </select>
    </form>
</div>

<div class="glass-card">
    <div class="table-responsive">
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Type</th>
                <th>Capacity</th>
                <th>Price/Day</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td>#<?php echo $row['unit_id']; ?></td>
                <td><strong><?php echo $row['unit_name']; ?></strong></td>
                <td><?php echo $row['unit_type']; ?></td>
                <td><?php echo $row['capacity']; ?> Persons</td>
                <td>$<?php echo number_format($row['price_per_day'], 2); ?></td>
                <td>
                    <span class="badge <?php echo $row['status'] == 'Available' ? 'badge-success' : 'badge-danger'; ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
                <td>
                    <?php if ($row['status'] == 'Archived') { ?>
                        <a href="?restore_unit=<?php echo $row['unit_id']; ?>" class="badge badge-success" style="text-decoration: none; padding: 0.4rem 0.8rem; margin-bottom: 0.2rem; display: inline-block;">↩️ Restore</a>
                    <?php } else { ?>
                        <?php if ($row['status'] == 'Rented') { ?>
                            <a href="?mark_available=<?php echo $row['unit_id']; ?>" class="badge badge-success" style="text-decoration: none; padding: 0.4rem 0.8rem; margin-bottom: 0.2rem; display: inline-block;">✔️ Mark Available</a>
                        <?php } else { ?>
                            <span style="color: var(--text-dark); font-size: 0.8rem; margin-right: 0.5rem; display: inline-block; margin-bottom: 0.2rem;">-</span>
                        <?php } ?>
                        <a href="?archive_unit=<?php echo $row['unit_id']; ?>" class="badge badge-warning" style="text-decoration: none; padding: 0.4rem 0.8rem; display: inline-block; background: #f59e0b; color: white; margin-bottom: 0.2rem;">📦 Archive</a>
                    <?php } ?>
                    <a href="?delete_unit=<?php echo $row['unit_id']; ?>" class="badge badge-danger" style="text-decoration: none; padding: 0.4rem 0.8rem; display: inline-flex; align-items: center; background: #ef4444; color: white;" onclick="return confirm('WARNING: This will permanently delete this unit AND all reservations and payments linked to it. Are you absolutely sure?');">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px;"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> 
                        Hard Delete
                    </a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
