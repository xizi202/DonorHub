-- (This file expects no existing BloodDonationDB or will recreate it)
DROP DATABASE IF EXISTS BloodDonationDB;
CREATE DATABASE BloodDonationDB;
USE BloodDonationDB;

CREATE TABLE Donors (
    donor_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    age INT NOT NULL,
    gender ENUM('Male','Female','Other') NOT NULL,
    blood_group VARCHAR(3) NOT NULL,
    contact_no VARCHAR(15) NOT NULL,
    email VARCHAR(50),
    address VARCHAR(100)
);

CREATE TABLE Recipients (
    recipient_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    age INT NOT NULL,
    gender ENUM('Male','Female','Other') NOT NULL,
    blood_group VARCHAR(3) NOT NULL,
    contact_no VARCHAR(15) NOT NULL,
    email VARCHAR(50),
    address VARCHAR(100)
);

CREATE TABLE Blood_Banks (
    bank_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    location VARCHAR(100) NOT NULL,
    contact_no VARCHAR(15)
);

CREATE TABLE Donations (
    donation_id INT PRIMARY KEY AUTO_INCREMENT,
    donor_id INT NOT NULL,
    bank_id INT NOT NULL,
    donation_date DATE NOT NULL,
    quantity_ml INT NOT NULL,
    FOREIGN KEY (donor_id) REFERENCES Donors(donor_id),
    FOREIGN KEY (bank_id) REFERENCES Blood_Banks(bank_id)
);

CREATE TABLE Requests (
    request_id INT PRIMARY KEY AUTO_INCREMENT,
    recipient_id INT NOT NULL,
    bank_id INT NOT NULL,
    request_date DATE NOT NULL,
    quantity_ml INT NOT NULL,
    status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
    FOREIGN KEY (recipient_id) REFERENCES Recipients(recipient_id),
    FOREIGN KEY (bank_id) REFERENCES Blood_Banks(bank_id)
);

-- Optional Inventory table to store current stock per bank + blood group
CREATE TABLE IF NOT EXISTS Inventory (
    inventory_id INT PRIMARY KEY AUTO_INCREMENT,
    bank_id INT NOT NULL,
    blood_group VARCHAR(3) NOT NULL,
    quantity_ml INT NOT NULL DEFAULT 0,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY bank_group (bank_id, blood_group),
    FOREIGN KEY (bank_id) REFERENCES Blood_Banks(bank_id)
);

-- SAMPLE DATA (insert some demo banks, donors, recipients)
INSERT INTO Blood_Banks (name, location, contact_no) VALUES
('Red Cross Delhi', 'New Delhi', '01112345678'),
('LifeLine Mumbai', 'Mumbai', '02287654321');

INSERT INTO Donors (name, age, gender, blood_group, contact_no, email, address) VALUES
('Rahul Verma', 30, 'Male', 'A+', '9876543210', 'rahul@example.com', 'Delhi'),
('Anita Sharma', 25, 'Female', 'O-', '9876501234', 'anita@example.com', 'Mumbai'),
('Sameer Khan', 40, 'Male', 'B+', '9898989898', 'sameer@example.com', 'Noida');

INSERT INTO Recipients (name, age, gender, blood_group, contact_no, email, address) VALUES
('Mrs. Priya Patel', 45, 'Female', 'A+', '9123456780', 'priya@example.com', 'New Delhi'),
('Mr. Arjun Rao', 52, 'Male', 'O-', '9123456799', 'arjun@example.com', 'Mumbai');

-- Add some donations (these implicitly increase inventory below via the PHP logic we'll use)
INSERT INTO Donations (donor_id, bank_id, donation_date, quantity_ml) VALUES
(1, 1, '2025-09-01', 450),
(2, 2, '2025-09-15', 500),
(3, 1, '2025-09-20', 350);

-- Add an example pending request
INSERT INTO Requests (recipient_id, bank_id, request_date, quantity_ml, status) VALUES
(1, 1, '2025-09-25', 300, 'Pending'),
(2, 2, '2025-09-26', 200, 'Pending');

-- Seed Inventory (you can compute from donations; here we insert initial sample values)
INSERT INTO Inventory (bank_id, blood_group, quantity_ml) VALUES
(1, 'A+', 450), -- matches Rahul's donation
(1, 'B+', 350), -- matches Sameer
(2, 'O-', 500); -- matches Anita

-- A sample query you had in table.sql (keeps your example)
SELECT r.name, r.blood_group, req.status
FROM Requests req
JOIN Recipients r USING(recipient_id)
JOIN Blood_Banks b ON req.bank_id=b.bank_id
WHERE b.name='Red Cross Delhi';
