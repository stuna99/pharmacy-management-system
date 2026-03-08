-- PharmAssist Database Schema for Uganda
-- Create database
CREATE DATABASE IF NOT EXISTS pharmassist;
USE pharmassist;

-- Suppliers table
CREATE TABLE suppliers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    contact VARCHAR(15),
    email VARCHAR(100),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Drugs inventory table
CREATE TABLE drugs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    generic_name VARCHAR(200),
    supplier_id INT,
    batch_number VARCHAR(50),
    quantity INT NOT NULL DEFAULT 0,
    unit_price DECIMAL(10,2) NOT NULL,
    selling_price DECIMAL(10,2) NOT NULL,
    expiry_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
);

-- Customers table
CREATE TABLE customers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    phone VARCHAR(15),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sales table
CREATE TABLE sales (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('Cash', 'Mobile Money', 'Card') DEFAULT 'Cash',
    sale_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
);

-- Sales items table
CREATE TABLE sale_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sale_id INT NOT NULL,
    drug_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
    FOREIGN KEY (drug_id) REFERENCES drugs(id) ON DELETE CASCADE
);

-- Users table for authentication
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(200) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Note: Run this PHP script separately to create the admin user with proper password hash
-- Or use the create_admin.php file provided

INSERT INTO suppliers (name, contact, email, address) VALUES
('Quality Pharmaceuticals Ltd', '0772123456', 'info@qualitypharma.ug', 'Plot 15, Industrial Area, Kampala'),
('MedSupply Uganda', '0756789012', 'sales@medsupply.ug', 'Ntinda, Kampala'),
('Global Health Distributors', '0701234567', 'contact@globalhealthug.com', 'Nakawa, Kampala');

INSERT INTO drugs (name, generic_name, supplier_id, batch_number, quantity, unit_price, selling_price, expiry_date) VALUES
('Panadol 500mg', 'Paracetamol', 1, 'BT2024001', 500, 50, 100, '2026-12-31'),
('Amoxil 250mg', 'Amoxicillin', 2, 'BT2024002', 300, 500, 800, '2025-08-15'),
('Flagyl 400mg', 'Metronidazole', 1, 'BT2024003', 200, 300, 500, '2026-03-20'),
('Buscopan', 'Hyoscine', 3, 'BT2024004', 150, 800, 1200, '2025-11-10'),
('Cetrizine 10mg', 'Cetirizine', 2, 'BT2024005', 400, 100, 200, '2026-06-30');

INSERT INTO customers (name, phone, address) VALUES
('Walk-in Customer', '', ''),
('John Mukasa', '0772345678', 'Wandegeya, Kampala'),
('Sarah Nakato', '0756123789', 'Ntinda, Kampala');