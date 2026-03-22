-- Crear Base de Datos
CREATE DATABASE IF NOT EXISTS master_css_fullstack DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE master_css_fullstack;

-- Tabla de Usuarios (Para permitir login en la Sidebar)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    -- NOTA DIDÁCTICA: El password_hash guardará la clave encriptada, ¡jamás guardes contraseñas en texto plano!
    rol ENUM('estudiante', 'profesor') DEFAULT 'estudiante',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Categorías de Noticias (Ej: Front-end, Back-end)
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

-- Tabla de Noticias
CREATE TABLE IF NOT EXISTS noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    contenido TEXT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    categoria_id INT,
    autor_id INT,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL,
    FOREIGN KEY (autor_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- INSERCIÓN DE DATOS INICIALES DIDÁCTICOS --

-- Insertar Categorías
INSERT INTO categorias (nombre) VALUES ('Noticias de front-end'), ('Noticias de back-end'), ('Noticias del instructor');

-- Insertar un usuario Profesor para poder loguearnos 
-- IMPORTANTE: La contraseña es "admin123", y aquí insertamos el Hash seguro generado por password_hash de PHP.
INSERT INTO usuarios (nombre_usuario, password_hash, rol) VALUES 
('victor', '$2y$10$tZ27M.pQ7y1hHq2l6m7.c.l2Pq.V5o.w.3v0lB1/o.5Vn2rD4F3uC', 'profesor');

-- Insertar algunas noticias de prueba para que se vean inicialmente en el index.php
INSERT INTO noticias (titulo, contenido, categoria_id, autor_id) VALUES 
('Lanzamiento de HTML6', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent convallis, tellus id.', 1, 1),
('Dominando CSS Grid vs Flexbox', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. En este artículo detallamos sus diferencias.', 1, 1),
('PHP 8 Revoluciona', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. El lenguaje del elefante cada vez más rápido.', 2, 1),
('Nuevo Curso Disponible', 'Lorem ipsum dolor sit amet. Más cursos de Full Stack en la plataforma.', 3, 1);
