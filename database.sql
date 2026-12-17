CREATE DATABASE IF NOT EXISTS driveease_rental
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE driveease_rental;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS maintenance;
DROP TABLE IF EXISTS cars;
DROP TABLE IF EXISTS offices;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(40),
    license_no VARCHAR(80),
    role ENUM('customer', 'admin', 'staff') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE offices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    phone VARCHAR(40),
    active TINYINT(1) DEFAULT 1
);

CREATE TABLE cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    office_id INT NOT NULL,
    brand VARCHAR(80) NOT NULL,
    model VARCHAR(100) NOT NULL,
    year SMALLINT NOT NULL,
    plate_id VARCHAR(40) NOT NULL UNIQUE,
    category VARCHAR(60) NOT NULL,
    transmission ENUM('Automatic', 'Manual') NOT NULL,
    fuel ENUM('Petrol', 'Diesel', 'Hybrid', 'Electric') NOT NULL,
    seats TINYINT NOT NULL,
    price_per_day DECIMAL(10, 2) NOT NULL,
    image_emoji VARCHAR(10) DEFAULT '🚘',
    status ENUM('Active', 'Rented', 'Maintenance', 'Out of Service') DEFAULT 'Active',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (office_id) REFERENCES offices(id)
);

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(24) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    pickup_office_id INT NOT NULL,
    return_office_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    days INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Picked Up', 'Completed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (car_id) REFERENCES cars(id),
    FOREIGN KEY (pickup_office_id) REFERENCES offices(id),
    FOREIGN KEY (return_office_id) REFERENCES offices(id),
    INDEX (car_id, start_date, end_date),
    CHECK (end_date >= start_date)
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method ENUM('Cash', 'Card', 'Bank Transfer', 'Online') NOT NULL,
    payment_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Paid', 'Refunded') DEFAULT 'Paid',
    reference_no VARCHAR(80),
    FOREIGN KEY (reservation_id) REFERENCES reservations(id)
);

CREATE TABLE maintenance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    car_id INT NOT NULL,
    description VARCHAR(255) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE,
    status ENUM('Scheduled', 'In Progress', 'Completed') DEFAULT 'Scheduled',
    FOREIGN KEY (car_id) REFERENCES cars(id)
);

INSERT INTO users (name, email, password, phone, license_no, role) VALUES
    ('System Administrator', 'admin@driveease.test', '$2y$12$0Ek3YlBH27TWEs2HvGaR3OYgphqFyOOiO/2A5oI6ublEZRX9fKeN2', '+20 100 000 0000', 'ADMIN-001', 'admin'),
    ('Mariam Hassan', 'mariam@example.com', '$2y$12$0Ek3YlBH27TWEs2HvGaR3OYgphqFyOOiO/2A5oI6ublEZRX9fKeN2', '+20 111 222 3333', 'EG-458921', 'customer'),
    ('Omar Ali', 'omar@example.com', '$2y$12$0Ek3YlBH27TWEs2HvGaR3OYgphqFyOOiO/2A5oI6ublEZRX9fKeN2', '+20 122 333 4444', 'EG-782104', 'customer'),
    ('Nour Samir', 'nour@example.com', '$2y$12$0Ek3YlBH27TWEs2HvGaR3OYgphqFyOOiO/2A5oI6ublEZRX9fKeN2', '+20 109 555 6666', 'EG-992310', 'customer');

INSERT INTO offices (name, address, city, phone) VALUES
    ('Cairo Downtown', '12 Tahrir Square', 'Cairo', '+20 2 5550 1000'),
    ('Cairo Airport', 'Terminal 3 Arrivals', 'Cairo', '+20 2 5550 2000'),
    ('Alexandria Corniche', '88 Corniche Road', 'Alexandria', '+20 3 5550 3000'),
    ('Giza Smart Village', 'Building B2, Smart Village', 'Giza', '+20 2 5550 4000');

