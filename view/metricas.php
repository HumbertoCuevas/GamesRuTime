<!-- Metricas: mismo estilo original del proyecto; acceso solo con sesion -->
<?php
try {
    $gameCount=count((new RepositoryGame())->getAll());
    $consoleCount=count((new RepositoryConsole())->getAll());
    $studioCount=count((new RepositoryStudio())->getAll());
    $orderCount=count((new RepositoryOrderItem())->getAll());
    $offerCount=count((new RepositoryOffer())->getAll());
    $userCount=count((new RepositoryUser())->getAll());
} catch (Throwable $ex) {
    $gameCount=$consoleCount=$studioCount=$orderCount=$offerCount=$userCount='-';
}
?>
<section class="bg-light py-5 border-bottom">
    <div class="container">
        <div class="text-center mb-4"><h2 class="h3 fw-bold text-dark mb-1">Panel de administracion</h2><p class="text-muted mb-0">Esta seccion solo se muestra despues de iniciar sesion.</p></div>
        <div class="row text-center g-4" id="metrics-container">
            <div class="col-md-4"><i class="fa-solid fa-gamepad text-primary fs-3 mb-1"></i><h3 class="h5 mb-0"><?= htmlspecialchars((string)$gameCount, ENT_QUOTES, 'UTF-8') ?></h3><small class="text-muted d-block mb-2">Videojuegos registrados</small><a class="btn btn-outline-primary btn-sm" href="<?= $base ?>/juegos/main">Administrar juegos</a></div>
            <div class="col-md-4"><i class="fa-solid fa-tv text-primary fs-3 mb-1"></i><h3 class="h5 mb-0"><?= htmlspecialchars((string)$consoleCount, ENT_QUOTES, 'UTF-8') ?></h3><small class="text-muted d-block mb-2">Consolas SEGA</small><a class="btn btn-outline-primary btn-sm" href="<?= $base ?>/consolas/main">Administrar consolas</a></div>
            <div class="col-md-4"><i class="fa-solid fa-building text-primary fs-3 mb-1"></i><h3 class="h5 mb-0"><?= htmlspecialchars((string)$studioCount, ENT_QUOTES, 'UTF-8') ?></h3><small class="text-muted d-block mb-2">Estudios desarrolladores</small><a class="btn btn-outline-primary btn-sm" href="<?= $base ?>/estudios/main">Administrar estudios</a></div>
            <div class="col-md-4"><i class="fa-solid fa-cart-shopping text-primary fs-3 mb-1"></i><h3 class="h5 mb-0"><?= htmlspecialchars((string)$orderCount, ENT_QUOTES, 'UTF-8') ?></h3><small class="text-muted d-block mb-2">Pedidos (Restringido)</small><a class="btn btn-outline-primary btn-sm" href="<?= $base ?>/pedidos/main">Administrar pedidos</a></div>
            <div class="col-md-4"><i class="fa-solid fa-tags text-primary fs-3 mb-1"></i><h3 class="h5 mb-0"><?= htmlspecialchars((string)$offerCount, ENT_QUOTES, 'UTF-8') ?></h3><small class="text-muted d-block mb-2">Ofertas (Restringido)</small><a class="btn btn-outline-primary btn-sm" href="<?= $base ?>/ofertas/main">Administrar ofertas</a></div>
            <div class="col-md-4"><i class="fa-solid fa-users text-primary fs-3 mb-1"></i><h3 class="h5 mb-0"><?= htmlspecialchars((string)$userCount, ENT_QUOTES, 'UTF-8') ?></h3><small class="text-muted d-block mb-2">Usuarios (Restringido)</small><a class="btn btn-outline-primary btn-sm" href="<?= $base ?>/user/main">Administrar usuarios</a></div>
        </div>
    </div>
</section>
