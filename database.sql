CREATE DATABASE IF NOT EXISTS service_db;
USE service_db;

CREATE TABLE services (id INT AUTO_INCREMENT PRIMARY KEY, service_name VARCHAR(100) NOT NULL, category VARCHAR(50) NOT NULL, fee DECIMAL(10,2) NOT NULL, available_slots INT NOT NULL);

INSERT INTO services (service_name, category, fee, available_slots) VALUES
('Basic Haircut', 'Hair Care', '150.50', '20'),
('Hair Coloring', 'Hair Care', '850.00', '8'),
('Manicure', 'Nail Care', '200.00', '15');
