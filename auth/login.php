<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/i18n.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['full_name'];

        header("Location: ../dashboard.php");
        exit();
    } else {
        $error = get_lang() === 'ckb' ? "ناوی بەکارهێنەر یان وشەی نهێنی هەڵەیە" : "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="<?php echo get_lang(); ?>" dir="<?php echo get_dir(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('login'); ?> - <?php echo __('booking_service'); ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        <?php if (get_dir() === 'rtl'): ?>
        body {
            direction: rtl;
            font-family: 'Vazirmatn', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .password-toggle {
            right: auto !important;
            left: 12px !important;
        }
        <?php endif; ?>
        .login-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            position: relative;
            z-index: 1;
        }
        .login-box {
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .login-logo {
            font-size: 3rem;
            margin-bottom: 1rem;
            animation: rotate 20s linear infinite;
        }
        .lang-switcher-login {
            margin-bottom: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(212, 175, 55, 0.15);
            padding: 4px 12px;
            border-radius: 20px;
            border: 1px solid rgba(212, 175, 55, 0.3);
            font-size: 0.85rem;
            font-weight: 600;
        }
        .lang-btn {
            color: var(--text-dark);
            text-decoration: none;
            padding: 2px 6px;
            border-radius: 4px;
            transition: all 0.2s ease;
        }
        .lang-btn.active, .lang-btn:hover {
            color: #b5952f;
            background: rgba(255, 255, 255, 0.8);
        }
    </style>
</head>
<body>

<div class="bg-animation"></div>

<div class="login-wrapper">
    <div class="login-box glass-card">
        <div class="lang-switcher-login">
            🌐
            <a href="?lang=en" class="lang-btn <?php echo get_lang() === 'en' ? 'active' : ''; ?>">EN</a>
            <span>|</span>
            <a href="?lang=ckb" class="lang-btn <?php echo get_lang() === 'ckb' ? 'active' : ''; ?>">کوردی</a>
        </div>

        <div class="login-logo">🏕️</div>
        <h3><?php echo __('booking_service'); ?></h3>
        <p style="color: var(--text-dark); margin-bottom: 1.5rem;"><?php echo __('please_login'); ?></p>

        <?php if (isset($error)) echo "<div class='alert error'>$error</div>"; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="<?php echo __('username'); ?>" required>
            <div class="password-wrapper">
                <input type="password" name="password" id="login_password" placeholder="<?php echo __('password'); ?>" required>
                <span class="password-toggle" onclick="togglePassword('login_password', this)">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                </span>
            </div>
            <button type="submit" name="login"><?php echo __('login_securely'); ?></button>
        </form>
    </div>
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

</body>
</html>
