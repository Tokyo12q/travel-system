<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/i18n.php';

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
<html lang="<?php echo get_lang(); ?>" dir="<?php echo get_dir(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('booking_service'); ?></title>
    <!-- Chart.js (Local) -->
    <script src="<?php echo $base_url; ?>assets/js/chart.umd.min.js"></script>
    <!-- Anime.js (Local) -->
    <script src="<?php echo $base_url; ?>assets/js/anime.min.js"></script>
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css?v=<?php echo time(); ?>">
    <style>
        <?php if (get_dir() === 'rtl'): ?>
        body {
            direction: rtl;
            text-align: right;
            font-family: 'Vazirmatn', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            border-right: none;
            border-left: 1px solid rgba(212, 175, 55, 0.2);
        }
        .menu-icon {
            margin-right: 0;
            margin-left: 10px;
        }
        .user-menu {
            flex-direction: row-reverse;
        }
        .navbar-actions {
            flex-direction: row-reverse;
        }
        .glass-card table th, .glass-card table td {
            text-align: right;
        }
        <?php endif; ?>
        .lang-switcher {
            display: flex;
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

<div class="container-wrapper">
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-brand">
            <div class="brand-logo">🏕️</div>
            <div class="brand-text">
                <h1><?php echo __('booking_service'); ?></h1>
                <p><?php echo __('advanced_system'); ?></p>
            </div>
        </div>

        <div class="navbar-actions">
            <div class="lang-switcher">
                🌐
                <a href="?lang=en" class="lang-btn <?php echo get_lang() === 'en' ? 'active' : ''; ?>">EN</a>
                <span>|</span>
                <a href="?lang=ckb" class="lang-btn <?php echo get_lang() === 'ckb' ? 'active' : ''; ?>">کوردی</a>
            </div>

            <div class="user-menu">
                <div class="user-avatar"><?php echo mb_substr($_SESSION['name'], 0, 1); ?></div>
                <div class="user-info">
                    <span class="user-name"><?php echo $_SESSION['name']; ?></span>
                    <span class="user-role"><?php echo $_SESSION['role']; ?></span>
                </div>
            </div>

            <a href="<?php echo $base_url; ?>auth/logout.php" class="logout-btn"><?php echo __('logout'); ?></a>
        </div>
    </nav>

    <div class="main-container">
        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h3><?php echo __('manager_panel'); ?></h3>
                <p><?php echo __('quick_access'); ?></p>
            </div>

            <div class="menu-section">
                <div class="menu-section-title"><?php echo __('main'); ?></div>
                <a href="<?php echo $base_url; ?>dashboard.php" class="menu-item <?php echo isActive('dashboard.php', $current_page); ?>">
                    <span class="menu-icon">📊</span> <?php echo __('dashboard'); ?>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-section-title"><?php echo __('customers'); ?></div>
                <a href="<?php echo $base_url; ?>customers/add_customer.php" class="menu-item <?php echo isActive('add_customer.php', $current_page); ?>">
                    <span class="menu-icon">➕</span> <?php echo __('add_customer'); ?>
                </a>
                <a href="<?php echo $base_url; ?>customers/view_customers.php" class="menu-item <?php echo isActive('view_customers.php', $current_page); ?>">
                    <span class="menu-icon">👥</span> <?php echo __('view_customers'); ?>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-section-title"><?php echo __('units'); ?></div>
                <a href="<?php echo $base_url; ?>units/add_unit.php" class="menu-item <?php echo isActive('add_unit.php', $current_page); ?>">
                    <span class="menu-icon">➕</span> <?php echo __('add_unit'); ?>
                </a>
                <a href="<?php echo $base_url; ?>units/view_units.php" class="menu-item <?php echo isActive('view_units.php', $current_page); ?>">
                    <span class="menu-icon">🏕️</span> <?php echo __('view_units'); ?>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-section-title"><?php echo __('reservations'); ?></div>
                <a href="<?php echo $base_url; ?>reservations/add_reservation.php" class="menu-item <?php echo isActive('add_reservation.php', $current_page); ?>">
                    <span class="menu-icon">➕</span> <?php echo __('add_reservation'); ?>
                </a>
                <a href="<?php echo $base_url; ?>reservations/view_reservations.php" class="menu-item <?php echo isActive('view_reservations.php', $current_page); ?>">
                    <span class="menu-icon">📅</span> <?php echo __('view_reservations'); ?>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-section-title"><?php echo __('payments_reports'); ?></div>
                <a href="<?php echo $base_url; ?>payments/add_payment.php" class="menu-item <?php echo isActive('add_payment.php', $current_page); ?>">
                    <span class="menu-icon">💳</span> <?php echo __('add_payment'); ?>
                </a>
                <a href="<?php echo $base_url; ?>payments/view_payments.php" class="menu-item <?php echo isActive('view_payments.php', $current_page); ?>">
                    <span class="menu-icon">💰</span> <?php echo __('view_payments'); ?>
                </a>
                <a href="<?php echo $base_url; ?>reports/income_report.php" class="menu-item <?php echo isActive('income_report.php', $current_page); ?>">
                    <span class="menu-icon">📈</span> <?php echo __('income_report'); ?>
                </a>
            </div>
            
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'Manager') { ?>
            <div class="menu-section">
                <div class="menu-section-title"><?php echo __('manager_tools'); ?></div>
                <a href="<?php echo $base_url; ?>auth/add_user.php" class="menu-item <?php echo isActive('add_user.php', $current_page); ?>">
                    <span class="menu-icon">➕</span> <?php echo __('add_staff'); ?>
                </a>
                <a href="<?php echo $base_url; ?>auth/view_users.php" class="menu-item <?php echo isActive('view_users.php', $current_page); ?>">
                    <span class="menu-icon">👥</span> <?php echo __('view_staff'); ?>
                </a>
                <a href="<?php echo $base_url; ?>coupons/manage_coupons.php" class="menu-item <?php echo isActive('manage_coupons.php', $current_page); ?>">
                    <span class="menu-icon">🎟️</span> <?php echo __('manage_coupons'); ?>
                </a>
            </div>
            <?php } ?>
        </aside>

        <!-- Main Content -->
        <main class="content">
