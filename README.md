# Booking Service

A modern, monolithic PHP and MySQL web application designed to manage property rentals, customer bookings, payments, and discount coupons, featuring Kurdish Sorani (کوردیی سۆرانی) multi-language support, staff user management, real-time occupancy and financial reporting.

---

## 🚀 Key Features

- **Multi-Language Support**: Full bilingual support for **English** and **Kurdish Sorani (کوردیی سۆرانی)** with automatic RTL (Right-to-Left) layout and instant language switcher toggle.
- **Authentication & Staff Management**: Secure login system with hashed passwords, role-based access control (RBAC), user list management, and password reset tools for Managers.
- **Customer Directory**: Add, search, and view customer records with built-in validation to prevent duplicate phone numbers or ID records.
- **Inventory/Unit Management**: Manage rental units/rooms (type, capacity, daily rates, and features) with status tracking (`Available`, `Rented`, `Occupied`).
- **Reservation Workflow**: Complete booking cycle featuring overlap verification to prevent double bookings.
- **Billing & Coupon System**: Automatic booking price calculation with a coupon module supporting percentage discounts.
- **Reporting Analytics**: Real-time monthly occupancy reports and date-range filtered financial income reports.

---

## 🛠️ Technology Stack

- **Backend Logic**: PHP (Monolithic Procedural)
- **Database**: MySQL (`mysqli` extension)
- **Frontend / Styling**: Semantic HTML5, Vanilla CSS3 (Custom Gold-and-White Glassmorphic Identity), Minimal JavaScript
- **Animations & Visuals**: [Anime.js](https://animejs.com/) (micro-animations), [Chart.js](https://www.chartjs.org/) (analytics dashboard)

---

## 📂 Project Structure

```text
travel_mgmt_system_full/
├── assets/                  # CSS stylesheets, custom scripts, and third-party libraries
│   ├── css/
│   │   └── style.css        # Comprehensive styling sheet
│   └── js/                  # Local copies of Anime.js & Chart.js
├── auth/                    # User authentication pages & gates
│   ├── login.php
│   ├── logout.php
│   ├── check_admin.php      # Manager-only verification middleware
│   └── add_user.php         # User registration (Manager-only)
├── config/
│   └── db.php               # Database connection configuration
├── coupons/
│   └── manage_coupons.php   # Coupon codes administration
├── customers/
│   ├── add_customer.php
│   └── view_customers.php
├── includes/                # Shared layout components
│   ├── header.php           # Sidebar, Navbar, and session security guards
│   └── footer.php           # Sidebar position tracker
├── payments/
│   ├── add_payment.php      # Payment recorder (with coupon applicator)
│   └── view_payments.php
├── reports/
│   ├── income_report.php
│   └── occupancy_report.php
├── reservations/
│   ├── add_reservation.php  # Booking screen with overlap validation
│   ├── view_reservations.php
│   └── update_status.php    # Booking state and Unit synchronization
├── units/
│   ├── add_unit.php
│   └── view_units.php
├── index.php                # Entrypoint (Redirects to dashboard or login)
├── dashboard.php            # Primary analytics dashboard page
├── setup.php                # Database and schema initialization script
└── download_assets.php      # Third-party assets downloading utility
```

---

## ⚙️ Installation & Setup

### 1. Prerequisites
- **Local Web Server**: PHP (v7.4 or newer recommended) and MySQL. Using **XAMPP**, **WAMP**, or **MAMP** is highly recommended.
- **Network Access**: Internet connection is required during the initial asset download stage.

### 2. Configure Database Credentials (Optional)
If your local database configuration has a password or a different user than the default, edit the database settings in:
- [config/db.php](file:///c:/xampp/htdocs/travel_mgmt_system_full/config/db.php)
- [setup.php](file:///c:/xampp/htdocs/travel_mgmt_system_full/setup.php)

*(Default: Host: `localhost`, User: `root`, Password: `[empty]`)*

### 3. Initialize the Database
Run the setup file on your server or terminal to automatically create the `tpms` database, build all schemas, configure foreign key relationships, and insert a default Manager user:
```bash
# Run via CLI
php setup.php

# Or navigate to:
http://localhost/travel_mgmt_system_full/setup.php
```

### 4. Fetch Client-Side Assets
Run the asset download helper to localise Chart.js and Anime.js files:
```bash
# Run via CLI
php download_assets.php

# Or navigate to:
http://localhost/travel_mgmt_system_full/download_assets.php
```

---

## 🔑 Default Credentials

Use the following credentials to log in for the first time:

- **Username**: `admin`
- **Password**: `password123`
- **Role**: `Manager`

*(Managers have full system privileges, including creating other users and managing coupon codes).*

---

## 🔄 Core Data Workflows

```mermaid
sequenceDiagram
    autonumber
    actor Staff as Desk Staff / Manager
    participant App as PHP Monolith
    participant DB as MySQL Database

    Staff->>App: Book Unit (Customer, Unit, Check-In/Out)
    Note over App: Perform double-booking overlap checks
    App->>DB: Check overlap reservations
    DB-->>App: Return count of overlaps
    alt Overlap Count > 0
        App-->>Staff: Return Error (Unit busy)
    else No Overlap
        App->>DB: Insert Reservation
        App->>DB: Update Unit Status to 'Rented'
        DB-->>App: Confirm success
        App-->>Staff: Booking Created Successfully
    end
```

---

## 📈 Future Security & Performance Enhancements
To scale this application for production use:
- **Prepared Statements**: Transition raw SQL queries to prepared statements to prevent SQL Injection (SQLi) vulnerabilities.
- **Output Escaping**: Consistently wrap dynamic outputs inside `htmlspecialchars()` to mitigate Cross-Site Scripting (XSS) risks.
- **CSRF Protection**: Implement CSRF tokens on forms to secure state-altering actions.
- **Database Transactions**: Group payment registration and coupon state updates inside a single transaction to guarantee atomic integrity.
- **Configuration Security**: Shift database secrets from code repositories into standard environment variables.
