-- =============================================================
-- Archivo: database/01_esquema.sql
-- Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
-- Descripcion: Esquema MySQL 8.4 (InnoDB, utf8mb4): tablas roles, usuarios, pacientes, odontologos, horarios, citas e historial_citas, con claves foraneas, indices y restricciones CHECK; inserta los tres roles base.
-- =============================================================

-- Sistema de Gestión de Citas Odontológicas
-- Esquema MySQL 8.4 (InnoDB, utf8mb4). Se ejecuta solo la primera vez que se crea el contenedor.
SET NAMES utf8mb4;
SET time_zone = '-05:00';

CREATE TABLE IF NOT EXISTS roles (
    id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(30)  NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_roles_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS usuarios (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    rol_id         INT UNSIGNED NOT NULL,
    nombre_usuario VARCHAR(50)  NOT NULL,
    clave_hash     VARCHAR(255) NOT NULL,
    activo         BOOLEAN      NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuarios_nombre (nombre_usuario),
    CONSTRAINT fk_usuarios_rol FOREIGN KEY (rol_id) REFERENCES roles (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS pacientes (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    identificacion VARCHAR(20)  NOT NULL,
    nombres        VARCHAR(80)  NOT NULL,
    apellidos      VARCHAR(80)  NOT NULL,
    telefono       VARCHAR(20)  NOT NULL,
    correo         VARCHAR(120) NULL,
    activo         BOOLEAN      NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    UNIQUE KEY uq_pacientes_identificacion (identificacion),
    KEY idx_pacientes_apellidos (apellidos)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS odontologos (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuario_id   INT UNSIGNED NULL,
    nombres      VARCHAR(80)  NOT NULL,
    apellidos    VARCHAR(80)  NOT NULL,
    especialidad VARCHAR(80)  NOT NULL,
    activo       BOOLEAN      NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    UNIQUE KEY uq_odontologos_usuario (usuario_id),
    CONSTRAINT fk_odontologos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS horarios (
    id            INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    odontologo_id INT UNSIGNED     NOT NULL,
    dia_semana    TINYINT UNSIGNED NOT NULL COMMENT '1 lunes ... 7 domingo',
    hora_inicio   TIME             NOT NULL,
    hora_fin      TIME             NOT NULL,
    PRIMARY KEY (id),
    KEY idx_horarios_odontologo (odontologo_id, dia_semana),
    CONSTRAINT fk_horarios_odontologo FOREIGN KEY (odontologo_id) REFERENCES odontologos (id),
    CONSTRAINT ck_horarios_dia  CHECK (dia_semana BETWEEN 1 AND 7),
    CONSTRAINT ck_horarios_hora CHECK (hora_fin > hora_inicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS citas (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    paciente_id   INT UNSIGNED NOT NULL,
    odontologo_id INT UNSIGNED NOT NULL,
    inicio        DATETIME     NOT NULL,
    fin           DATETIME     NOT NULL,
    estado        ENUM('programada','atendida','cancelada') NOT NULL DEFAULT 'programada',
    motivo        VARCHAR(255) NULL,
    creada_por    INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    KEY idx_citas_odontologo (odontologo_id, inicio),
    KEY idx_citas_paciente (paciente_id, inicio),
    CONSTRAINT fk_citas_paciente   FOREIGN KEY (paciente_id)   REFERENCES pacientes (id),
    CONSTRAINT fk_citas_odontologo FOREIGN KEY (odontologo_id) REFERENCES odontologos (id),
    CONSTRAINT fk_citas_creada_por FOREIGN KEY (creada_por)    REFERENCES usuarios (id),
    CONSTRAINT ck_citas_fin CHECK (fin > inicio)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS historial_citas (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    cita_id         INT UNSIGNED NOT NULL,
    usuario_id      INT UNSIGNED NOT NULL,
    accion          ENUM('creada','reprogramada','cancelada','atendida') NOT NULL,
    inicio_anterior DATETIME     NULL,
    detalle         VARCHAR(255) NULL,
    fecha           DATETIME     NOT NULL,
    PRIMARY KEY (id),
    KEY idx_historial_cita (cita_id),
    CONSTRAINT fk_historial_cita    FOREIGN KEY (cita_id)    REFERENCES citas (id),
    CONSTRAINT fk_historial_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Datos base obligatorios
INSERT INTO roles (nombre) VALUES ('administrador'), ('recepcionista'), ('odontologo');
