DROP DATABASE IF EXISTS examen_parcial_progra4;
CREATE DATABASE examen_parcial_progra4;
USE examen_parcial_progra4;

-- Tabla de clientes
CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL
);

INSERT INTO clients (name, email, address) VALUES
('Juan Perez', 'juan.perez@example.com', '123 Main St'),
('Maria Gomez', 'maria.gomez@example.com', '456 Elm St'),
('Carlos Sanchez', 'carlos.sanchez@example.com', '789 Oak St'),
('Ana Martinez', 'ana.martinez@example.com', '321 Pine St'),
('Luis Rodriguez', 'luis.rodriguez@example.com', '654 Maple St');

-- Tabla de productos
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL
);

INSERT INTO products (name, description, price) VALUES
('Laptop', 'High performance laptop', 1200.00),
('Smartphone', 'Latest model smartphone', 800.00),
('Tablet', '10-inch tablet', 300.00),
('Headphones', 'Noise-cancelling headphones', 150.00),
('Smartwatch', 'Waterproof smartwatch', 200.00);

-- Tabla de servicios
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL
);

INSERT INTO services (name, description, price) VALUES
('Web Design', 'Professional web design services', 500.00),
('SEO Optimization', 'Improve your website ranking', 400.00),
('Digital Marketing', 'Comprehensive digital marketing', 600.00),
('Content Creation', 'High-quality content creation', 300.00),
('Social Media Management', 'Manage your social media presence', 350.00);

-- Tabla de órdenes (con tipo de entrega)
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    date DATETIME NOT NULL,
    delivery_type ENUM('Local','Domicilio') NOT NULL, -- NUEVO CAMPO
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE
);

-- Tabla de productos en órdenes
CREATE TABLE order_products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY uq_order_product (order_id, product_id)
);

-- Tabla de servicios en órdenes
CREATE TABLE order_services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    service_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE,
    UNIQUE KEY uq_order_service (order_id, service_id)
);
