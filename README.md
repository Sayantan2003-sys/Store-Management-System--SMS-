# Store Management System (SMS)

A PHP and MySQL based Store Management System that helps an administrator manage product categories, products, incoming stock, outgoing stock, and current stock availability from one dashboard.

The application is designed around a simple inventory workflow:

1. An administrator registers with the registration passcode.
2. The administrator logs in using their email and password.
3. After successful login, a PHP session is created.
4. The administrator can access the dashboard and protected management pages.
5. Categories and products are created and maintained.
6. Incoming stock is recorded in **Store Product**.
7. Used or issued stock is recorded in **Spend Product**.
8. The **Product Stock Report** calculates received, spent, and available quantities.

---

## Screenshots

### Admin Dashboard

The dashboard provides quick access to the main inventory sections and admin list.

![Store Management System Dashboard](screenshots/dashboard.webp)

### Product Stock Report

The report page shows the total received quantity, total spent quantity, available quantity, and the individual stock-entry histories for a selected product.

![Product Stock Report](screenshots/product-stock-report.webp)

---

## Main Features

### 1. Admin Registration

- Admin registration form with username, email, password, and registration passcode.
- The registration passcode is checked before creating an admin account.
- Email addresses are checked to prevent duplicate registrations.
- Passwords are stored as hashes using PHP's `password_hash()` function, not as plain text.
- After successful registration, the admin is redirected to the login page.

> **Important:** The registration passcode is private application configuration. It must not be published in this repository. Create your own local `auth/config.php` file as explained in the installation section.

### 2. Admin Login and Session Authentication

- Admins log in using their registered email and password.
- `password_verify()` checks the entered password against the stored password hash.
- After successful login, the application stores the admin ID, username, and email in PHP session variables.
- The session ID is regenerated after successful login.
- The logged-in admin's username is displayed dynamically in the shared header.
- Logout destroys the session and redirects the admin to the login page.

### 3. Protected Pages

The authentication check is included at the beginning of admin-only pages.

- If an admin is not logged in, the user is redirected to the login page.
- If an admin is logged in, the requested protected page can load.
- The authentication check should be included on every protected page, including list, add, edit, and delete pages.

This prevents visitors who have not logged in from directly opening the dashboard or inventory-management URLs.

### 4. Dashboard

The dashboard is the main workspace after login. It provides navigation to:

- Category management
- Product management
- Store Product (incoming stock)
- Spend Product (outgoing stock)
- Product Stock Report
- Admin List

Quick-access cards make it easier to open common actions.

### 5. Category Management

Categories help organise the product catalogue.

- Add a new category.
- View the category list.
- Edit an existing category.
- Delete a category, if the delete action is available in the project.
- Search the displayed category rows using the table search field.

### 6. Product Management

Products are created under categories.

- Add a product with its name, category, product code, and entry date.
- The category dropdown is populated from the category table.
- The selected category's `category_id` is stored in the product record.
- View the product list.
- Edit product information.
- Search product rows in the list.

The product list uses a database join to show the category name instead of only displaying the stored category ID.

### 7. Store Product — Incoming Stock

The Store Product section records stock received by the business.

- Select a product from the product dropdown.
- Enter the received quantity.
- Select the entry date.
- Save the stock entry.
- View the incoming-stock history.
- Edit an existing stock entry.
- Search the displayed records.

Each stock entry is associated with a product using its product ID.

### 8. Spend Product — Outgoing Stock

The Spend Product section records stock that is used, issued, or otherwise taken out of available inventory.

- Select a product.
- Enter the spent quantity.
- Select the entry date.
- Save the outgoing-stock entry.
- View the outgoing-stock history.
- Edit an existing entry.
- Search the displayed records.

Each spend entry is associated with a product using its product ID.

### 9. Product Stock Report

The Product Stock Report provides a stock summary for a selected product.

After selecting a product and generating the report, the page calculates:

- **Total Stock Received:** the sum of all matching quantities in the Store table.
- **Total Stock Spent:** the sum of all matching quantities in the Spend table.
- **Available Stock:** total received quantity minus total spent quantity.

The report also displays the individual received-stock and spent-stock histories, including their dates and quantities.

**Calculation:**

```text
Available Stock = Total Stock Received - Total Stock Spent
```

For example, if 100 units were received and 35 units were spent:

```text
Available Stock = 100 - 35 = 65 units
```

The report is based on the selected product, so stock totals are calculated separately for each product.

### 10. Admin List

