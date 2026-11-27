-- SEGA GAME STORE - MariaDB / DBeaver / XAMPP
-- Proyecto academico. Todos los precios son datos de demostracion.
-- Ejecutar TODO este archivo en DBeaver, no una sola sentencia.
-- Crea dos tablas equivalentes a los dos repositorios del MVC: game y user.

CREATE DATABASE IF NOT EXISTS sega_juegos
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sega_juegos;

CREATE TABLE IF NOT EXISTS `game` (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    description VARCHAR(500) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    image VARCHAR(90) NOT NULL DEFAULT 'sin-imagen.svg',
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `user` (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(160) NOT NULL,
    password VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_user_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Cargar juegos una sola vez; si ya hay registros, no los duplicamos.
INSERT INTO `game` (id, name, description, price, image) VALUES
 (1, 'Sonic Mania', 'Plataformas retro con velocidad, anillos y niveles clasicos.', 349.00, 'sonic.webp'),
 (2, 'Streets of Rage 2', 'Accion cooperativa entre calles, combates y musica arcade.', 289.00, 'streets.webp'),
 (3, 'Golden Axe', 'Aventura de fantasia con heroes, magia y combates clasicos.', 279.00, 'golden.webp'),
 (4, 'OutRun', 'Carreras arcade con rutas abiertas y paisajes de carretera.', 249.00, 'outrun.webp'),
 (5, 'Shinobi III', 'Accion ninja con escenarios intensos y retos de precision.', 319.00, 'shinobi.webp'),
 (6, 'Space Harrier', 'Accion espacial de estilo arcade y enemigos fantasticos.', 269.00, 'space.webp')
ON DUPLICATE KEY UPDATE id=id;

-- Cuenta de PRUEBA para entrar al panel y ejecutar el CRUD.
-- Email: admin@sega.local
-- Contrasena: Sega2026!Demo
-- El valor guardado es un hash bcrypt generado mediante password_hash().
INSERT INTO `user` (id, name, phone, email, password) VALUES
 (1, 'Administrador SEGA', '7770000000', 'admin@sega.local', '$2y$12$H.NkeN26u4S/zqOe9sHKnuQ4kbco88lZaHyXqmrJjAvu1prTjR6lK')
ON DUPLICATE KEY UPDATE id=id;

-- Comprobaciones al final de la importacion.
SELECT DATABASE() AS base_activa;
SELECT COUNT(*) AS total_juegos FROM `game`;
SELECT id, name, price, image FROM `game` ORDER BY id;
SELECT id, name, email FROM `user` ORDER BY id;
