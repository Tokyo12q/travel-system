# Travel Management System — Comprehensive Code Explanation

## 1) What technologies are used

### Main programming languages
- **PHP**: main backend language and also the page templating language. It handles forms, sessions, database access, page rendering, and business rules.
- **SQL / MySQL**: used through PHP `mysqli_*` calls for database creation, inserts, updates, reads, joins, counts, and constraints.
- **HTML**: embedded inside PHP files to render forms, tables, buttons, layout, and dashboard pages.
- **CSS**: custom styling in `assets/css/style.css` for the UI theme, layout, cards, tables, badges, and animations.
- **JavaScript**: very light client-side logic for password visibility toggle and saving sidebar scroll position.
- **JSON**: only in VS Code launch config for debugging.

### Style of architecture
This project uses a **simple procedural PHP monolith**:
- one PHP page = one feature or one screen
- shared files are included with `include(...)`
- database is accessed directly inside each page
- HTML is mixed with PHP in the same file

This is common in student and small internal projects because it is fast to build and easy to understand without frameworks.

---

## 2) High-level design of the system

### Main modules
- **Authentication**: login, logout, role checks, add staff
- **Customers**: add and view customers
- **Units**: add and view rooms/units
- **Reservations**: create booking, view bookings, update status
- **Payments**: record payment and view payment history
- **Coupons**: create coupon codes and mark them used
- **Reports**: income and occupancy reports
- **Setup / migration scripts**: create database, fix schema, rename roles, create coupon table

### Database tables
Created in `setup.php`:
- `users`
- `customers`
- `units`
- `reservations`
- `payments`
- `coupons`

### Flow of data
1. User opens a PHP page.
2. Page includes `config/db.php` and sometimes `includes/header.php` or auth guards.
3. Form sends `POST` or filter sends `GET`.
4. PHP reads request values.
5. PHP runs SQL with MySQL.
6. Result is rendered as HTML table/cards/forms.

---

## 3) Why this stack was likely chosen

### Why PHP
- Runs easily in XAMPP/WAMP/LAMP.
- Very common for CRUD web apps.
- Lets you mix backend logic and HTML quickly.
- Good for a small academic or internal project.

### Why MySQL with `mysqli`
- Standard relational database for transactional apps.
- Good fit because the system has strongly related entities: customers, reservations, units, payments.
- `mysqli` is built into PHP and simple for beginners.

### Why not Node.js / Django / Laravel / React
A good supervisor answer:
> I chose plain PHP and MySQL because the project is mainly CRUD, authentication, reporting, and relational data. I wanted something lightweight, easy to deploy locally, and easy to understand without a large framework overhead. A framework like Laravel or Django would give better structure and security helpers, but for this project size, plain PHP was faster to build and simpler to demonstrate.

### Why not NoSQL
Supervisor answer:
> Reservations, payments, users, and units have strong relationships and need joins, foreign keys, and consistency. A relational database is a more natural fit than NoSQL for this type of system.

---

## 4) Strong points and weak points of the codebase

### Good choices already present
- Passwords are hashed with `password_hash()`.
- Login uses `password_verify()`.
- Basic role-based access exists for manager-only pages.
- Foreign keys are used in schema setup.
- Double-booking check exists before creating reservation.
- Unique constraint for `unit_name` and `coupon code` exists.
- UI is organized with reusable header/footer includes.

### Weak points you should know before your supervisor asks
- Many SQL queries directly interpolate user input, so there is **SQL injection risk**.
- Output is not consistently escaped with `htmlspecialchars()`, so there is **XSS risk**.
- No CSRF protection on forms.
- Business logic is duplicated in some pages.
- The project mixes PHP, HTML, SQL, and some JS in the same files.
- `root` with empty password in `config/db.php` is only acceptable for local development.
- No formal MVC structure.

### Honest defense if asked
> This version focuses on delivering the full workflow first: login, customers, units, reservations, payments, coupons, and reports. The next improvement step would be converting raw SQL to prepared statements, escaping all output, separating logic from views, and moving secrets to environment variables.

---

