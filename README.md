# DriveEase — Car Rental Management System

A PHP 8+ / MySQL car rental web application with customer registration, multi-office car search, reservation lifecycle, fleet management, payments, maintenance log, and operational reports.

## Installation (XAMPP)
1. Copy the `car-rental-system` folder into `xampp/htdocs/`.
2. Start Apache and MySQL from the XAMPP control panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database.sql`. It creates the `driveease_rental` database, tables, offices, demo users, cars, bookings, payments, and maintenance records.
5. Check `config.php`. Default local XAMPP settings are database `driveease_rental`, user `root`, and an empty password. Change these if your MySQL credentials differ.
6. Visit `http://localhost/car-rental-system/`.

## Demo accounts
All seeded accounts use the password `password`.

| Role | Email | Password |
|---|---|---|
| Administrator | admin@driveease.test | password |
| Customer | mariam@example.com | password |
| Customer | omar@example.com | password |
| Customer | nour@example.com | password |

## Main workflows
### Customer
- Register or sign in.
- Search/filter cars by brand/model/plate, office, category, maximum daily price, transmission, fuel, and seat count. Optional dates filter out overlapping open reservations.
- Select pickup/return dates and offices, then submit a reservation.
- View booking history and use the demo payment action to record an online-payment simulation.

### Administrator
- Sign in and open **Admin**.
- Add/edit vehicles and change fleet status.
- Review reservations; confirm, mark picked up, complete, or cancel. Record payment transactions in the same workflow.
- Manage rental offices, customers, and maintenance records.
- Run reports for reservation creation periods, vehicle status on a selected day, customer reservation history, and daily payments. Use browser Print -> Save as PDF for a PDF copy.



