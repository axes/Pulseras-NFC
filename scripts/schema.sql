-- ============================================
-- Base de datos: Pulseras NFC (Prototipo)
-- Motor: MySQL / MariaDB
-- ============================================

CREATE DATABASE IF NOT EXISTS pulseras_nfc
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE pulseras_nfc;

-- --------------------------------------------
-- Tabla: fichas
-- --------------------------------------------
-- Representa la ficha del niño/a asociada
-- a una pulsera NFC o código QR
-- --------------------------------------------

CREATE TABLE fichas (
  id VARCHAR(64) NOT NULL COMMENT 'ID opaco no correlacionable (QR/NFC)',
  full_name VARCHAR(150) NOT NULL COMMENT 'Nombre completo del niño/a',
  birthdate DATE NULL COMMENT 'Fecha de nacimiento',
  emergency_phone VARCHAR(20) NOT NULL COMMENT 'Teléfono de emergencia',
  contact_name VARCHAR(150) NOT NULL COMMENT 'Persona de contacto',
  relationship VARCHAR(100) NULL COMMENT 'Parentesco del contacto',
  allergies TEXT NULL COMMENT 'Alergias conocidas',
  notes TEXT NULL COMMENT 'Observaciones médicas u otras',
  tutor_username VARCHAR(100) NOT NULL COMMENT 'Usuario tutor (hardcodeado)',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (id),
  INDEX idx_tutor (tutor_username)
) ENGINE=InnoDB;

-- --------------------------------------------
-- Tabla: visitas
-- --------------------------------------------
-- Registra accesos públicos a /user/{id}
-- --------------------------------------------

CREATE TABLE visitas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ficha_id VARCHAR(64) NOT NULL COMMENT 'Referencia a fichas.id',
  visited_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ip VARCHAR(45) NULL COMMENT 'IPv4 / IPv6',
  user_agent TEXT NULL COMMENT 'User Agent del navegador',
  referer TEXT NULL COMMENT 'Referer HTTP',
  is_mobile TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = móvil, 0 = desktop',

  CONSTRAINT fk_visitas_ficha
    FOREIGN KEY (ficha_id)
    REFERENCES fichas(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

-- --------------------------------------------
-- Tabla: pre_registros
-- --------------------------------------------
-- Registro de interesados en pulseras
-- (simulación, sin pagos reales)
-- --------------------------------------------

CREATE TABLE pre_registros (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(30) NULL,
  comuna VARCHAR(100) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