## 5) File-by-file explanation

## `.vscode/launch.json`
**Language:** JSON  
**Purpose:** VS Code debugging configuration.

### What it does
- Defines one debug configuration.
- Opens Chrome against `http://localhost:8080`.
- Uses the current workspace as `webRoot`.

### Why it exists
It helps test the site locally through the editor.

### Supervisor answer
> I used this only for local debugging convenience. It is not part of the production application.

---

## `config/db.php`
**Languages:** PHP + MySQL connection settings  
**Purpose:** central database connection file.

### Line-by-line logic by block
- Lines 2–5 define host, username, password, and database name.
- Line 7 opens MySQL connection using `mysqli_connect(...)`.
- Lines 9–10 stop the script if the connection fails.

### Why this file is important
Almost every page includes it, so there is one shared connection setup.

### Why this approach
> I centralized the DB connection so I do not repeat connection code in every page.

### Why not another approach
> In a larger app I would use environment variables and a database class or dependency injection. Here, a small shared include file was enough.

---

## `includes/header.php`
**Languages:** PHP + HTML + small JS library imports  
**Purpose:** session protection, top layout, sidebar, and common page wrapper.

### Block explanation
- Lines 2–4 start a session if one is not already started.
- Lines 5–8 protect the page: if not logged in, redirect to login.
- Lines 9–10 define base URL and current page name.
- Lines 12–16 define `isActive()` to highlight the current menu item.
- Lines 18–29 output the HTML head and load CSS plus local JS assets.
- Lines 36–55 render top navbar with logged-in user name and role.
- Lines 58–127 render the sidebar menu.
- Lines 116–126 show manager-only tools based on session role.
- Line 130 opens the main content area that is closed by the footer include.

### Why this design
> I used a shared header include to avoid repeating the navbar, sidebar, and login guard in every page.

### Why not repeat HTML on every page
> Repetition would make maintenance harder. If I change the menu once, the include updates every page.

### Important note
It references local copies of Chart.js and Anime.js, but the visible code shown here does not actually use them yet.

---

## `includes/footer.php`
**Languages:** HTML + JavaScript  
**Purpose:** closes layout and keeps sidebar scroll position after reloads.

### Block explanation
- Lines 1–3 close the main structural containers opened in header.
- Lines 5–21 add JavaScript for saving sidebar scroll position in `sessionStorage`.
- Lines 23–24 close the HTML document.

### Why this JS is used
It improves usability when navigating across many sidebar links.

### Supervisor answer
> I kept JavaScript minimal and only used it for small UX improvements.

---

## `assets/css/style.css`
**Language:** CSS  
**Purpose:** entire visual design system.

### What major sections do
- `:root` defines color variables for consistent theming.
- Global reset removes default margins/padding and uses `box-sizing: border-box`.
- `body` defines font, background, and full-height layout.
- `.bg-animation` and `@keyframes` create animated decorative background.
- `.navbar`, `.sidebar`, `.content` control layout.
- Card classes like `.glass-card`, `.stat-card` create the dashboard style.
- Form styles make inputs, labels, selects, and buttons consistent.
- Table styles define responsive tables.
- Badge/alert classes show statuses like success, danger, warning.
- Password wrapper classes support the eye-toggle buttons.

### Why custom CSS instead of Bootstrap
> I wanted full visual control and a custom gold-and-white identity instead of depending on a framework. For a small project, one CSS file is manageable.

### Why not Tailwind or Bootstrap
> Those would speed up development, but custom CSS made the visual theme more original and reduced external dependencies.

### Important observation
This file is large because it contains the full site theme. It is styling-focused, not business logic.

---

## `auth/login.php`
**Languages:** PHP + HTML + CSS + JavaScript  
**Purpose:** user login page.

### Block explanation
- Line 2 starts session handling.
- Line 3 includes database connection.
- Lines 5–23 process the login form.
- Lines 6–7 read username and password from POST.
- Lines 9–11 fetch the matching user from the database.
- Line 13 uses `password_verify()` to compare plain password with stored hash.
- Lines 14–16 store user info in `$_SESSION` after successful login.
- Lines 18–19 redirect to dashboard.
- Lines 20–21 create an error message on failure.
- Lines 26–77 render the login screen.
- Lines 79–93 define the password show/hide toggle.

