CREATE DATABASE TransportDB;
USE TransportDB;

-- Admin Table
CREATE TABLE Admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Driver Table
CREATE TABLE Driver (
    driver_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    license_number VARCHAR(50),
    age INT,
    contact VARCHAR(20)
) ENGINE=InnoDB;

-- Route Table
CREATE TABLE Routes (
    route_id INT AUTO_INCREMENT PRIMARY KEY,
    start_point VARCHAR(100),
    end_point VARCHAR(100),
    distance_km DECIMAL(6,2)
) ENGINE=InnoDB;

-- Vehicle Table
CREATE TABLE Vehicles (
    vehicle_id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_type VARCHAR(100),
    registration_number VARCHAR(50),
    capacity INT,
    status VARCHAR(50)
) ENGINE=InnoDB;

-- Shipment Table
CREATE TABLE Shipment (
    shipment_id INT AUTO_INCREMENT PRIMARY KEY,
    description TEXT,
    origin VARCHAR(100),
    destination VARCHAR(100),
    weight FLOAT,
    vehicle_id INT,
    FOREIGN KEY (vehicle_id) REFERENCES Vehicles(vehicle_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Customer Table
CREATE TABLE Customer (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20)
) ENGINE=InnoDB;

-- Incident Table
CREATE TABLE Incidents (
    incident_id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE,
    description TEXT,
    driver_id INT,
    vehicle_id INT,
    FOREIGN KEY (driver_id) REFERENCES Driver(driver_id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    FOREIGN KEY (vehicle_id) REFERENCES Vehicles(vehicle_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Mechanic Table
CREATE TABLE Mechanic (
    mechanic_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    expertise VARCHAR(100),
    contact VARCHAR(20)
) ENGINE=InnoDB;
