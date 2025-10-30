-- Tabla para el sistema de donaciones DonAcción
CREATE TABLE IF NOT EXISTS donaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donante_nombre VARCHAR(100) NOT NULL,
    donante_email VARCHAR(150) NULL,
    tipo_donacion ENUM('monetaria', 'especie', 'tiempo') NOT NULL DEFAULT 'monetaria',
    monto DECIMAL(10,2) NOT NULL,
    motivo_proposito TEXT NOT NULL,
    fecha_donacion DATE NOT NULL,
    es_anonima BOOLEAN DEFAULT FALSE,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    estado ENUM('activa', 'procesada', 'cancelada') DEFAULT 'activa'
);

-- Insertar algunos datos de ejemplo
INSERT INTO donaciones (donante_nombre, donante_email, tipo_donacion, monto, motivo_proposito, fecha_donacion, es_anonima) VALUES
('Juan Pérez', 'juan.perez@email.com', 'monetaria', 50.00, 'Apoyo para educación infantil en zonas rurales', '2025-01-15', FALSE),
('María González', 'maria.gonzalez@email.com', 'especie', 100.00, 'Donación de libros y material escolar', '2025-01-16', FALSE),
('Anónimo', NULL, 'tiempo', 8.00, 'Voluntariado para enseñanza de matemáticas', '2025-01-17', TRUE),
('Carlos Rodríguez', 'carlos.rodriguez@email.com', 'monetaria', 75.50, 'Apoyo para comedores comunitarios', '2025-01-18', FALSE);