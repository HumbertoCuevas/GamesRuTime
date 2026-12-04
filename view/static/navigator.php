<!-- Barra de navegacion: conserva el layout Bootstrap original del proyecto -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm" aria-label="Navegacion principal">
    <div class="container">
        <h2 class="visually-hidden">Navegacion principal</h2>
        <a class="navbar-brand d-lg-none fw-bold" href="<?= $base ?>/">SEGA</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegacion"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 justify-content-around fw-semibold">
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>/"><i class="fa-solid fa-house me-1"></i> Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>/juegos/main"><i class="fa-solid fa-gamepad me-1"></i> Videojuegos</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>/consolas/main"><i class="fa-solid fa-tv me-1"></i> Consolas</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>/estudios/main"><i class="fa-solid fa-building me-1"></i> Estudios</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>/noticias"><i class="fa-solid fa-newspaper me-1"></i> Novedades</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>/#contacto"><i class="fa-solid fa-envelope me-1"></i> Contacto</a></li>
                <?php if (($_SESSION['login'] ?? 0) === 1): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= $base ?>/pedidos/main"><i class="fa-solid fa-cart-shopping me-1"></i> Pedidos</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $base ?>/ofertas/main"><i class="fa-solid fa-tags me-1"></i> Ofertas</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $base ?>/metricas"><i class="fa-solid fa-chart-simple me-1"></i> Panel</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $base ?>/user/main"><i class="fa-solid fa-users me-1"></i> Usuarios</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
