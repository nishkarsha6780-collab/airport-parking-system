-- Create Database
CREATE DATABASE IF NOT EXISTS airport_parking;
USE airport_parking;

-- CUSTOMER TABLE
CREATE TABLE customer (
cust_id INT AUTO_INCREMENT PRIMARY KEY,
cust_name VARCHAR(50),
phone_no VARCHAR(15),
vehicle_no VARCHAR(20),
password VARCHAR(100)
);



-- PARKING TABLE (UPDATED)
CREATE TABLE parking (
parking_id INT AUTO_INCREMENT PRIMARY KEY,
slot_no VARCHAR(10),
airport VARCHAR(50),
plan_name VARCHAR(50),
price_per_hour INT,
available_slots INT DEFAULT 5,
isoccupied BOOLEAN DEFAULT FALSE
);

-- Sample Parking Data
INSERT INTO parking (slot_no, airport, plan_name, price_per_hour, available_slots, isoccupied) VALUES
('A1','Mumbai','Valet',100,5,0),
('A2','Mumbai','General',80,5,0),
('A3','Mumbai','Valet',100,5,0),
('A4','Mumbai','General',80,5,0),

('B1','Pune','Valet',120,3,0),
('B2','Pune','General',60,4,0),
('B3','Pune','Valet',120,3,0),
('B4','Pune','General',60,4,0);

-- BOOKING TABLE
CREATE TABLE booking (
booking_id INT AUTO_INCREMENT PRIMARY KEY,
cust_id INT,
parking_id INT,
booking_date DATE DEFAULT CURRENT_DATE
);

-- PAYMENT TABLE
CREATE TABLE payment (
payment_id INT AUTO_INCREMENT PRIMARY KEY,
booking_id INT,
amount INT,
status VARCHAR(20)
);


---in postgres replace auto_increment into serial  
---id SERIAL PRIMARY KEY  or id INT GENERATED ALWAYS AS IDENTITY PRIMARY KEY

---for unoccupied the slots use UPDATE parking SET isoccupied = 0;

CREATE TABLE admin (
admin_id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50),
password VARCHAR(100)
);

INSERT INTO admin(username,password) VALUES('admin','admin123');