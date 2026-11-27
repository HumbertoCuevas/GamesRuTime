<!-- Catalogo de videojuegos: mismas tarjetas, filtro y botones que la vista Degree -->
<section id="oferta" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Catalogo de videojuegos SEGA</h2>
            <p class="text-muted">Explora juegos clasicos, sus detalles y precios de referencia</p>
            <div class="row justify-content-center mt-3">
                <div class="col-md-6"><input type="text" id="filter-carreras" class="form-control" placeholder="Filtrar videojuego (ej. Sonic)..." aria-label="Buscar videojuegos"></div>
                <?php if (($_SESSION['login'] ?? 0) === 1): ?>
                <div class="col-md-3"><a href="<?= $base ?>/juegos/new" class="btn btn-outline-primary btn-sm mt-2">Agregar nuevo videojuego</a></div>
                <?php endif; ?>
                <div class="col-md-12">
                    <?php foreach ($errors as $error): ?><p class="text-danger fw-semibold"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
                    <?php if (!empty($_SESSION['flash_error'])): ?><p class="text-danger fw-semibold"><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></p><?php unset($_SESSION['flash_error']); endif; ?>
                </div>
            </div>
        </div>
        <div class="row g-4" id="carreras-list">
            <?php foreach ($listGame as $game): ?>
                <div class="col-md-4 carrera-card" data-nombre="<?= htmlspecialchars(strtolower($game->getName()), ENT_QUOTES, 'UTF-8') ?>">
                    <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                        <div class="card-body p-4">
                            <?php
                            $image = $game->getImage();
                            if ($image === 'sonic.webp') {
                                $image = 'sonic.jpe';
                            }
                            if (!is_file(dirname(__DIR__, 2) . '/resources/imagenes/' . basename($image))) {
                                $image = 'sin-imagen.svg';
                            }
                            ?>
                            <img class="game-art mx-auto mb-3" loading="lazy" src="<?= $base ?>/resources/imagenes/<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>" alt="Ilustracion tematica de <?= htmlspecialchars($game->getName(), ENT_QUOTES, 'UTF-8') ?>">
                            <h3 class="h5 fw-bold mb-2"><?= htmlspecialchars($game->getName(), ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="text-muted small"><?= htmlspecialchars($game->getDescription(), ENT_QUOTES, 'UTF-8') ?></p>
                            <p class="fw-bold text-primary mb-2">$<?= number_format($game->getPrice(), 2) ?> MXN</p>
                            <div class="game-actions">
                                <button type="button" class="btn btn-outline-primary btn-sm mt-1 btn-carrera-info" data-carrera="<?= htmlspecialchars($game->getName(), ENT_QUOTES, 'UTF-8') ?>" data-description="<?= htmlspecialchars($game->getDescription(), ENT_QUOTES, 'UTF-8') ?>" data-price="<?= number_format($game->getPrice(), 2) ?>">Ver detalles</button>
                                <?php if (($_SESSION['login'] ?? 0) === 1): ?>
                                    <form method="post" action="<?= $base ?>/juegos/edit" class="d-inline-block">
                                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="id" value="<?= $game->getId() ?>">
                                        <button type="submit" class="btn btn-outline-warning btn-sm mt-1">Editar</button>
                                    </form>
                                    <form method="post" action="<?= $base ?>/juegos/delete" class="d-inline-block delete-form">
                                        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="id" value="<?= $game->getId() ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm mt-1">Eliminar</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (!$listGame && !$errors): ?><p class="text-center text-muted">No hay juegos registrados.</p><?php endif; ?>
        </div>
    </div>
</section>
