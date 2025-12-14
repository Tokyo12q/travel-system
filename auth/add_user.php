<?php
include("check_admin.php");
include("../config/db.php");


if (isset($_POST['add_user'])) {
    $name = $_POST['full_name'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $sql = "INSERT INTO users (full_name, username, password, role)
            VALUES ('$name', '$username', '$password', '$role')";

    if (mysqli_query($conn, $sql)) {
        echo "<p>User added successfully</p>";
    } else {
        echo "<p>Error adding user</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .box {
            width: 300px;
            margin: 100px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
        }
        input, select, button {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
        }
        button { background: #007bff; color: white; border: none; }
    </style>
</head>
<body>

<div class="box">
    <h3>Add User</h3>
    <form method="POST">
        <input type="text" name="full_name" placeholder="Full Name" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <select name="role" required>
            <option value="">Select Role</option>
            <option>Admin</option>
            <option>Manager</option>
            <option>Reception</option>
        </select>

        <button name="add_user">Add User</button>
    </form>
</div>

</body>
</html>
