-- =============================================================
-- Archivo: database/02_datos_demo.sql
-- Proyecto: Sistema de Gestion de Citas Odontologicas - Grupo B (Construccion de Software)
-- Descripcion: Datos de demostracion: 3 pacientes, 2 odontologos y sus horarios de lunes a viernes (08:00-12:00 y 14:00-17:00).
-- =============================================================

-- Datos de demostración (sin usuarios: se crean con bin/crear_usuarios_demo.php)
SET NAMES utf8mb4;

INSERT INTO pacientes (identificacion, nombres, apellidos, telefono, correo) VALUES
('0912345678', 'María Fernanda', 'Pérez Loor',    '0991112233', 'maria.perez@example.com'),
('0923456789', 'Carlos Andrés',  'Mora Vera',     '0982223344', NULL),
('0934567890', 'Lucía',          'Zambrano Cedeño','0973334455', 'lucia.zambrano@example.com');

INSERT INTO odontologos (nombres, apellidos, especialidad) VALUES
('Ana Patricia', 'Gómez Castro', 'Odontología general'),
('Luis Alberto', 'Rivas Tigua',  'Ortodoncia');

-- Lunes a viernes: 08:00-12:00 y 14:00-17:00
INSERT INTO horarios (odontologo_id, dia_semana, hora_inicio, hora_fin)
SELECT o.id, d.dia, '08:00:00', '12:00:00'
FROM odontologos o JOIN (SELECT 1 dia UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5) d;

INSERT INTO horarios (odontologo_id, dia_semana, hora_inicio, hora_fin)
SELECT o.id, d.dia, '14:00:00', '17:00:00'
FROM odontologos o JOIN (SELECT 1 dia UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5) d;
