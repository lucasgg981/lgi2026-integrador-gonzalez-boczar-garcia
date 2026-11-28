-- Datos ficticios para una base de demostración recién creada con esquema.sql.
-- Alternativa a php scripts/sembrar_datos_demo.php. Importar una sola vez en una base vacía.

SET NAMES utf8mb4;
START TRANSACTION;

INSERT INTO eventos (id_evento, titulo, descripcion, lugar, fecha_evento, fecha_limite_inscripcion, cupo_maximo) VALUES
    (1, 'Introducción a Python', 'Curso inicial de programación con Python.', 'Aula 1', '2026-12-01 18:00:00', '2026-11-25 23:59:00', 25),
    (2, 'Taller de Robótica', 'Taller práctico de armado y programación de robots.', 'Laboratorio 2', '2026-12-10 14:00:00', '2026-12-05 23:59:00', 15),
    (3, 'Diseño Gráfico Digital', 'Introducción a las herramientas de diseño digital.', 'Aula 4', '2027-03-05 17:00:00', '2027-02-28 23:59:00', 30),
    (4, 'Charla de Ciberseguridad', 'Buenas prácticas para proteger cuentas y dispositivos.', 'Auditorio', '2027-04-15 19:00:00', '2027-04-10 23:59:00', 50);

INSERT INTO participantes (id_participante, nombre, apellido, email, telefono) VALUES
    (1, 'Ana', 'Pérez', 'ana.perez@example.com', '11 5555-1234'),
    (2, 'Bruno', 'Gómez', 'bruno.gomez@example.com', '11 5555-5678'),
    (3, 'Carla', 'Fernández', 'carla.fernandez@example.com', '11 5555-9012'),
    (4, 'Diego', 'López', 'diego.lopez@example.com', '11 4444-1122'),
    (5, 'Elena', 'Martínez', 'elena.martinez@example.com', '11 4444-3344'),
    (6, 'Facundo', 'Rossi', 'facundo.rossi@example.com', NULL);

INSERT INTO usuarios (id_usuario, nombre, apellido, email, clave_hash, rol, activo, version_sesion, id_participante) VALUES
    (1, 'Administrador', 'Demo', 'admin@eventos.local', '$2y$12$qGuFdt5x5Hpnt.fvHNEipu4kQgyNwEjlYN4taIySywg8sPXKJEmR2', 'administrador', 1, 1, NULL),
    (2, 'Empleado', 'Demo', 'empleado@eventos.local', '$2y$12$5RXnx/ARuJxf3zPhTBzOJOVfhOj7oIRdLfA6QQ1VS8hpXDWVtXKWW', 'empleado', 1, 1, NULL);

INSERT INTO inscripciones (id_inscripcion, id_participante, id_evento, id_usuario, fecha_inscripcion, estado) VALUES
    (1, 1, 1, 1, '2026-11-28 17:57:02', 'activa'),
    (2, 2, 1, 1, '2026-11-28 17:57:02', 'activa'),
    (3, 3, 2, 1, '2026-11-28 17:57:02', 'activa'),
    (4, 4, 1, 1, '2026-11-28 17:57:02', 'cancelada'),
    (5, 5, 3, 1, '2026-11-28 17:57:02', 'activa');

COMMIT;
