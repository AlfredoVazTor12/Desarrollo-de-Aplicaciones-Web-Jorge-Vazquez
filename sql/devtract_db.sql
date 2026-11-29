-- ============================================================================
-- Base de Datos: DevTrack (Sistema de Gestión de Proyectos y Repositorios)
-- Motor: MySQL 8.0+ / MariaDB 10.4+
-- ============================================================================

-- Nota: En entornos locales (XAMPP/Laragon), puedes crear y seleccionar la BD:
-- CREATE DATABASE IF NOT EXISTS devtrack_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE devtrack_db;

-- 1. Tabla de Usuarios (Autenticación y Control de Acceso)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabla de Proyectos (Operaciones CRUD y Borrado Lógico)
CREATE TABLE IF NOT EXISTS proyectos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    email_lider VARCHAR(150) NOT NULL,
    tecnologia VARCHAR(50) NOT NULL,
    repo_publico TINYINT(1) NOT NULL DEFAULT 0,
    progreso INT NOT NULL DEFAULT 0,
    estado TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1 = Activo, 0 = Desactivado (Soft Delete)',
    usuario_id INT NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_proyectos_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Índices para optimizar consultas por estado y usuario
CREATE INDEX idx_proyectos_estado ON proyectos(estado);
CREATE INDEX idx_proyectos_usuario ON proyectos(usuario_id);
