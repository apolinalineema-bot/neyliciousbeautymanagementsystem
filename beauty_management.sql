CREATE DATABASE IF NOT EXISTS neema_beauty_system
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE neema_beauty_system;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    first_name VARCHAR(80) NOT NULL,
    last_name VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(30),
    date_of_birth DATE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff', 'customer') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    category VARCHAR(80) NOT NULL,
    description TEXT,
    price DECIMAL(12, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(180),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    service VARCHAR(120) NOT NULL,
    staff VARCHAR(120),
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    notes TEXT,
    status ENUM('Pending', 'Confirmed', 'Completed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(120) NOT NULL,
    product_name VARCHAR(120) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    payment_method VARCHAR(60) NOT NULL,
    total_amount DECIMAL(12, 2) NOT NULL,
    status ENUM('Pending', 'Paid', 'Delivered', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL,
    subject VARCHAR(160) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, category, description, price, stock, image) VALUES
('Luxury Lipstick', 'Makeup', 'Long-lasting lipstick available in different shades.', 20000, 30, 'images (2).jfif'),
('Signature Perfume', 'Fragrance', 'Premium fragrance suitable for everyday and special occasions.', 50000, 18, 'download (1).jfif'),
('Glow Body Lotion', 'Skincare', 'Keeps skin soft, smooth, and moisturized.', 15000, 45, 'images.jfif'),
('Face Powder', 'Makeup', 'Lightweight finishing powder for a clean look.', 18000, 22, 'images (1).jfif')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO users (username, first_name, last_name, email, phone, password_hash, role)
VALUES (
    'admin',
    'Neylicious',
    'Admin',
    'admin@neylicious.com',
    '+255700000000',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC18LtP1lpSgXvJlWRYq',
    'admin'
)
ON DUPLICATE KEY UPDATE username = username;

-- Demo admin login: admin@neylicious.com
-- Demo admin password: password
