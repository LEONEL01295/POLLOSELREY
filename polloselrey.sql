create database pollos;
ALTER DATABASE pollos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
use pollos;

CREATE TABLE ordenes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_platillo VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    fecha_orden TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);