The Admin List page displays registered administrator records, such as admin ID, username, and email. It also provides an admin delete action.

Only authorised administrators should be able to access this page and perform admin-management actions. In a production deployment, add role/permission checks and prevent an administrator from deleting their own account.

### 11. Search

The shared JavaScript search functionality filters rows that are already displayed in a table. It is used by list pages such as category, product, store, and spend.

The search works in the browser and does not run a new database query for every keystroke.

---

## Technologies Used

- **PHP** — server-side application logic and page processing.
- **MySQL** — stores admin, category, product, incoming-stock, and outgoing-stock records.
- **HTML** — page structure and forms.
- **Tailwind CSS** — page styling and responsive layouts.
- **JavaScript** — client-side table search and interactive behaviour.
- **Font Awesome** — interface icons.
- **Toastify.js** — toast notifications for success and error messages.
- **XAMPP** — local Apache and MySQL development environment.

---

## Project Folder Structure

The structure below describes the main folders and files used by the application. Your local project may contain additional page files.

```text
STORE_MS/
│
├── auth/
│   ├── register.php       # Admin registration page and registration logic
│   ├── login.php          # Admin login and session creation
│   ├── logout.php         # Ends the admin session
│   ├── check-auth.php     # Protects pages from unauthorised access
│   └── config.php         # PRIVATE local passcode configuration (not on GitHub)
│
├── db-connect/
│   └── connect.php        # MySQL database connection
│
├── header/
│   └── header.php         # Shared top header, logged-in admin name, logout control
│
├── sidebar/
│   └── sidebar.php        # Shared navigation sidebar
│
├── top-header/
│   └── main-header.php    # Shared HTML head, page title, CSS/icon resources
│
├── category/
│   ├── add-category.php   # Add a category
│   ├── category-list.php  # Display categories
│   ├── edit-category.php  # Update a category
│   └── ...                # Other category actions, if present
│
├── product/
│   ├── add-product.php    # Add a product and assign a category
│   ├── product-list.php   # Display products and category names
│   ├── edit-product.php   # Update product details
│   └── ...                # Other product actions, if present
│
├── store/
│   ├── add-store-product.php  # Record incoming stock
│   ├── store-product-list.php # Display incoming-stock entries
│   ├── edit-store-product.php # Update an incoming-stock entry
│   └── ...                    # Other store actions, if present
│
├── spend/
│   ├── add-spend-product.php  # Record outgoing/used stock
│   ├── spend-product-list.php # Display outgoing-stock entries
│   ├── edit-spend-product.php # Update an outgoing-stock entry
│   └── ...                    # Other spend actions, if present
│
├── report-page/
│   └── report.php         # Product-wise stock summary and movement history
│
├── user/                  # Admin list/management pages, if this is your folder name
│
├── js/
│   └── search.js          # Reusable client-side table search
│
├── src/
│   └── output.css         # Compiled Tailwind CSS output
│
├── index.php              # Main dashboard (if this is the dashboard entry file)
└── ...
```

### Purpose of the shared files

| File | Purpose |
|---|---|
| `auth/check-auth.php` | Starts/checks the session and redirects users who are not logged in. |
| `auth/register.php` | Validates registration details and creates an admin account. |
| `auth/login.php` | Checks credentials and creates the admin session. |
| `auth/logout.php` | Clears the session and logs the admin out. |
| `db-connect/connect.php` | Creates the MySQL connection used by PHP pages. |
| `header/header.php` | Reusable header with the current admin's username and logout form. |
| `sidebar/sidebar.php` | Reusable navigation links for the dashboard and management pages. |
| `top-header/main-header.php` | Shared document head and page title/resources. |
| `js/search.js` | Reusable search logic for HTML tables. |

---

## Database Overview

The application uses a MySQL database named `store_ms` in the local development setup.

The main tables used by the application are:

| Table | Purpose |
|---|---|
| `admins` | Stores administrator usernames, email addresses, and password hashes. |
| `category` | Stores product categories. |
| `product` | Stores product details and the associated category ID. |
| `store` | Stores incoming-stock entries and quantities. |
| `spend` | Stores outgoing-stock entries and quantities. |

### Important relationships

- `product.product_category` stores the related `category.category_id`.
- `store.store_product_name` stores the related `product.product_id`.
- `spend.spend_product_name` stores the related `product.product_id`.

Some column names such as `store_product_name` and `spend_product_name` contain product IDs rather than product-name text. The application uses joins with the `product` table to display the actual product names.