### Why password hashing was used
> Passwords should never be stored in plain text. `password_hash` and `password_verify` are the standard built-in PHP methods.

### Why sessions were used
> Sessions are the simplest built-in way in PHP to keep a user authenticated across pages.

### Why not JWT/token auth
> This is a server-rendered internal web app, not a SPA or public API, so PHP sessions are simpler and more appropriate.

### Weakness to admit
The query uses raw string interpolation. Prepared statements would be safer.

---

## `auth/logout.php`
**Language:** PHP  
**Purpose:** logout route.

### Block explanation
- Starts the session.
- Destroys the session.
- Redirects back to login page.

### Why this simple file is enough
> Logout only needs to remove session state and redirect.

---

## `auth/check_admin.php`
**Language:** PHP  
**Purpose:** authorization guard for manager-only pages.

### Block explanation
- Starts session.
- Redirects to login if user is not logged in.
- Checks role.
- Stops access if role is not `Manager`.

### Why this exists
It enforces role-based access control for sensitive pages like adding users or managing coupons.

### Why not put all checks in every page
> Centralizing the role check avoids copy-paste mistakes.

---

## `auth/add_user.php`
**Languages:** PHP + HTML + JavaScript  
**Purpose:** manager creates new staff account.

### Block explanation
- Includes admin guard and DB connection.
- Reads full name, username, password, role from POST.
- Hashes password.
- Inserts new user into `users` table.
- Shows success or database error.
- Renders staff creation form.
- Includes JS password visibility toggle.

### Why role is selected in the form
The system supports different permissions, mainly `Manager` and `Reception`.

### Supervisor answer
> I restricted this page to managers because user creation is an administrative action.

### Weakness
No prepared statements and no duplicate-friendly custom validation for username before insert.

---

## `customers/add_customer.php`
**Languages:** PHP + HTML  
**Purpose:** create customer records.

### Block explanation
- Includes DB connection.
- When form is submitted, reads full name, phone, ID number.
- Checks if phone or ID number already exists.
- If duplicate exists, shows error.
- Otherwise inserts the customer.
- Renders form with HTML validation for phone pattern.

### Why the duplicate check is useful
> A customer should not be registered multiple times with the same phone or ID, so I added validation before insert.

### Why the phone input uses a pattern
> It provides immediate front-end validation for expected local format.

---

## `customers/view_customers.php`
**Languages:** PHP + HTML  
**Purpose:** search and view customers.

### Block explanation
- Includes DB connection.
- Reads optional `search` query from GET.
- If search exists, runs a `LIKE` query on full name or phone.
- Otherwise fetches all customers.
- Renders the search box.
- Renders customer table.

### Why GET is used for search
> Search/filter pages are usually better with GET because the URL reflects the current filter and can be refreshed or shared.

---

## `units/add_unit.php`
**Languages:** PHP + HTML  
**Purpose:** add rooms/units to inventory.

### Block explanation
- Reads unit name, type, capacity, daily price, features.
- Inserts into `units` table.
- If MySQL error 1062 appears, shows a friendly duplicate-name message.
- Renders unit entry form.

### Why unique unit name was enforced
> Unit names or numbers should uniquely identify a room or suite, so the system prevents duplicates.

---

## `units/view_units.php`
**Languages:** PHP + HTML  
**Purpose:** show all units, filter by type, and manually mark rented units as available.

### Block explanation
- Includes DB connection.
- If `mark_available` is in GET, updates the unit status and redirects.
- Reads optional type filter.
- Builds SQL for all units or filtered units.
- Fetches distinct unit types for filter dropdown.
- Renders filter form.
- Renders units table.
- Shows a “Mark Available” action only for rented units.

### Why filter is implemented this way
> Type-based filtering is simple and useful for room inventory management.

### Weakness
A status-changing action through GET is not ideal. POST would be safer.

