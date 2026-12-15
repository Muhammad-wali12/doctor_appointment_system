# Online Doctor Appointment System

A simple PHP and MySQL application for managing patients, doctors, departments, appointments, and prescriptions.

## Features

- Patient registration and login
- Patient dashboard
- Doctor directory
- Appointment booking and appointment history
- Doctor dashboard with patient appointment details
- Prescription creation
- Admin dashboard with patient, doctor, and appointment totals
- Add doctors and departments

## Technologies

- PHP
- MySQL / MariaDB
- HTML
- CSS

## Project Structure

```text
doctor_appointment_system/
|-- actions/             # Registration, login, appointment, and prescription handlers
|-- admin/               # Admin dashboard, doctor, and department management
|-- css/                 # Stylesheet
|-- db/                  # Database connection
|-- doctor/              # Doctor dashboard and prescription form
|-- patient/             # Patient dashboard and appointment pages
|-- sql/                 # Database schema
|-- index.php            # Application entry page
|-- login.php
|-- register.php
`-- README.md
```

## Database Schema

The database contains these tables:

- `department`
- `doctor`
- `patient`
- `appointment`
- `prescription`
- `billing`

`appointment` links patients and doctors, while `prescription` is associated with an appointment.

## Requirements

- PHP 7.4 or newer
- MySQL or MariaDB
- Apache or another PHP-enabled web server
- XAMPP, WAMP, LAMP, or a similar local development environment

## Installation

1. Place the project folder inside the web server document root:
   - XAMPP: `htdocs/`
   - WAMP: `www/`
   - LAMP: `/var/www/html/`

2. Start Apache and MySQL.

3. Create the database by importing [sql/database.sql](sql/database.sql) through phpMyAdmin, or run:

   ```sql
   source sql/database.sql;
   ```

4. Confirm the database settings in [db/connection.php](db/connection.php):

   ```php
   $host = "localhost";
   $user = "root";
   $password = "";
   $database = "doctor_appointment_system";
   ```

   Update these values if your MySQL credentials differ.

5. Open the application in a browser:

   ```text
   http://localhost/doctor_appointment_system/
   ```

## Usage

### Patient

1. Open the registration page and create a patient account.
2. Log in with the registered email and password.
3. View available doctors.
4. Book an appointment by selecting a doctor, date, and time.
5. View the appointment status in **My Appointments**.

### Doctor

Open the doctor dashboard from the home page to view appointments and add prescription notes.

### Admin

Open the admin dashboard from the home page to view totals and manage doctors and departments.

## Default Database Configuration

| Setting | Value |
|---|---|
| Host | `localhost` |
| Database | `doctor_appointment_system` |
| Username | `root` |
| Password | Empty |

## Notes

This project is intended as an educational database application. It does not yet include a complete role-based authentication system, password hashing, CSRF protection, prepared SQL statements, or appointment validation. These should be implemented before using it in production.
