CREATE DATABASE IF NOT EXISTS sega_juegos
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'sega_admin'@'%' IDENTIFIED BY 'SegaStore#2026!Db';
GRANT ALL PRIVILEGES ON sega_juegos.* TO 'sega_admin'@'%';
FLUSH PRIVILEGES;

USE sega_juegos;

CREATE TABLE IF NOT EXISTS `user` (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(160) NOT NULL,
    password VARCHAR(255) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_user_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `game` (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    description VARCHAR(500) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    image VARCHAR(90) NOT NULL DEFAULT 'sin-imagen.svg',
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `console` (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    release_year INT UNSIGNED NOT NULL,
    generation VARCHAR(60) NOT NULL,
    description VARCHAR(400) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `studio` (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(120) NOT NULL,
    country VARCHAR(80) NOT NULL,
    founded_year INT UNSIGNED NOT NULL,
    notable_game VARCHAR(120) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_item` (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    customer_name VARCHAR(120) NOT NULL,
    customer_email VARCHAR(160) NOT NULL,
    game_title VARCHAR(140) NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    order_date DATE NOT NULL,
    status VARCHAR(40) NOT NULL DEFAULT 'Pendiente',
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `offer` (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(120) NOT NULL,
    description VARCHAR(400) NOT NULL,
    discount VARCHAR(60) NOT NULL,
    valid_until DATE NOT NULL,
    active TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Credenciales iniciales:
--   admin@sega.local / SegaAdmin2026!
--   staff@sega.local / SegaStaff2026!
INSERT INTO `user` (id, name, phone, email, password) VALUES
 (1, 'Administrador SEGA', '7770000000', 'admin@sega.local', '$2y$12$/itGDHhvrD1QVWoS69t09.OBGBlS2Xh..U3bBbmJG/sNHUyKgYyUS'),
 (2, 'Soporte SEGA', '7771112233', 'staff@sega.local', '$2y$12$Is4rO/JVB5Kc44PO0ElI6OE2cikwWNBaZPLPE.2d59uRwvC1au4.u')
ON DUPLICATE KEY UPDATE password=VALUES(password);

INSERT INTO `game` (id, name, description, price, image) VALUES
 (1, 'Angry Birds', 'Resuelve desafios de fisica lanzando aves para derribar estructuras.', 199.00, 'angrybirds.webp'),
 (2, 'Bayonetta', 'Accion y combates estilizados protagonizados por una bruja poderosa.', 499.00, 'bayoneta.webp'),
 (3, 'Shin Megami Tensei', 'RPG de fantasia y estrategia en un mundo postapocaliptico.', 599.00, 'migamitensei.jpe'),
 (4, 'Persona 5', 'RPG de rol y vida escolar con una banda de ladrones fantasma.', 699.00, 'persona5.jpe'),
 (5, 'Sonic', 'Aventura de plataformas protagonizada por el erizo azul.', 349.00, 'sonic.jpe'),
 (6, 'Yakuza 0', 'Drama criminal de accion ambientado en el Japon de los anos 80.', 599.00, 'yakuza0.jpg')
ON DUPLICATE KEY UPDATE id=id;

INSERT INTO `console` (id, name, release_year, generation, description, price) VALUES
 (1, 'SEGA Master System', 1985, '8 bits', 'Consola domestica clasica de tercera generacion.', 2499.00),
 (2, 'SEGA Mega Drive / Genesis', 1988, '16 bits', 'Consola iconica que impulso la franquicia Sonic the Hedgehog.', 3299.00),
 (3, 'SEGA Game Gear', 1990, 'Portatil 8 bits', 'Consola portatil con pantalla retroiluminada a color.', 2199.00),
 (4, 'SEGA Saturn', 1994, '32 bits', 'Sistema de quinta generacion destacado en juegos arcade 2D y 3D.', 4199.00),
 (5, 'SEGA Dreamcast', 1998, '128 bits', 'Primera consola en incorporar modem de serie para juego en linea.', 4899.00)
ON DUPLICATE KEY UPDATE id=id;

INSERT INTO `studio` (id, name, country, founded_year, notable_game) VALUES
 (1, 'Sonic Team', 'Japon', 1990, 'Sonic the Hedgehog'),
 (2, 'Ryu Ga Gotoku Studio', 'Japon', 2011, 'Yakuza 0'),
 (3, 'Atlus', 'Japon', 1986, 'Persona 5'),
 (4, 'PlatinumGames', 'Japon', 2006, 'Bayonetta'),
 (5, 'Rovio Entertainment', 'Finlandia', 2003, 'Angry Birds')
ON DUPLICATE KEY UPDATE id=id;

INSERT INTO `order_item` (id, customer_name, customer_email, game_title, quantity, total, order_date, status) VALUES
 (1, 'Leonardo Cortez', 'leonardo@upemor.edu.mx', 'Persona 5', 1, 699.00, '2026-12-04', 'Confirmado'),
 (2, 'Humberto Cuevas', 'humberto@upemor.edu.mx', 'Yakuza 0', 1, 599.00, '2026-12-04', 'Entregado'),
 (3, 'Bitia Delgado', 'bitia@upemor.edu.mx', 'Sonic', 2, 698.00, '2026-12-04', 'Pendiente')
ON DUPLICATE KEY UPDATE id=id;

INSERT INTO `offer` (id, title, description, discount, valid_until, active) VALUES
 (1, 'Semana Sonic', 'Descuento especial en titulos clasicos y modernos de plataformas.', '20% OFF', '2026-12-31', 1),
 (2, 'Paquete RPG Atlus', 'Descuento al llevar Persona 5 junto con Shin Megami Tensei.', '15% OFF', '2026-12-31', 1),
 (3, 'Promo Estudiantes UPEMOR', 'Beneficio especial en reservas dentro del catalogo retro.', '10% OFF', '2026-12-31', 1)
ON DUPLICATE KEY UPDATE id=id;

SELECT DATABASE() AS base_activa;
SELECT COUNT(*) AS usuarios FROM `user`;
SELECT COUNT(*) AS juegos FROM `game`;
SELECT COUNT(*) AS consolas FROM `console`;
SELECT COUNT(*) AS estudios FROM `studio`;
SELECT COUNT(*) AS pedidos FROM `order_item`;
SELECT COUNT(*) AS ofertas FROM `offer`;