---

## `reservations/add_reservation.php`
**Languages:** PHP + HTML  
**Purpose:** create bookings.

### Block explanation
- Loads all customers and all available units for dropdowns.
- On form submit, reads customer, unit, dates, and guests.
- Runs a **double-booking check**: finds overlapping reservations for the same unit except cancelled ones.
- If overlap exists, shows an error.
- Otherwise inserts reservation.
- Updates selected unit status to `Rented`.
- Renders reservation form.

### Why the overlap check is important
> Without it, the same unit could be booked by two customers for overlapping dates. This is one of the key business rules of the system.

### Why unit status becomes `Rented`
> It prevents the unit from showing in the available-unit list for new reservations.

### Why not compute only from date overlaps without status column
> Keeping a status column makes the UI simpler and faster for everyday filtering, even though it duplicates some state.

---

## `reservations/view_reservations.php`
**Languages:** PHP + HTML  
**Purpose:** list bookings and open status update page.

### Block explanation
- Joins reservations with customers and units.
- Orders newest reservations first.
- Renders table with booking details.
- Shows an update link for each reservation.

### Why join tables here
> Reservation data alone is not user-friendly. Joining allows the page to show customer names and unit names instead of only IDs.

---

## `reservations/update_status.php`
**Languages:** PHP + HTML  
**Purpose:** change booking status and synchronize unit status.

### Block explanation
- Ensures reservation id is present; otherwise redirects.
- Loads reservation with customer and unit details.
- On submit, updates reservation status.
- If status becomes `Confirmed`, unit becomes `Occupied`.
- If status becomes `Checked Out` or `Cancelled`, unit becomes `Available`.
- Shows reservation summary and status dropdown.

### Why this logic exists
> Reservation status and unit status are related, so the page updates both to keep the operational state consistent.

### Why not leave unit status unchanged
> Then the unit availability shown to staff could become incorrect after checkout or cancellation.

---

## `payments/add_payment.php`
**Languages:** PHP + HTML + SQL  
**Purpose:** record payment and optionally apply coupons.

### Block explanation
- Initial query loads non-cancelled reservations and calculates each booking total using `DATEDIFF * price_per_day`.
- On form submit, reads reservation id, amount paid, payment method, and coupon code.
- Recomputes the real total for the selected reservation.
- If a coupon was entered, checks whether it exists and whether status is `Active`.
- Computes discount amount as a percentage.
- Computes final price.
- Rejects underpayment if entered amount is less than final price.
- Inserts payment record.
- If coupon was valid and used, marks it as `Used`.
- Renders payment form.

### Why total is recalculated from reservation data
> I did not trust the dropdown display as the source of truth. I recalculated on submit from the database to keep the payment logic consistent.

### Why coupons are percentages even though field is named `discount_amount`
> In this implementation the field actually stores the percentage value. A better name would be `discount_percent` for clarity.

### Why not store precomputed booking total in reservations
> It can be derived from check-in, check-out, and unit price, so recalculating avoids stale values when logic changes.

### Weaknesses
- It accepts any payment greater than or equal to final price, but it does not calculate change or partial payment history.
- Coupon and payment operations are not wrapped in a DB transaction.

---

## `payments/view_payments.php`
**Languages:** PHP + HTML  
**Purpose:** list payment history.

### Block explanation
- Joins payments with reservations, customers, and units.
- Orders newest payments first.
- Renders receipt id, reservation, customer, amount, method, and date.
- Uses badge color to visually distinguish payment method.

### Why joins are used
> Financial records are easier to audit when the screen shows both booking and customer context.

---

## `coupons/manage_coupons.php`
**Languages:** PHP + HTML  
**Purpose:** manager creates and monitors coupon codes.

### Block explanation
- Includes admin guard.
- Reads coupon code and discount percentage from POST.
- Converts coupon code to uppercase and trims spaces.
- Validates that code is not empty and percentage is between 1 and 100.
- Inserts coupon.
- Handles duplicate code error.
- Fetches all coupons in reverse creation order.
- Renders coupon creation form and table of existing coupons.

