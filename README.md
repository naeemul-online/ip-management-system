# IP Management System

A simple PHP + Microsoft SQL Server web application for managing office IP addresses, departments, and network records.

---

# Features

* User Authentication (Login / Logout)
* Session-Based Authorization
* IP Address Management
* Create IP Records
* Edit IP Records
* Delete IP Records
* Search IP Addresses
* Filter by Status
* Pagination
* Responsive Bootstrap UI
* Microsoft SQL Server Database
* Bootstrap Toast Notifications
* Bootstrap Confirmation Modal

---

# Technology Stack

## Backend

* PHP 8.3+
* Microsoft SQL Server
* SQLSRV Driver

## Frontend

* HTML5
* Bootstrap 5
* Vanilla JavaScript

## Database

* Microsoft SQL Server 2022+

---

# Project Structure

```text
ip-management/

├── assets/
│   ├── css/
│   │   ├── bootstrap.min.css
│   │   └── style.css
│   │
│   └── js/
│       └── bootstrap.bundle.min.js
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── database/
│   └── db.sql
│
├── auth.php
├── db.php
├── login.php
├── logout.php
├── index.php
├── create.php
├── edit.php
├── delete.php
│
└── README.md
```

---

# Database Setup

## Create Database

Open SQL Server Management Studio (Windows) or Azure Data Studio / VS Code SQL Extension.

Execute:

```sql
CREATE DATABASE ip_management;
GO
```

---

## Import Database Schema

Execute:

```text
database/db.sql
```

This script will create:

* users table
* ip_addresses table

---

# Create Admin User

Run the temporary setup file:

```text
create_admin.php
```

After successful execution:

```text
DELETE create_admin.php
```

for security reasons.

---

# Windows Installation Guide (XAMPP)

## Requirements

* Windows 10/11
* XAMPP
* Microsoft SQL Server
* SQLSRV Driver for PHP

---

## Step 1 - Install SQL Server

Install:

* SQL Server 2022 Express or Developer Edition

Create:

```text
Server Name:
localhost

Authentication:
SQL Server Authentication

User:
sa

Password:
YourPassword
```

---

## Step 2 - Install XAMPP

Install XAMPP:

```text
https://www.apachefriends.org
```

---

## Step 3 - Install SQLSRV Driver

Download:

* php_sqlsrv.dll
* php_pdo_sqlsrv.dll

Match:

```text
PHP Version
Architecture
Thread Safety
```

Copy files to:

```text
xampp/php/ext/
```

---

## Step 4 - Enable Extensions

Open:

```text
xampp/php/php.ini
```

Add:

```ini
extension=sqlsrv
extension=pdo_sqlsrv
```

Restart Apache.

---

## Step 5 - Verify Driver

Create:

```php
<?php phpinfo();
```

Search:

```text
sqlsrv
pdo_sqlsrv
```

---

## Step 6 - Copy Project

Copy project:

```text
C:\xampp\htdocs\ip-management
```

---

## Step 7 - Configure Database

Update:

```php
db.php
```

```php
$serverName = "localhost";

$connectionOptions = [
    "Database" => "ip_management",
    "Uid" => "sa",
    "PWD" => "YourPassword",
    "TrustServerCertificate" => true
];
```

---

## Step 8 - Start Application

Start:

* Apache

Visit:

```text
http://localhost/ip-management
```

---

# macOS Installation Guide (MAMP)

## Requirements

* macOS
* MAMP
* Microsoft SQL Server
* SQLSRV Driver

---

## Step 1 - Install MAMP

Install:

```text
https://www.mamp.info
```

Start:

* Apache

---

## Step 2 - Install SQL Server

Recommended:

SQL Server Docker Container

Example:

```yaml
services:
  sqlserver:
    image: mcr.microsoft.com/mssql/server:2022-latest

    platform: linux/amd64

    environment:
      ACCEPT_EULA: "Y"
      SA_PASSWORD: "YourPassword123!"

    ports:
      - "1433:1433"
```

Run:

```bash
docker compose up -d
```

---

## Step 3 - Install SQLSRV Driver

Install:

```bash
brew install unixodbc
```

Compile:

```bash
pecl install sqlsrv
pecl install pdo_sqlsrv
```

Copy extensions into MAMP PHP extension directory.

Enable in:

```ini
extension=sqlsrv.so
extension=pdo_sqlsrv.so
```

Restart MAMP.

---

## Step 4 - Verify Driver

Run:

```bash
/Applications/MAMP/bin/php/php8.3.30/bin/php -m | grep sqlsrv
```

Expected:

```text
pdo_sqlsrv
sqlsrv
```

---

## Step 5 - Copy Project

Copy:

```text
/Applications/MAMP/htdocs/ip-management
```

---

## Step 6 - Configure Database

Update:

```php
db.php
```

```php
$serverName = "localhost,1433";

$connectionOptions = [
    "Database" => "ip_management",
    "Uid" => "sa",
    "PWD" => "YourPassword123!",
    "TrustServerCertificate" => true
];
```

---

## Step 7 - Start Application

Visit:

```text
http://localhost:8888/ip-management
```

---

# Login Credentials

Example:

```text
Username:
admin

Password:
Admin@12345
```

---

# Security Notes

Current implementation includes:

* Password Hashing
* Password Verification
* Session Authentication
* Session Regeneration
* Prepared SQL Statements
* SQL Injection Protection
* Authentication Middleware

Recommended future improvements:

* CSRF Protection
* Password Reset
* Audit Logs
* Role Permissions
* Account Lockout
* Activity Tracking

---

# Troubleshooting

## SQLSRV Driver Not Found

Check:

```bash
php -m
```

Expected:

```text
sqlsrv
pdo_sqlsrv
```

---

## Cannot Connect To SQL Server

Verify:

```text
SQL Server Running
Port 1433 Open
Credentials Correct
Database Exists
```

---

## Login Failed For User 'sa'

Verify:

```text
Database Name
Username
Password
```

inside:

```php
db.php
```

---

# Future Enhancements

* Department Management
* User Management
* Activity Logs
* IP Categories
* IP Reservation
* IP Usage History
* Dashboard Analytics
* Export Excel
* Export PDF
* Role-Based Access Control

---

# License

Internal Office Use Only.

Developed for educational and organizational purposes.
