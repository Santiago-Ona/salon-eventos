CREATE DATABASE IF NOT EXISTS salon_eventos;
USE salon_eventos;

-- Tabla de usuarios
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    tipo_usuario ENUM('admin', 'cliente') DEFAULT 'cliente',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de salones
CREATE TABLE salones (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    capacidad INT NOT NULL,
    precio_hora DECIMAL(10,2) NOT NULL,
    imagen VARCHAR(255),
    servicios TEXT,
    activo TINYINT(1) DEFAULT 1,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de reservas
CREATE TABLE reservas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    salon_id INT NOT NULL,
    cliente_id INT NOT NULL,
    fecha_evento DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fin TIME NOT NULL,
    num_personas INT NOT NULL,
    observaciones TEXT,
    estado ENUM('pendiente', 'confirmada', 'rechazada', 'cancelada') DEFAULT 'pendiente',
    fecha_reserva TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (salon_id) REFERENCES salones(id) ON DELETE CASCADE,
    FOREIGN KEY (cliente_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Insertar usuario administrador por defecto
INSERT INTO usuarios (nombre, email, password, tipo_usuario) 
VALUES ('Administrador', 'admin@salon.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- Password: password123

-- Insertar datos de ejemplo para salones
INSERT INTO salones (nombre, descripcion, capacidad, precio_hora, servicios) VALUES
('Salón Elegance', 'Amplio salón ideal para bodas y eventos corporativos con decoración elegante', 200, 150.00, 'WiFi,Aire Acondicionado,Proyector,Audio,Catering'),
('Salón Jardín', 'Espacio al aire libre con áreas verdes y pérgola', 100, 100.00, 'WiFi,Jardín,Parrilla,Mesas,Iluminación'),
('Salón Premium', 'Salón VIP con acabados de lujo y tecnología de punta', 150, 250.00, 'WiFi,Aire Acondicionado,Proyector,Audio,Luces LED,Bar');