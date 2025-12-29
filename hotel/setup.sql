CREATE DATABASE hotel_management;

USE hotel_management;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('housekeeping', 'admin') NOT NULL
);

CREATE TABLE housekeeping_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    time_in DATETIME,
    time_out DATETIME,
    task VARCHAR(255),
    room_number INT,
    staff_id INT,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (staff_id) REFERENCES staff(id)  
);
CREATE TABLE room_status (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_number INT,
    status ENUM('clean', 'dirty', 'in progress') NOT NULL
);

CREATE TABLE inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_number INT,
    blankets INT,
    pillows INT,
    chairs INT
);

CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_type ENUM('inventory', 'laundry', 'guest_list', 'staff', 'lost_found'),
    content TEXT
);

CREATE TABLE IF NOT EXISTS staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    position VARCHAR(100) NOT NULL,
    contact VARCHAR(100) NOT NULL
);
