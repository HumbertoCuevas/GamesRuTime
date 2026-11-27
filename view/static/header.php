<!-- Cabecera Principal: misma estructura del ejemplo original -->
<header class="bg-dark text-white py-3 border-bottom border-warning border-3">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <img src="<?= $base ?>/resources/imagenes/logo.svg" alt="Marca del proyecto SEGA Game Store" class="logo-img rounded bg-white p-1" style="height:55px;width:auto;">
            <h1 class="h4 mb-0 fw-bold text-light">SEGA Game Store</h1>
        </div>
        <nav aria-label="Acceso de usuarios">
            <ul class="nav">
                <?php if (($_SESSION['login'] ?? 0) !== 1): ?>
                    <li class="nav-item"><a href="<?= $base ?>/user/login" class="btn btn-sm btn-outline-warning ms-2"><i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar sesion</a></li>
                <?php else: ?>
                    <li class="nav-item">
                        <form method="post" action="<?= $base ?>/user/logout">
                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit" class="btn btn-sm btn-outline-warning ms-2"><i class="fa-solid fa-right-from-bracket me-1"></i><?= htmlspecialchars((string)$_SESSION['userName'], ENT_QUOTES, 'UTF-8') ?> | Salir</button>
                        </form>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
