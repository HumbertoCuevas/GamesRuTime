<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
require_once dirname(__DIR__) . '/src/loader.php';
$project = require dirname(__DIR__) . '/config.php';

$dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
$dir = preg_replace('~/public$~i', '', $dir);
$base = ($dir === '/' || $dir === '.') ? '' : rtrim($dir, '/');

ob_start();
$frontController->getRoute();
$pageContent = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Juegos de SEGA 😁</title>
    <meta name="description" content="Catalogo tematico de videojuegos de SEGA, proyecto academico PHP MVC.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/resources/style.css">
</head>
<body>
    <?php require dirname(__DIR__) . '/view/static/header.php'; ?>
    <?php require dirname(__DIR__) . '/view/static/navigator.php'; ?>
    <main id="inicio"><?= $pageContent ?></main>
    <?php require dirname(__DIR__) . '/view/static/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= htmlspecialchars($base, ENT_QUOTES, 'UTF-8') ?>/resources/main.js"></script>
</body>
</html>
