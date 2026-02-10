-- Add new columns to donations table
ALTER TABLE donations
ADD COLUMN location VARCHAR(255) AFTER donation_date;

-- Add new columns to blood_requests table
ALTER TABLE blood_requests
ADD COLUMN pickup_date DATETIME AFTER request_date,
ADD COLUMN pickup_location VARCHAR(255) AFTER pickup_date;

-- Create blood_inventory table if it doesn't exist
CREATE TABLE IF NOT EXISTS blood_inventory (
    id INT PRIMARY KEY AUTO_INCREMENT,
    blood_type VARCHAR(5) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    last_updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_blood_type (blood_type)
);

-- Insert initial blood inventory data
INSERT INTO blood_inventory (blood_type, quantity) VALUES
('A+', 100),
('A-', 50),
('B+', 100),
('B-', 50),
('AB+', 75),
('AB-', 25),
('O+', 150),
('O-', 75)
ON DUPLICATE KEY UPDATE quantity = VALUES(quantity); 