INSERT INTO cars (
    office_id, brand, model, year, plate_id, category, transmission,
    fuel, seats, price_per_day, image_emoji, status, description
) VALUES
    (1, 'Toyota', 'Corolla', 2023, 'CAI-1042', 'Sedan', 'Automatic', 'Petrol', 5, 38, '🚘', 'Active', 'Reliable, comfortable sedan with excellent fuel economy.'),
    (1, 'Hyundai', 'Elantra', 2024, 'CAI-2187', 'Sedan', 'Automatic', 'Petrol', 5, 42, '🚗', 'Active', 'Modern sedan with a spacious cabin and smart features.'),
    (2, 'Kia', 'Sportage', 2023, 'CAI-3301', 'SUV', 'Automatic', 'Petrol', 5, 65, '🚙', 'Active', 'Versatile SUV, ideal for family trips.'),
    (2, 'Nissan', 'Sunny', 2022, 'CAI-4410', 'Economy', 'Automatic', 'Petrol', 5, 29, '🚕', 'Active', 'Budget-friendly city car.'),
    (3, 'BMW', '320i', 2024, 'ALX-5522', 'Luxury', 'Automatic', 'Petrol', 5, 115, '🏎️', 'Active', 'Premium executive sedan.'),
    (3, 'Mitsubishi', 'Attrage', 2021, 'ALX-6634', 'Economy', 'Manual', 'Petrol', 5, 25, '🚗', 'Maintenance', 'Compact and economical; currently undergoing service.'),
    (4, 'Peugeot', '3008', 2023, 'GIZ-7741', 'SUV', 'Automatic', 'Hybrid', 5, 78, '🚙', 'Active', 'Stylish hybrid SUV with advanced safety technology.'),
    (4, 'Mercedes-Benz', 'C200', 2022, 'GIZ-8850', 'Luxury', 'Automatic', 'Petrol', 5, 125, '🚘', 'Out of Service', 'Premium vehicle temporarily unavailable.'),
    (1, 'Skoda', 'Octavia', 2023, 'CAI-9962', 'Sedan', 'Automatic', 'Diesel', 5, 49, '🚗', 'Active', 'Practical spacious sedan for business or leisure.'),
    (2, 'Suzuki', 'Swift', 2024, 'CAI-1077', 'Economy', 'Manual', 'Petrol', 5, 27, '🚕', 'Active', 'Agile hatchback for easy city driving.');

INSERT INTO reservations (
    booking_code, user_id, car_id, pickup_office_id, return_office_id,
    start_date, end_date, days, total_amount, status
) VALUES
    ('DE-2026-1001', 2, 1, 1, 2, DATE_SUB(CURDATE(), INTERVAL 18 DAY), DATE_SUB(CURDATE(), INTERVAL 15 DAY), 4, 152, 'Completed'),
    ('DE-2026-1002', 3, 3, 2, 2, DATE_ADD(CURDATE(), INTERVAL 4 DAY), DATE_ADD(CURDATE(), INTERVAL 8 DAY), 5, 325, 'Confirmed'),
    ('DE-2026-1003', 4, 5, 3, 3, DATE_ADD(CURDATE(), INTERVAL 2 DAY), DATE_ADD(CURDATE(), INTERVAL 3 DAY), 2, 230, 'Pending'),
    ('DE-2026-1004', 2, 9, 1, 1, DATE_ADD(CURDATE(), INTERVAL 12 DAY), DATE_ADD(CURDATE(), INTERVAL 14 DAY), 3, 147, 'Confirmed');

INSERT INTO payments (reservation_id, amount, payment_method, payment_date, status, reference_no) VALUES
    (1, 152, 'Card', DATE_SUB(NOW(), INTERVAL 18 DAY), 'Paid', 'PAY-DE1001'),
    (2, 100, 'Online', DATE_SUB(NOW(), INTERVAL 1 DAY), 'Paid', 'PAY-DE1002-A'),
    (3, 50, 'Cash', NOW(), 'Paid', 'PAY-DE1003-A');

INSERT INTO maintenance (car_id, description, start_date, end_date, status) VALUES
    (6, 'Scheduled 40,000 km service', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'In Progress'),
    (8, 'Electrical system inspection', CURDATE(), NULL, 'In Progress');