### Why uppercase is used
> It normalizes coupon codes, so `vip50` and `VIP50` are treated consistently.

### Why manager-only
> Discount rules affect revenue, so coupon creation is an admin responsibility.

---

## `reports/income_report.php`
**Languages:** PHP + HTML  
**Purpose:** report income between two dates.

### Block explanation
- Defaults to first and last day of current month when no filter is provided.
- Joins payments with reservations, customers, and units.
- Filters by payment date range.
- Iterates through result rows and accumulates total income.
- Renders date filter form.
- Renders payment rows for the period.
- Displays total income summary at bottom.

### Why date defaults are useful
> It makes the report immediately usable without requiring input every time.

### Why total is accumulated in PHP
> The page already loops through each row to render details, so summing in PHP is simple here. In a larger app I might also calculate it in SQL.

---

## `reports/occupancy_report.php`
**Languages:** PHP + HTML + SQL  
**Purpose:** show current unit status and historical booking count.

### Block explanation
- Reads optional status filter.
- Selects unit data.
- Uses a correlated subquery to count non-cancelled reservations for each unit.
- Optionally filters by current unit status.
- Renders filter form.
- Renders table with unit type, price, total past bookings, and current status.

### Why a subquery was used
> It was a simple way to show one aggregate value per unit without writing a more complex grouped join.

### Why not a grouped join
> A grouped join would be more scalable, but the subquery is easier to read for a small dataset.

---

## `dashboard.php`
**Languages:** PHP + HTML  
**Purpose:** system overview page.

### Block explanation
- Includes shared header and DB connection.
- Runs four aggregate queries for counts and total income.
- Loads the latest five reservations with joins.
- Renders stat cards.
- Renders a recent reservations table.

### Why separate small aggregate queries were used
> They are easy to understand and enough for a small internal system. For heavier traffic, they could be optimized or combined.

---

## `setup.php`
**Languages:** PHP + SQL  
**Purpose:** database bootstrap script.

### Block explanation
- Connects to MySQL without selecting a DB yet.
- Creates database `tpms` if missing.
- Selects that database.
- Creates `users` table.
- Creates `customers` table.
- Creates `units` table.
- Creates `reservations` table with foreign keys.
- Creates `payments` table with foreign key.
- Creates `coupons` table.
- Creates a default manager account using a hashed password.
- Prints success message.

### Why this file is useful
> It lets the project be initialized quickly on a new machine.

### Why foreign keys were used
> They enforce relational consistency between reservations, customers, units, and payments.

### Important note
Default credentials are acceptable only for development/demo, not production.

---

## `create_coupons_table.php`
**Languages:** PHP + SQL  
**Purpose:** add the `coupons` table to an existing database.

### Why it exists
This looks like a migration helper added after the main project already existed.

### Supervisor answer
> I created it as a simple incremental schema update so I did not have to rerun the entire setup script.

---

## `migrate_roles.php`
**Languages:** PHP + SQL  
**Purpose:** rename old role values from `Admin` to `Manager`.

### Why it exists
This is a one-time data migration script to keep old rows compatible with the newer role naming.

---

## `alter_units.php`
**Languages:** PHP + SQL  
**Purpose:** add unique constraint to `units.unit_name`.

### Why it exists
Probably written after discovering duplicate unit names were possible.

### Supervisor answer
> It is a small migration script used to enforce a business rule after the table already existed.

---

## `download_assets.php`
**Language:** PHP  
**Purpose:** download third-party JS libraries into local `assets/js`.

### What it does
- Creates the `assets/js` directory if missing.
- Downloads Chart.js.
- Downloads Anime.js.
- Saves them locally.

### Why local assets instead of CDN only
> Local assets reduce external runtime dependency and keep the app working even without internet after setup.

### Weakness
Using `file_get_contents` for remote download is a convenience script, not a production asset pipeline.

---

## `list_users.php`
**Language:** PHP  
**Purpose:** debugging/helper script that dumps all users.

### Why it exists
Probably used during development to verify inserted users and password hashes.

