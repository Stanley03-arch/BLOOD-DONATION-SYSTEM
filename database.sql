-- Create database
CREATE DATABASE IF NOT EXISTS white_crecent;
USE white_crecent;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('donor', 'recipient', 'admin') NOT NULL,
    blood_type VARCHAR(5) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    age INT NOT NULL,
    gender ENUM('male', 'female', 'other') NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    zip_code VARCHAR(20) NOT NULL,
    medical_conditions TEXT,
    medications TEXT,
    emergency_contact VARCHAR(255),
    emergency_phone VARCHAR(20),
    last_donation_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Donations table
CREATE TABLE IF NOT EXISTS donations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    donor_id INT NOT NULL,
    blood_type VARCHAR(5) NOT NULL,
    donation_date DATETIME NOT NULL,
    location VARCHAR(255) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') NOT NULL,
    donor_age INT,
    donor_gender ENUM('male', 'female', 'other'),
    medical_conditions TEXT,
    medications TEXT,
    hemoglobin_level DECIMAL(4,1),
    blood_pressure VARCHAR(20),
    pulse_rate INT,
    temperature DECIMAL(4,1),
    donation_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES users(id)
);

-- Blood requests table
CREATE TABLE IF NOT EXISTS blood_requests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    recipient_id INT NOT NULL,
    blood_type VARCHAR(5) NOT NULL,
    quantity INT NOT NULL,
    urgency_level ENUM('normal', 'urgent', 'emergency') NOT NULL,
    reason TEXT NOT NULL,
    request_date DATETIME NOT NULL,
    pickup_date DATETIME NOT NULL,
    pickup_location VARCHAR(255) NOT NULL,
    status ENUM('pending', 'approved', 'completed', 'cancelled') NOT NULL,
    hospital_name VARCHAR(255),
    doctor_name VARCHAR(255),
    doctor_contact VARCHAR(20),
    recipient_age INT,
    recipient_gender ENUM('male', 'female', 'other'),
    medical_conditions TEXT,
    medications TEXT,
    request_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (recipient_id) REFERENCES users(id)
);

-- Blood inventory table
CREATE TABLE IF NOT EXISTS blood_inventory (
    id INT PRIMARY KEY AUTO_INCREMENT,
    blood_type VARCHAR(5) NOT NULL UNIQUE,
    quantity INT NOT NULL DEFAULT 0,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Blood matches table
CREATE TABLE IF NOT EXISTS blood_matches (
    id INT PRIMARY KEY AUTO_INCREMENT,
    donation_id INT NOT NULL,
    request_id INT NOT NULL,
    match_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'accepted', 'rejected', 'completed') NOT NULL,
    FOREIGN KEY (donation_id) REFERENCES donations(id),
    FOREIGN KEY (request_id) REFERENCES blood_requests(id)
);

-- Newsletter subscribers table
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) NOT NULL UNIQUE,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'unsubscribed') DEFAULT 'active'
);

-- Insert default blood inventory
INSERT INTO blood_inventory (blood_type, quantity) VALUES
('A+', 0), ('A-', 0), ('B+', 0), ('B-', 0),
('AB+', 0), ('AB-', 0), ('O+', 0), ('O-', 0)
ON DUPLICATE KEY UPDATE quantity = VALUES(quantity);

-- Reports table
CREATE TABLE IF NOT EXISTS reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    report_type ENUM('donation', 'request', 'inventory', 'system') NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Create admin user with password White001
INSERT INTO users (name, email, password, blood_type, age, gender, phone, address, role)
VALUES (
    'Admin User',
    'admin@whitecrescent.com',
    '$2y$10$YourHashedPasswordHere', -- This will be updated with the correct hash
    'O+',
    30,
    'Male',
    '1234567890',
    'Admin Address',
    'admin'
); 