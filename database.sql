-- Base de datos del Sistema de Impresion
-- Fecha: 3/9/2025

CREATE DATABASE IF NOT EXISTS printing_system;
USE printing_system;

-- Tabla de usuarios
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'supervisor', 'operator', 'driver') DEFAULT 'operator',
    active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Usuario administrador (password: admin123)
INSERT INTO users (username, password, email, full_name, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@empresa.com', 'Administrador', 'admin');

-- Tabla de clientes
CREATE TABLE customers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    company VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de productos
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    sku VARCHAR(50) UNIQUE,
    price_1 DECIMAL(10,2) DEFAULT 0,
    price_2 DECIMAL(10,2) DEFAULT 0,
    price_3 DECIMAL(10,2) DEFAULT 0,
    price_4 DECIMAL(10,2) DEFAULT 0,
    price_5 DECIMAL(10,2) DEFAULT 0,
    stock INT DEFAULT 0,
    active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Productos de ejemplo
INSERT INTO products (name, sku, price_1, price_2, price_3, price_4, price_5, stock) VALUES
('Camiseta Basica', 'CAM001', 120.00, 110.00, 100.00, 90.00, 80.00, 100),
('Bordado Logo', 'BOR001', 35.00, 32.00, 30.00, 28.00, 25.00, 0),
('Impresion Vinil', 'IMP001', 2.50, 2.25, 2.00, 1.75, 1.50, 0);

-- Continua con todas las demas tablas del sistema completo...