### Supervisor answer
> This is a temporary developer utility and should be removed or protected before deployment.

---

## 6) Relationship between files

### Reusable files
- `config/db.php` is reused almost everywhere.
- `includes/header.php` and `includes/footer.php` wrap almost all authenticated pages.
- `auth/check_admin.php` is reused for manager-only security.

### Data flow examples
- Add reservation -> updates `reservations` and `units`
- Add payment -> reads `reservations`, `units`, maybe `coupons`, then inserts into `payments`
- Update reservation status -> updates both `reservations` and `units`
- Dashboard / reports -> read from many joined tables

---

## 7) What to say if your supervisor asks “Why did you use this, not that?”

### Why procedural PHP instead of MVC framework?
> I prioritized simplicity, speed of development, and ease of explanation. Since the app is mostly CRUD plus reporting, procedural PHP was enough for the first version. In the next iteration, I would refactor toward MVC or Laravel for cleaner separation and stronger built-in security.

### Why `mysqli` instead of PDO?
> `mysqli` is straightforward and works well with MySQL. PDO would be a stronger choice if I wanted database portability and cleaner prepared statement usage.

### Why server-rendered pages instead of React/Vue frontend?
> The application does not need a complex interactive client. Server-rendered PHP pages are simpler, faster to build, and easier to deploy for this scope.

### Why sessions instead of tokens?
> It is not an API-first application. Sessions are the standard solution for classic multi-page PHP apps.

### Why MySQL instead of MongoDB?
> The system has structured relationships and transactional logic. A relational database fits bookings and payments much better.

### Why custom CSS instead of Bootstrap?
> I wanted a custom visual identity and kept dependencies small. Bootstrap could make development faster, but custom CSS gave full design control.

### Why separate migration scripts like `alter_units.php` and `migrate_roles.php`?
> They are practical one-time updates for an evolving schema without rebuilding the whole database.

### Why calculate booking totals during payment instead of storing total in reservation?
> Derived values can become stale. Recomputing from reservation dates and unit price keeps logic consistent with current data.

### Why status fields plus business logic updates?
> Status fields make the interface much easier for staff to use. They provide quick filters and clear operational meaning.

---

## 8) What you should say about limitations and future improvements

A strong answer:

> This version successfully covers the full business workflow end to end: authentication, customer registration, unit management, reservation handling, payment processing, coupons, and reporting. The next improvements would be prepared statements, output escaping, CSRF protection, transactions for payment/coupon updates, environment-based configuration, and a cleaner MVC structure.

More concrete future improvements:
- Convert all SQL to prepared statements.
- Escape all displayed values with `htmlspecialchars`.
- Add CSRF tokens to all forms.
- Store DB credentials securely in environment variables.
- Add edit/delete flows where appropriate.
- Add partial payment support and invoice generation.
- Use transactions for payment + coupon update.
- Normalize reservation/unit status logic further.
- Separate business logic from presentation.

---

## 9) Fast summary you can say in front of your supervisor

> This project is a PHP-MySQL travel/property management system. PHP handles server-side logic, authentication, session management, form processing, and page rendering. MySQL stores users, customers, units, reservations, payments, and coupons. HTML is embedded inside PHP for forms and tables, CSS provides the full custom UI, and JavaScript is used only for small interface improvements like password toggling and sidebar scroll memory. I chose this stack because it is lightweight, easy to deploy locally, and very suitable for CRUD and reporting systems. The code is organized by feature modules, with shared header, footer, database connection, and role-check files. The strongest business logic is in reservation overlap checking, payment calculation, coupon validation, and syncing reservation status with unit status. The main limitations are security and structure: raw SQL should be replaced with prepared statements, output should be escaped consistently, and the code could later be refactored into MVC.

---

## 10) Important final note

If someone literally asks you to explain **every single line**, the best practical way is not one-by-one for 1,900+ lines. The correct presentation is:
1. explain the file purpose,
2. explain each logical block of lines,
3. explain the business rule behind the block,
4. explain why that technology was chosen,
5. mention weaknesses and future improvements.

That is the professional way to explain this codebase.
