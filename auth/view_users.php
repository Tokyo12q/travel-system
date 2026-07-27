<?php
include("check_admin.php");
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/i18n.php';

// Add translations for user management if needed
$lang_dict['en']['manage_staff'] = 'Manage Staff Users';
$lang_dict['en']['view_staff'] = 'View Staff';
$lang_dict['en']['reset_password'] = 'Reset Password';
$lang_dict['en']['new_password'] = 'New Password';
$lang_dict['en']['password_reset_success'] = 'Password updated successfully!';
$lang_dict['en']['user_deleted'] = 'User deleted successfully!';

$lang_dict['ckb']['manage_staff'] = 'بەڕێوەبردنی کارمەندان';
$lang_dict['ckb']['view_staff'] = 'بینینی کارمەندان';
$lang_dict['ckb']['reset_password'] = 'گۆڕینی وشەی نهێنی';
$lang_dict['ckb']['new_password'] = 'وشەی نهێنی نوێ';
$lang_dict['ckb']['password_reset_success'] = 'وشەی نهێنی بە سەرکەوتوویی گۆڕدرا!';
$lang_dict['ckb']['user_deleted'] = 'بەکارهێنەر بە سەرکەوتوویی سڕایەوە!';

// Handle Password Reset
if (isset($_POST['reset_pwd'])) {
    $target_user_id = intval($_POST['user_id']);
    $new_pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    
    $update_sql = "UPDATE users SET password_hash = '$new_pass' WHERE user_id = $target_user_id";
    if (mysqli_query($conn, $update_sql)) {
        $success = __('password_reset_success');
    } else {
        $error = "Error updating password: " . mysqli_error($conn);
    }
}

// Handle User Deletion
if (isset($_GET['delete_user'])) {
    $delete_id = intval($_GET['delete_user']);
    // Protect logged in admin from self-deletion
    if ($delete_id != $_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM users WHERE user_id = $delete_id");
        $success = __('user_deleted');
    } else {
        $error = "You cannot delete your own logged-in account.";
    }
}

// Fetch all users
$users_result = mysqli_query($conn, "SELECT user_id, full_name, username, role FROM users ORDER BY user_id ASC");
?>

<?php include("../includes/header.php"); ?>

<div class="dashboard-header">
    <div class="header-title">
        <h2><?php echo __('manage_staff'); ?></h2>
        <p>View user credentials, reset passwords, and manage accounts</p>
    </div>
    <div class="quick-actions">
        <a href="add_user.php" class="action-btn">
            <span>➕</span>
            <span><?php echo __('add_staff'); ?></span>
        </a>
    </div>
</div>

<?php if (isset($success)) echo "<div class='alert success'>$success</div>"; ?>
<?php if (isset($error)) echo "<div class='alert error'>$error</div>"; ?>

<div class="glass-card">
    <h3><?php echo __('view_staff'); ?></h3>
    <div class="table-responsive">
        <table>
            <tr>
                <th>ID</th>
                <th><?php echo __('full_name'); ?></th>
                <th><?php echo __('username'); ?></th>
                <th><?php echo __('role'); ?></th>
                <th><?php echo __('actions'); ?></th>
            </tr>
            <?php while($user = mysqli_fetch_assoc($users_result)) { ?>
            <tr>
                <td>#<?php echo $user['user_id']; ?></td>
                <td><strong><?php echo htmlspecialchars($user['full_name']); ?></strong></td>
                <td><code><?php echo htmlspecialchars($user['username']); ?></code></td>
                <td>
                    <span class="badge <?php echo $user['role'] === 'Manager' ? 'badge-success' : 'badge-warning'; ?>">
                        <?php echo htmlspecialchars($user['role']); ?>
                    </span>
                </td>
                <td>
                    <!-- Reset Password Form -->
                    <form method="POST" style="display:inline-flex; gap: 5px; align-items: center;">
                        <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                        <input type="password" name="new_password" placeholder="<?php echo __('new_password'); ?>" required style="padding: 4px 8px; font-size: 0.85rem; width: 140px; margin: 0;">
                        <button type="submit" name="reset_pwd" class="badge badge-success" style="border:none; cursor:pointer; padding: 6px 10px; font-size: 0.85rem;">
                            🔑 <?php echo __('reset_password'); ?>
                        </button>
                    </form>

                    <?php if ($user['user_id'] != $_SESSION['user_id']) { ?>
                    <a href="?delete_user=<?php echo $user['user_id']; ?>" 
                       onclick="return confirm('Are you sure you want to delete this user?');" 
                       class="badge badge-danger" 
                       style="text-decoration:none; padding: 6px 10px; font-size: 0.85rem; margin-left: 5px;">
                        🗑️ <?php echo __('delete'); ?>
                    </a>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