The `admins` table needs fields equivalent to:

- `admin_id` — primary key
- `username`
- `email` — unique
- `password` — stores the password hash
- `created_at` — registration timestamp

Use the database schema from your project when creating the remaining tables; their exact SQL column types and constraints should match your PHP queries.

---

## Installation and Local Setup

### 1. Install the requirements

Install [XAMPP](https://www.apachefriends.org/) and start Apache and MySQL.

You also need:

- PHP supported by your XAMPP installation.
- MySQL or MariaDB.
- A browser.
- Git, if you want to clone and manage the repository.

### 2. Clone the repository

Open a terminal in your XAMPP `htdocs` directory:

```bash
git clone https://github.com/Sayantan2003-sys/Store-Management-System--SMS-.git
```

The project should be available at:

```text
C:\xampp\htdocs\STORE_MS
```

If Git creates a folder with the repository's full name, rename it to `STORE_MS`, or use the matching folder name in your local URL and PHP redirects.

### 3. Create the database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Create a database named:

```text
store_ms
```

Create/import the required tables (`admins`, `category`, `product`, `store`, and `spend`) using the schema for this project. The PHP code expects the column names described in the Database Overview section.

### 4. Configure the database connection

For security, the real `db-connect/connect.php` file should stay local and should not be committed if it contains your database credentials.

Create a local file named:

```text
db-connect/connect.php
```

Use this as a starting point for a local XAMPP setup (adjust the username, password, and port for your computer):

```php
<?php
$con = new mysqli("localhost", "root", "", "store_ms", 3307);

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
?>
```

If your MySQL server uses a different port, change `3307` to that port. You can also keep a sanitized `connect.example.php` template in the repository so other developers know which settings they need to configure.

### 5. Create the private registration configuration

The repository intentionally does **not** include `auth/config.php`.

Create this file locally:

```text
auth/config.php
```

Add your own private registration passcode:

```php
<?php
$admin_passcode = "CHANGE-THIS-TO-YOUR-PRIVATE-PASSCODE";
?>
```

Use the same variable name expected by `register.php`. Do not commit this file or share the passcode publicly.

### 6. Open the application

Visit the local registration page:

```text
http://localhost/STORE_MS/auth/register.php
```

Register an administrator using your private passcode, then log in:

```text
http://localhost/STORE_MS/auth/login.php
```

After successful login, the application redirects to the dashboard.

---

## Authentication Flow

```text
Open registration page
        |
        v
Enter username, email, password and private passcode
        |
        v
Validate details and check whether email already exists
        |
        v
Hash password and save admin record
        |
        v
Redirect to login page
        |
        v
Enter email and password
        |
        v
Find admin by email and verify password hash
        |
        +------ Invalid ------> Show error message
        |
        v
Create PHP session
        |
        v
Open dashboard
        |
        v
Access protected inventory pages
        |
        v
Logout -> Destroy session -> Return to login
```

The protected pages include `auth/check-auth.php` before displaying page content. If the session does not contain a logged-in admin ID, the visitor is redirected to the login page.

---

## Security Notes

- Never commit `auth/config.php` or real database credentials.
- Keep `db-connect/connect.php` free of public production credentials. If it contains secrets, use a private local configuration or environment variables.
- Use password hashing (`password_hash`) and verification (`password_verify`); never store plain-text passwords.
- Use prepared statements for SQL queries that contain user-submitted values. Simple string-concatenated SQL queries can be vulnerable to SQL injection.
- Protect every admin-only page and action, not just the dashboard.
- Use POST requests and CSRF protection for actions that change data, such as deleting admins or records.
- Add permission checks before allowing one admin to delete another admin, and prevent self-deletion.
- Use HTTPS and secure session-cookie settings when deploying publicly.

---

## Future Improvements

Possible improvements for a future version:

- Role-based access for different types of admins.
- Pagination for large product and stock tables.
- Server-side searching and filtering.
- Date-range stock reports.
- Low-stock alerts.
- Export reports to PDF or Excel.
- Stronger validation and CSRF protection for all forms.
- Audit history for stock changes and admin actions.

---

## Author

**Sayantan Basu**

GitHub: [Sayantan2003-sys](https://github.com/Sayantan2003-sys)

Repository: [Store Management System (SMS)](https://github.com/Sayantan2003-sys/Store-Management-System--SMS-)

---

## License

Add a license file if you want to specify how others may use, modify, and distribute this project.
