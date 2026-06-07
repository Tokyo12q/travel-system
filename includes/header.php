<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: /travel_mgmt_system_full/auth/login.php");
    exit();
}
$base_url = "/travel_mgmt_system_full/";
$current_page = basename($_SERVER['PHP_SELF']);

if (!function_exists('isActive')) {
    function isActive($page, $current) {
        return $current === $page ? 'active' : '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Service</title>
    <!-- Chart.js (Local) -->
    <script src="<?php echo $base_url; ?>assets/js/chart.umd.min.js"></script>
    <!-- Anime.js (Local) -->
    <script src="<?php echo $base_url; ?>assets/js/anime.min.js"></script>
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>

<div class="bg-animation"></div>

<div class="container-wrapper">
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-brand">
            <div class="brand-logo">🏕️</div>
            <div class="brand-text">
                <h1>Booking Service</h1>
                <p>Advanced System</p>
            </div>
        </div>

        <div class="navbar-actions">
            <div class="user-menu">
                <div class="user-avatar"><?php echo mb_substr($_SESSION['name'], 0, 1); ?></div>
                <div class="user-info">
                    <span class="user-name"><?php echo $_SESSION['name']; ?></span>
                    <span class="user-role"><?php echo $_SESSION['role']; ?></span>
                </div>
            </div>

            <a href="<?php echo $base_url; ?>auth/logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <div class="main-container">
        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h3>Manager Panel</h3>
                <p>Quick access to all features</p>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">Main</div>
                <a href="<?php echo $base_url; ?>dashboard.php" class="menu-item <?php echo isActive('dashboard.php', $current_page); ?>">
                    <span class="menu-icon">📊</span> Dashboard
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">Customers</div>
                <a href="<?php echo $base_url; ?>customers/add_customer.php" class="menu-item <?php echo isActive('add_customer.php', $current_page); ?>">
                    <span class="menu-icon">➕</span> Add Customer
                </a>
                <a href="<?php echo $base_url; ?>customers/view_customers.php" class="menu-item <?php echo isActive('view_customers.php', $current_page); ?>">
                    <span class="menu-icon">👥</span> View Customers
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">Units</div>
                <a href="<?php echo $base_url; ?>units/add_unit.php" class="menu-item <?php echo isActive('add_unit.php', $current_page); ?>">
                    <span class="menu-icon">➕</span> Add Unit
                </a>
                <a href="<?php echo $base_url; ?>units/view_units.php" class="menu-item <?php echo isActive('view_units.php', $current_page); ?>">
                    <span class="menu-icon">🏕️</span> View Units
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">Reservations</div>
                <a href="<?php echo $base_url; ?>reservations/add_reservation.php" class="menu-item <?php echo isActive('add_reservation.php', $current_page); ?>">
                    <span class="menu-icon">➕</span> Add Reservation
                </a>
                <a href="<?php echo $base_url; ?>reservations/view_reservations.php" class="menu-item <?php echo isActive('view_reservations.php', $current_page); ?>">
                    <span class="menu-icon">📅</span> View Reservations
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">Payments & Reports</div>
                <a href="<?php echo $base_url; ?>payments/add_payment.php" class="menu-item <?php echo isActive('add_payment.php', $current_page); ?>">
                    <span class="menu-icon">💳</span> Add Payment
                </a>
                <a href="<?php echo $base_url; ?>payments/view_payments.php" class="menu-item <?php echo isActive('view_payments.php', $current_page); ?>">
                    <span class="menu-icon">💰</span> View Payments
                </a>
                <a href="<?php echo $base_url; ?>reports/income_report.php" class="menu-item <?php echo isActive('income_report.php', $current_page); ?>">
                    <span class="menu-icon">📈</span> Income Report
                </a>
            </div>
            
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'Manager') { ?>
            <div class="menu-section">
                <div class="menu-section-title">Manager Tools</div>
                <a href="<?php echo $base_url; ?>auth/add_user.php" class="menu-item <?php echo isActive('add_user.php', $current_page); ?>">
                    <span class="menu-icon">👤</span> Add Staff
                </a>
                <a href="<?php echo $base_url; ?>coupons/manage_coupons.php" class="menu-item <?php echo isActive('manage_coupons.php', $current_page); ?>">
                    <span class="menu-icon">🎟️</span> Manage Coupons
                </a>
            </div>
            <?php } ?>
        </aside>

        <!-- Main Content -->
        <main class="content">
