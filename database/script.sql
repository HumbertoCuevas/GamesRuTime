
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



INSERT INTO `game` (id, name, description, price, image) VALUES
 (1, 'Angry Birds', 'Resuelve desafios de fisica lanzando aves para derribar estructuras.', 199.00, 'angrybirds.webp'),
 (2, 'Bayonetta', 'Accion y combates estilizados protagonizados por una bruja poderosa.', 499.00, 'bayoneta.webp'),
 (3, 'Shin Megami Tensei', 'RPG de fantasia y estrategia en un mundo postapocaliptico.', 599.00, 'migamitensei.jpe'),
 (4, 'Persona 5', 'RPG de rol y vida escolar con una banda de ladrones fantasma.', 699.00, 'persona5.jpe'),
 (5, 'Sonic', 'Aventura de plataformas protagonizada por el erizo azul.', 349.00, 'sonic.jpe'),
 (6, 'Yakuza 0', 'Drama criminal de accion ambientado en el Japon de los anos 80.', 599.00, 'yakuza0.jpg')
ON DUPLICATE KEY UPDATE id=id;

UPDATE `game` SET name='Angry Birds', description='Resuelve desafios de fisica lanzando aves para derribar estructuras.', price=199.00, image='angrybirds.webp'
WHERE id=1 AND name='Sonic Mania' AND image='sonic.webp';
UPDATE `game` SET name='Bayonetta', description='Accion y combates estilizados protagonizados por una bruja poderosa.', price=499.00, image='bayoneta.webp'
WHERE id=2 AND name='Streets of Rage 2' AND image='streets.webp';
UPDATE `game` SET name='Shin Megami Tensei', description='RPG de fantasia y estrategia en un mundo postapocaliptico.', price=599.00, image='migamitensei.jpe'
WHERE id=3 AND name='Golden Axe' AND image='golden.webp';
UPDATE `game` SET name='Persona 5', description='RPG de rol y vida escolar con una banda de ladrones fantasma.', price=699.00, image='persona5.jpe'
WHERE id=4 AND name='OutRun' AND image='outrun.webp';
UPDATE `game` SET name='Sonic', description='Aventura de plataformas protagonizada por el erizo azul.', price=349.00, image='sonic.jpe'
WHERE id=5 AND name='Shinobi III' AND image='shinobi.webp';
UPDATE `game` SET name='Yakuza 0', description='Drama criminal de accion ambientado en el Japon de los anos 80.', price=599.00, image='yakuza0.jpg'
WHERE id=6 AND name='Space Harrier' AND image='space.webp';


INSERT INTO `user` (id, name, phone, email, password) VALUES
 (1, 'Administrador SEGA', '7770000000', 'admin@sega.local', '$2y$12$H.NkeN26u4S/zqOe9sHKnuQ4kbco88lZaHyXqmrJjAvu1prTjR6lK')
ON DUPLICATE KEY UPDATE id=id;

SELECT DATABASE() AS base_activa;
SELECT COUNT(*) AS total_juegos FROM `game`;
SELECT id, name, price, image FROM `game` ORDER BY id;
SELECT id, name, email FROM `user` ORDER BY id;