# VICOBA Digital Management System — Deployment Guide

The **VICOBA Digital Management System** is a web application for managing Village Community Bank (VICOBA) operations: membership, contributions, loans, repayments, fines, meetings, attendance, reporting, and communication.

Built with Laravel 10 (PHP 8.1+) and MySQL.

---

## Quick Start (Windows with XAMPP)

**Step 1 — Extract**
Unzip the project folder into `C:\xampp\htdocs\vikoba`.

**Step 2 — Run Setup**
Double-click `setup.bat` in the project root. It will:
- Create the database and user
- Run migrations and seeders
- Generate the application key
- Build frontend assets

**Step 3 — Open Browser**
Navigate to `http://localhost:8000` and log in.

> For full instructions, troubleshooting, and Linux/Docker setup, see
> [DEPLOYMENT_GUIDE.md](docs/deployment_setup.md).

---

## Default Login Credentials

| Role         | Email                          | Password   |
|--------------|--------------------------------|------------|
| Chairperson  | chairperson@vicoba.com         | password   |
| Treasurer    | treasurer@vicoba.com           | password   |
| Secretary    | secretary@vicoba.com           | password   |
| Member       | member@vicoba.com              | password   |

> Change all passwords immediately in a production environment.

---

## System Requirements

| Component   | Minimum Version         |
|-------------|-------------------------|
| PHP         | 8.1 or higher           |
| MySQL       | 8.0 (or MariaDB 10.5+)  |
| Composer    | 2.x                     |
| Node.js     | 18+                     |
| NPM         | 9+                      |

XAMPP on Windows includes PHP, MySQL (MariaDB), and Apache. Node.js and Composer must be installed separately.

---

## Support

For questions or issues, contact the development team at:

**[your-email@example.com]**

Replace the placeholder above with your actual support contact before distributing.
