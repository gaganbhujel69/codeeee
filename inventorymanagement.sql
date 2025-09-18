CREATE DATABASE inventorymanagement;
USE inventorymanagement;

CREATE TABLE products (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, description, price) VALUES
('Laptop', 'High-performance laptop with 16GB RAM', 999.99),
('Smartphone', 'Latest smartphone with AMOLED display', 699.99),
('Headphones', 'Wireless noise-cancelling headphones', 249.99);