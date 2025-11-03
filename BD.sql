-- Crear base de datos
CREATE DATABASE IF NOT EXISTS productos_electronicos
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE productos_electronicos;

-- Crear tabla productos
CREATE TABLE productos (
    id_prod INT AUTO_INCREMENT PRIMARY KEY,
    nom_prod VARCHAR(150) NOT NULL,
    tipo_prod ENUM('Celular','Computador','Tablet','Accesorio','Otro') NOT NULL,
    precio_prod DECIMAL(10,2) NOT NULL,
    proveedor VARCHAR(150) NOT NULL,
    nit_prov VARCHAR(20) NOT NULL,
    tel_prov VARCHAR(15) NOT NULL,
    email_prov VARCHAR(150) NOT NULL,
    stock_prod INT NOT NULL DEFAULT 0,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_tipo (tipo_prod),
    INDEX idx_proveedor (proveedor)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;