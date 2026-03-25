-- Create database
CREATE DATABASE IF NOT EXISTS medicine_db;
USE medicine_db;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    is_admin BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Medicines table
CREATE TABLE medicines (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    composition TEXT,
    manufacturer VARCHAR(200),
    price DECIMAL(10,2),
    stock INT DEFAULT 0,
    category VARCHAR(100),
    description TEXT,
    uses TEXT,
    side_effects TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Pharmacies table
CREATE TABLE pharmacies (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    address TEXT,
    phone VARCHAR(20),
    hours VARCHAR(200),
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table (optional)
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    medicine_id INT,
    quantity INT,
    total_price DECIMAL(10,2),
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (medicine_id) REFERENCES medicines(id)
);

-- Insert sample admin user (password: admin123)
INSERT INTO users (username, email, password, name, is_admin) 
VALUES ('admin', 'admin@medsystem.com', '$2y$10$YourHashedPasswordHere', 'Administrator', 1);

-- Insert sample medicines
INSERT INTO medicines (name, composition, manufacturer, price, stock, category, description, uses, side_effects) VALUES
('Paracetamol 500mg', 'Paracetamol', 'Cipla', 25.00, 1000, 'Pain Relief', 'For fever and mild to moderate pain', 'Fever, headache, body pain', 'Nausea, allergic reactions'),
('Amoxicillin 250mg', 'Amoxicillin', 'GSK', 85.00, 500, 'Antibiotic', 'Bacterial infections', 'Respiratory infections, UTI', 'Diarrhea, rash'),
('Cetirizine 10mg', 'Cetirizine', 'Sun Pharma', 35.00, 800, 'Antihistamine', 'Allergy relief', 'Allergic rhinitis, urticaria', 'Drowsiness, dry mouth');

-- Insert sample pharmacies
INSERT INTO pharmacies (name, address, phone, hours) VALUES
('City Pharmacy', '123 Main Street, City Center', '+1234567890', '9:00 AM - 9:00 PM'),
('Health Plus Medical', '456 Oak Avenue, Downtown', '+1234567891', '24 Hours'),
('MediCare Pharmacy', '789 Pine Road, Suburb', '+1234567892', '8:00 AM - 10:00 PM');