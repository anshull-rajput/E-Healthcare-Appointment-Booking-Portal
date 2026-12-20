# E-Healthcare Appointment Booking Portal

A mini project for searching doctors and managing patient appointments.

## Technology stack
- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Database: MySQL

## Features
- Patient registration and login
- Browse and search doctors by name or specialization
- Book an appointment by selecting a doctor, date and time
- View and cancel upcoming appointments
- Basic admin area to add doctors

## Requirements
- PHP 8.0+
- MySQL 5.7+ / MariaDB
- Apache server (XAMPP/WAMP recommended)

## Setup
1. Copy this project folder into your web server's document root (for XAMPP: `htdocs`).
2. Start Apache and MySQL.
3. Open phpMyAdmin and import `database.sql`.
4. Update database credentials in `config.php`.
5. Open `http://localhost/E-Healthcare-Appointment-Booking-Portal/` in your browser.

## Default admin access
No default admin account is created. Register a patient account first; to use admin functions, manually promote a trusted account by setting its `role` to `admin` in the `users` table.

## Important
This is an academic mini-project starter. Change the database password, validate it in a local environment, and review security before any real-world deployment.