-- ============================================
-- Real Estate Management System - Database
-- PrimeEstates | Import via phpMyAdmin
-- ============================================

CREATE DATABASE IF NOT EXISTS realestate_db;
USE realestate_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('admin','agent','user') DEFAULT 'user',
    avatar VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(15,2) NOT NULL,
    location VARCHAR(200) NOT NULL,
    city VARCHAR(100) NOT NULL,
    bedrooms INT DEFAULT 0,
    bathrooms INT DEFAULT 0,
    area_sqft DECIMAL(10,2) DEFAULT 0,
    property_type ENUM('house','apartment','condo','land','commercial','villa') NOT NULL,
    listing_type ENUM('sale','rent') DEFAULT 'sale',
    status ENUM('available','sold','rented','pending') DEFAULT 'available',
    image VARCHAR(255) DEFAULT NULL,
    featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    sender_name VARCHAR(100) NOT NULL,
    sender_email VARCHAR(150) NOT NULL,
    sender_phone VARCHAR(20),
    message TEXT NOT NULL,
    status ENUM('new','read','replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    property_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_favorite (user_id, property_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

-- Default accounts (Password for both: password)
INSERT INTO users (full_name, email, password, phone, role) VALUES
('Admin User', 'admin@realestate.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09000000000', 'admin'),
('Agent Maria Santos', 'agent@realestate.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '09111111111', 'agent');

INSERT INTO properties (user_id, title, description, price, location, city, bedrooms, bathrooms, area_sqft, property_type, listing_type, status, featured) VALUES
(1, 'Modern Family Home in BGC', 'A stunning modern family home with open-plan living, premium finishes, and a spacious garden. Located in a quiet, tree-lined street with excellent access to schools, shopping malls, and transport.', 8500000.00, 'Bonifacio Global City', 'Taguig', 4, 3, 2800, 'house', 'sale', 'available', 1),
(2, 'Luxury Condo with City View', 'High-rise luxury condominium on the 25th floor with breathtaking city views, fully furnished, gym, swimming pool, and 24/7 security. Move-in ready.', 12000000.00, 'Makati Avenue', 'Makati', 2, 2, 1200, 'condo', 'sale', 'available', 1),
(1, 'Cozy Apartment for Rent', 'Cozy 1-bedroom apartment near major transport hubs, ideal for young professionals. Internet-ready, with parking slot and storage.', 18000.00, 'Ortigas Center', 'Pasig', 1, 1, 600, 'apartment', 'rent', 'available', 0),
(2, 'Commercial Space - Quezon City', 'Prime commercial space suitable for offices, retail, or restaurant. High foot traffic ground floor unit with visible frontage and dedicated parking.', 45000.00, 'Timog Avenue', 'Quezon City', 0, 2, 3500, 'commercial', 'rent', 'available', 1),
(1, 'Beachfront Villa in Batangas', 'Private beach villa with direct sea access, 3 bedrooms, infinity pool, and stunning ocean views. Perfect as a vacation home or income-generating investment.', 25000000.00, 'Laiya Beach', 'Batangas', 3, 3, 4500, 'villa', 'sale', 'available', 1);
