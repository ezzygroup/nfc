CREATE DATABASE e_launch;
USE e_launch;

-- Users table
CREATE TABLE users (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    user_type ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Routes table
CREATE TABLE routes (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    origin VARCHAR(100) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    distance DECIMAL(10,2),
    estimated_time TIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Launches table
CREATE TABLE launches (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    capacity INT(11) NOT NULL,
    facilities TEXT,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Schedules table
CREATE TABLE schedules (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    launch_id INT(11) NOT NULL,
    route_id INT(11) NOT NULL,
    departure_time DATETIME NOT NULL,
    arrival_time DATETIME NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    available_seats INT(11) NOT NULL,
    status ENUM('scheduled', 'delayed', 'cancelled', 'completed') DEFAULT 'scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (launch_id) REFERENCES launches(id),
    FOREIGN KEY (route_id) REFERENCES routes(id)
);

-- Bookings table
CREATE TABLE bookings (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    user_id INT(11) NOT NULL,
    schedule_id INT(11) NOT NULL,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    seat_count INT(11) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'refunded') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (schedule_id) REFERENCES schedules(id)
);

-- Insert a default admin user (password: admin123)
INSERT INTO users (username, email, password, full_name, user_type) 
VALUES ('admin', 'admin@elaunch.com', 'admin123', 'System Administrator', 'admin');

-- Insert some sample routes
INSERT INTO routes (origin, destination, distance, estimated_time) VALUES
('Dhaka', 'Barisal', 180.50, '04:30:00'),
('Dhaka', 'Khulna', 270.75, '08:00:00'),
('Dhaka', 'Chandpur', 100.25, '03:00:00'),
('Barisal', 'Khulna', 150.30, '04:00:00'),
('Chandpur', 'Barisal', 120.40, '03:30:00');

-- Insert some sample launches
INSERT INTO launches (name, description, capacity, facilities, image) VALUES
('MV Green Water 1', 'Luxury launch with comfortable seating and modern amenities', 300, 'AC, Restaurant, WiFi, Entertainment System', 'launch1.jpg'),
('MV Sun Rise', 'Standard launch with basic amenities', 200, 'Non-AC, Snacks Bar, Basic Entertainment', 'launch2.jpg'),
('MV River Queen', 'Premium launch with deluxe facilities', 250, 'AC, Restaurant, WiFi, Entertainment System, Private Cabins', 'launch3.jpg');

-- Insert some sample schedules
INSERT INTO schedules (launch_id, route_id, departure_time, arrival_time, price, available_seats) VALUES
(1, 1, '2023-11-15 08:00:00', '2023-11-15 12:30:00', 800.00, 250),
(1, 1, '2023-11-15 14:00:00', '2023-11-15 18:30:00', 800.00, 200),
(2, 2, '2023-11-15 09:00:00', '2023-11-15 17:00:00', 1200.00, 150),
(3, 3, '2023-11-15 07:30:00', '2023-11-15 10:30:00', 500.00, 180),
(3, 4, '2023-11-15 11:00:00', '2023-11-15 15:00:00', 900.00, 200);