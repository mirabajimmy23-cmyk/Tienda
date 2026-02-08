CREATE DATABASE IF NOT EXISTS tienda CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE tienda;

DROP TABLE IF EXISTS productos;

CREATE TABLE productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(255) NOT NULL,
  descripcion TEXT,
  precio DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO productos (nombre, descripcion, precio, stock) VALUES
('Laptop Lenovo', 'Core i5, 8GB RAM, SSD 256GB', 650.00, 5),
('Mouse Logitech', 'Mouse inalámbrico', 18.50, 40),
('Teclado Mecánico', 'Switches blue, retroiluminado', 45.99, 12),
('Monitor 24"', 'Full HD IPS', 120.00, 8),
('Disco SSD 1TB', 'NVMe Gen3', 79.90, 20);