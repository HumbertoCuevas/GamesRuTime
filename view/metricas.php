<!-- Metricas: mantiene 3 columnas e iconos como el original; acceso solo con sesion -->
<?php
try { $gameCount=count((new RepositoryGame())->getAll()); $userCount=count((new RepositoryUser())->getAll()); }
catch (Throwable $ex) { $gameCount='-'; $userCount='-'; }
?>
<section class="bg-light py-5 border-bottom">
    <div class="container">
        <div class="text-center mb-4"><h2 class="h3 fw-bold text-dark mb-1">Panel de administracion</h2><p class="text-muted mb-0">Esta seccion solo se muestra despues de iniciar sesion.</p></div>
        <div class="row text-center" id="metrics-container">
            <div class="col-md-4 mb-4 mb-md-0"><i class="fa-solid fa-gamepad text-primary fs-3 mb-1"></i><h3 class="h5 mb-0" id="counter-estudiantes"><?= htmlspecialchars((string)$gameCount, ENT_QUOTES, 'UTF-8') ?></h3><small class="text-muted d-block mb-2">Videojuegos registrados</small><a class="btn btn-outline-primary btn-sm" href="<?= $base ?>/juegos/main">Administrar juegos</a></div>
            <div class="col-md-4 mb-4 mb-md-0"><i class="fa-solid fa-users text-primary fs-3 mb-1"></i><h3 class="h5 mb-0" id="counter-programas"><?= htmlspecialchars((string)$userCount, ENT_QUOTES, 'UTF-8') ?></h3><small class="text-muted d-block mb-2">Usuarios del sistema</small><a class="btn btn-outline-primary btn-sm" href="<?= $base ?>/user/main">Administrar usuarios</a></div>
            <div class="col-md-4"><i class="fa-solid fa-shield-halved text-primary fs-3 mb-1"></i><h3 class="h5 mb-0">Privado</h3><small class="text-muted">Acceso con sesion validada</small></div>
        </div>
    </div>
</section>
