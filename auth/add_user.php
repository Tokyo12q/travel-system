<?php
include("check_admin.php");
require_once __DIR__ . '/../config/db.php';

if (isset($_POST['add_user'])) {
    $name = $_POST['full_name'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (full_name, username, password_hash, role)
            VALUES ('$name', '$username', '$password', '$role')";

    if (mysqli_query($conn, $sql)) {
        $success = "User added successfully!";
    } else {
        $error = "Error adding user: " . mysqli_error($conn);
    }
}
?>

<?php include("../includes/header.php"); ?>

<div class="dashboard-header">
    <div class="header-title">
        <h2>Add System User</h2>
        <p>Create a new account for staff</p>
    </div>
</div>

<div class="glass-card" style="max-width: 600px; margin: 0 auto;">
    <h3>User Details</h3>

    <?php if (isset($success)) echo "<div class='alert success'>$success</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert error'>$error</div>"; ?>

    <form method="POST">
        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Full Name</label>
        <input type="text" name="full_name" placeholder="e.g. John Doe" required>

        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Username</label>
        <input type="text" name="username" placeholder="johndoe123" required>

        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Password</label>
        <div class="password-wrapper">
            <input type="password" name="password" id="add_user_password" placeholder="Secure Password" required>
            <span class="password-toggle" onclick="togglePassword('add_user_password', this)">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
            </span>
        </div>

        <label style="color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Role</label>
        <select name="role" required>
            <option value="">Select Role</option>
            <option>Manager</option>
            <option>Reception</option>
        </select>

        <button type="submit" name="add_user" style="margin-top: 1rem;">Create User</button>
    </form>
</div>

<script>
function togglePassword(inputId, iconSpan) {
    const input = document.getElementById(inputId);
    const eyeIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
    const eyeOffIcon = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>';

    if (input.type === "password") {
        input.type = "text";
        iconSpan.innerHTML = eyeOffIcon;
    } else {
        input.type = "password";
        iconSpan.innerHTML = eyeIcon;
    }
}
</script>

<?php include("../includes/footer.php"); ?>
