# README.md

````md
# Kaia Gowns Web-Based Rental and Sales Management System

A web-based rental and sales management system for Kaia Gowns that allows customers to browse, rent, purchase, and book gown fittings online while enabling administrators and staff to manage inventory, transactions, returns, and reports efficiently.

---

# Features

## Landing Page
- Home page with gown showcase
- About / Our Story section
- FAQ section
- Book a Fitting section
- Rental and Purchase information
- Customer navigation system

## Authentication System
- Customer registration
- Customer login
- Staff login
- Admin login
- Secure logout with confirmation
- Session handling

## Customer Module
- Browse available gowns
- View gown details
- Rent gowns
- Purchase gowns
- Book fitting appointments
- View transaction history
- Return rented gowns
- Profile management

## Staff Module
- Manage rental transactions
- Process returns
- Monitor overdue rentals
- Handle customer requests
- View notifications

## Admin Module
- Dashboard analytics
- Inventory management
- Staff management
- Customer monitoring
- Transaction management
- Reports generation
- Activity logs
- Settings management

---

# Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL

---

# System Requirements

## Software
- XAMPP / WAMP / Laragon
- PHP 8+
- MySQL / MariaDB
- Modern web browser

---

# Installation Guide

## Step 1 — Extract the Project
Extract the ZIP file into your local web server directory.

Example:
```text
htdocs/kaia-gowns
````

For XAMPP:

```text
C:/xampp/htdocs/kaia-gowns
```

---

## Step 2 — Start Apache and MySQL

Open XAMPP Control Panel and start:

* Apache
* MySQL

---

## Step 3 — Create the Database

1. Open phpMyAdmin
2. Create a database named:

```sql
kaia_gowns
```

3. Import the SQL database file included in the project.

---

## Step 4 — Configure Database Connection

Open:

```text
/includes/config.php
```

Update database credentials if needed:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'kaia_gowns');
define('DB_USER', 'root');
define('DB_PASS', '');
```

---

## Step 5 — Run the System

Open browser and visit:

```text
http://localhost/kaia-gowns/
```

---

# Default Accounts

## Admin

```text
Username: admin
Password: admin123
```

## Staff

```text
Username: staff
Password: staff123
```

---

# Project Structure

```text
kaia-gowns/
│
├── admin/
├── staff/
├── customer/
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── includes/
├── uploads/
├── index.php
├── login.php
├── register.php
├── logout.php
└── README.md
```

---

# Logout Functionality

The system includes:

* Logout confirmation popup
* Session destruction
* Automatic redirection to landing page
* Logout success message

---

# Security Features

* Password hashing
* Session-based authentication
* Input validation
* Role-based access
* Logout session destruction

---

# Developed For

Kaia Gowns
Web-Based Rental and Sales Management System

---

# Developers

Developed as an academic/capstone project for Diploma in Information Technology.

---

# License

This project is for educational purposes only.

```
```
