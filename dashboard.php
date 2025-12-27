<?php
session_start();

// Protect dashboard
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>داشبۆرد - سیستەمی پێشکەوتوو</title>
    
    <!-- Chart.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
    
    <!-- Anime.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #ec4899;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #0f172a;
            --dark-light: #1e293b;
            --text: #cbd5e1;
            --text-dark: #64748b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--dark);
            color: var(--text);
            direction: rtl;
            overflow-x: hidden;
        }

        /* Animated Background */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
        }

        .bg-animation::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.1) 0%, transparent 70%);
            animation: pulse 15s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(10%, 10%) scale(1.1); }
        }

        .container-wrapper {
            position: relative;
            z-index: 1;
        }

        /* Top Navbar */
        .navbar {
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(99, 102, 241, 0.2);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .brand-logo {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .brand-text h1 {
            font-size: 1.3rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .brand-text p {
            font-size: 0.75rem;
            color: var(--text-dark);
        }

        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .search-box {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-box input {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(99, 102, 241, 0.3);
            padding: 0.7rem 3rem 0.7rem 1.5rem;
            border-radius: 25px;
            color: var(--text);
            width: 250px;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.3);
            width: 300px;
        }

        .search-box::after {
            content: "🔍";
            position: absolute;
            left: 1rem;
            pointer-events: none;
        }

        .notifications {
            position: relative;
            width: 40px;
            height: 40px;
            background: rgba(99, 102, 241, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .notifications:hover {
            background: rgba(99, 102, 241, 0.4);
            transform: scale(1.1);
        }

        .notifications::before {
            content: "🔔";
            font-size: 1.2rem;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            left: -5px;
            background: var(--danger);
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: rgba(99, 102, 241, 0.1);
            padding: 0.5rem 1rem;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .user-menu:hover {
            background: rgba(99, 102, 241, 0.2);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.1rem;
            color: white;
        }

        .user-info span {
            display: block;
        }

        .user-name {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .user-role {
            font-size: 0.75rem;
            color: var(--text-dark);
        }

        .menu-toggle {
            display: none;
            background: rgba(99, 102, 241, 0.2);
            border: none;
            padding: 0.7rem 1rem;
            border-radius: 10px;
            color: var(--text);
            cursor: pointer;
            font-size: 1.3rem;
        }

        .logout-btn {
            background: linear-gradient(135deg, var(--danger), #dc2626);
            color: white;
            padding: 0.7rem 1.5rem;
            border-radius: 20px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
            display: inline-block;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.4);
        }

        /* Layout */
        .main-container {
            display: flex;
            min-height: calc(100vh - 89px);
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(20px);
            border-left: 1px solid rgba(99, 102, 241, 0.2);
            padding: 2rem 0;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }

        .sidebar.mobile-hidden {
            transform: translateX(100%);
        }

        .sidebar-header {
            padding: 0 1.5rem 1.5rem;
            border-bottom: 1px solid rgba(99, 102, 241, 0.2);
            margin-bottom: 1.5rem;
        }

        .sidebar-header h3 {
            font-size: 1.1rem;
            color: var(--text);
            margin-bottom: 0.5rem;
        }

        .sidebar-header p {
            font-size: 0.8rem;
            color: var(--text-dark);
        }

        .menu-section {
            padding: 0 1rem;
            margin-bottom: 1.5rem;
        }

        .menu-section-title {
            font-size: 0.75rem;
            color: var(--text-dark);
            text-transform: uppercase;
            padding: 0 0.5rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.9rem 1rem;
            margin: 0.3rem 0;
            border-radius: 10px;
            color: var(--text);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .menu-item::before {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            width: 3px;
            height: 100%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .menu-item:hover {
            background: rgba(99, 102, 241, 0.15);
            transform: translateX(-5px);
            color: white;
        }

        .menu-item:hover::before {
            transform: scaleY(1);
        }

        .menu-icon {
            font-size: 1.2rem;
            width: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Main Content */
        .content {
            flex: 1;
            padding: 2rem;
            overflow-y: auto;
        }

        /* Dashboard Header */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .header-title h2 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-title p {
            color: var(--text-dark);
        }

        .quick-actions {
            display: flex;
            gap: 1rem;
        }

        .action-btn {
            background: rgba(99, 102, 241, 0.2);
            border: 1px solid rgba(99, 102, 241, 0.3);
            padding: 0.8rem 1.5rem;
            border-radius: 12px;
            color: var(--text);
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .action-btn:hover {
            background: rgba(99, 102, 241, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            padding: 1.8rem;
            border-radius: 16px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.2), transparent);
            border-radius: 50%;
            transform: translate(30%, -30%);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(99, 102, 241, 0.3);
            border-color: var(--primary);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            background: rgba(99, 102, 241, 0.2);
        }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.85rem;
            padding: 0.3rem 0.7rem;
            border-radius: 20px;
            font-weight: 600;
        }

        .stat-trend.up {
            background: rgba(16, 185, 129, 0.2);
            color: var(--success);
        }

        .stat-trend.down {
            background: rgba(239, 68, 68, 0.2);
            color: var(--danger);
        }

        .stat-title {
            color: var(--text-dark);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 2.2rem;
            font-weight: bold;
            color: white;
            margin-bottom: 0.5rem;
        }

        .stat-subtitle {
            font-size: 0.8rem;
            color: var(--text-dark);
        }

        /* Charts Section */
        .charts-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .chart-card {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            padding: 2rem;
            border-radius: 16px;
            transition: all 0.3s ease;
        }

        .chart-card:hover {
            border-color: var(--primary);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.2);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .chart-header h3 {
            font-size: 1.2rem;
            color: white;
        }

        .chart-tabs {
            display: flex;
            gap: 0.5rem;
        }

        .chart-tab {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            background: rgba(99, 102, 241, 0.1);
            color: var(--text-dark);
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.85rem;
        }

        .chart-tab.active {
            background: rgba(99, 102, 241, 0.3);
            color: white;
        }

        /* Activity Feed */
        .activity-feed {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            padding: 2rem;
            border-radius: 16px;
            margin-bottom: 2rem;
        }

        .activity-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .activity-header h3 {
            font-size: 1.2rem;
            color: white;
        }

        .view-all {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .view-all:hover {
            color: var(--secondary);
        }

        .activity-item {
            display: flex;
            gap: 1rem;
            padding: 1rem;
            background: rgba(99, 102, 241, 0.05);
            border-radius: 10px;
            margin-bottom: 0.8rem;
            transition: all 0.3s ease;
        }

        .activity-item:hover {
            background: rgba(99, 102, 241, 0.1);
            transform: translateX(-5px);
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .activity-icon.success {
            background: rgba(16, 185, 129, 0.2);
        }

        .activity-icon.warning {
            background: rgba(245, 158, 11, 0.2);
        }

        .activity-icon.info {
            background: rgba(99, 102, 241, 0.2);
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            color: white;
            font-weight: 500;
            margin-bottom: 0.3rem;
        }

        .activity-time {
            font-size: 0.8rem;
            color: var(--text-dark);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .charts-section {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 1024px) {
            .sidebar {
                position: fixed;
                right: 0;
                top: 89px;
                height: calc(100vh - 89px);
                z-index: 999;
            }

            .menu-toggle {
                display: block;
            }

            .search-box {
                display: none;
            }

            .quick-actions {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 1rem;
            }

            .brand-text p {
                display: none;
            }

            .user-info {
                display: none;
            }

            .notifications {
                display: none;
            }

            .content {
                padding: 1rem;
            }

            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .chart-tabs {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 480px) {
            .navbar-brand {
                gap: 0.5rem;
            }

            .brand-logo {
                width: 35px;
                height: 35px;
                font-size: 1.2rem;
            }

            .brand-text h1 {
                font-size: 1rem;
            }

            .stat-card {
                padding: 1.2rem;
            }

            .stat-value {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>

<div class="bg-animation"></div>

<div class="container-wrapper">
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="navbar-brand">
            <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
            <div class="brand-logo">🏨</div>
            <div class="brand-text">
                <h1>سیستەمی گەشتیاری</h1>
                <p>بەڕێوەبردنی پێشکەوتوو</p>
            </div>
        </div>

        <div class="navbar-actions">
            <div class="search-box">
                <input type="text" placeholder="گەڕان...">
            </div>

            <div class="notifications">
                <div class="notification-badge">5</div>
            </div>

            <div class="user-menu">
                <div class="user-avatar"><?php echo mb_substr($_SESSION['name'], 0, 1); ?></div>
                <div class="user-info">
                    <span class="user-name"><?php echo $_SESSION['name']; ?></span>
                    <span class="user-role"><?php echo $_SESSION['role']; ?></span>
                </div>
            </div>

            <a href="auth/logout.php" class="logout-btn">چوونەدەرەوە</a>
        </div>
    </nav>

    <div class="main-container">
        <!-- SIDEBAR -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h3>پانێڵی بەڕێوەبردن</h3>
                <p>دەستڕاگەیشتنی خێرا بۆ هەموو تایبەتمەندییەکان</p>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">سەرەکی</div>
                <a href="dashboard.php" class="menu-item">
                    <span class="menu-icon">📊</span>
                    <span>داشبۆرد</span>
                </a>
                <?php if ($_SESSION['role'] == 'Admin') { ?>
                    <a href="auth/add_user.php" class="menu-item">
                        <span class="menu-icon">👤</span>
                        <span>زیادکردنی بەکارهێنەر</span>
                    </a>
                <?php } ?>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">یەکەکان</div>
                <a href="#" class="menu-item">
                    <span class="menu-icon">🏢</span>
                    <span>بەڕێوەبردنی یەکەکان</span>
                </a>
                <a href="units/add_unit.php" class="menu-item">
                    <span class="menu-icon">➕</span>
                    <span>زیادکردنی یەکە</span>
                </a>
                <a href="units/view_units.php" class="menu-item">
                    <span class="menu-icon">👁️</span>
                    <span>بینینی یەکەکان</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">کڕیاران</div>
                <a href="#" class="menu-item">
                    <span class="menu-icon">👥</span>
                    <span>بەڕێوەبردنی کڕیاران</span>
                </a>
                <a href="customers/add_customer.php" class="menu-item">
                    <span class="menu-icon">➕</span>
                    <span>زیادکردنی کڕیار</span>
                </a>
                <a href="customers/view_customers.php" class="menu-item">
                    <span class="menu-icon">👁️</span>
                    <span>بینینی کڕیاران</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">حجزەکان</div>
                <a href="#" class="menu-item">
                    <span class="menu-icon">📅</span>
                    <span>حجزەکان</span>
                </a>
                <a href="reservations/add_reservation.php" class="menu-item">
                    <span class="menu-icon">➕</span>
                    <span>دروستکردنی حجز</span>
                </a>
                <a href="reservations/view_reservations.php" class="menu-item">
                    <span class="menu-icon">👁️</span>
                    <span>بینینی حجزەکان</span>
                </a>
                <a href="reservations/update_status.php" class="menu-item">
                    <span class="menu-icon">🔄</span>
                    <span>نوێکردنەوەی حاڵەت</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">دارایی</div>
                <a href="#" class="menu-item">
                    <span class="menu-icon">💰</span>
                    <span>پارەدانەکان</span>
                </a>
                <a href="payments/add_payment.php" class="menu-item">
                    <span class="menu-icon">➕</span>
                    <span>زیادکردنی پارەدان</span>
                </a>
                <a href="payments/view_payments.php" class="menu-item">
                    <span class="menu-icon">👁️</span>
                    <span>بینینی پارەدانەکان</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-section-title">ڕاپۆرتەکان</div>
                <a href="#" class="menu-item">
                    <span class="menu-icon">📈</span>
                    <span>ڕاپۆرتەکان</span>
                </a>
                <a href="reports/income_report.php" class="menu-item">
                    <span class="menu-icon">💵</span>
                    <span>ڕاپۆرتی داهات</span>
                </a>
                <a href="reports/occupancy_report.php" class="menu-item">
                    <span class="menu-icon">📊</span>
                    <span>ڕاپۆرتی داگیرکردن</span>
                </a>
            </div>
        </aside>

        <!-- CONTENT -->
        <main class="content">
            <!-- Dashboard Header -->
            <div class="dashboard-header">
                <div class="header-title">
                    <h2>بەخێربێیت بۆ داشبۆرد 👋</h2>
                    <p>بینەرێکی گشتی لەسەر چالاکییەکانی ئەمڕۆ</p>
                </div>
                <div class="quick-actions">
                    <a href="reservations/add_reservation.php" class="action-btn">
                        <span>➕</span>
                        <span>حجزی نوێ</span>
                    </a>
                    <a href="reports/income_report.php" class="action-btn">
                        <span>📊</span>
                        <span>ڕاپۆرت</span>
                    </a>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon">📅</div>
                        <div class="stat-trend up">↑ 12%</div>
                    </div>
                    <div class="stat-title">کۆی حجزەکان</div>
                    <div class="stat-value">١٢٤</div>
                    <div class="stat-subtitle">+١٣ لە هەفتەی ڕابردوو</div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon">🏢</div>
                        <div class="stat-trend up">↑ 8%</div>
                    </div>
                    <div class="stat-title">یەکە چالاکەکان</div>
                    <div class="stat-value">٣٥</div>
                    <div class="stat-subtitle">لە کۆی ٤٢ یەکە</div>
                </div>

                <div class="stat-card">\