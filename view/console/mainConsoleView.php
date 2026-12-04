<section id="oferta" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Consolas SEGA</h2>
            <p class="text-muted">Catalogo de consolas clasicas de SEGA</p>
            <div class="row justify-content-center mt-3">
                <div class="col-md-6"><input type="text" id="filter-carreras" class="form-control" placeholder="Filtrar consola..."></div>
                <?php if (($_SESSION['login'] ?? 0) === 1): ?>
                <div class="col-md-3"><a href="<?= $base ?>/consolas/new" class="btn btn-outline-primary btn-sm mt-2">Agregar nueva consola</a></div>
                <?php endif; ?>
                <div class="col-md-12">
                    <?php foreach($errors as $error): ?><p class="text-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
                    <?php if (!empty($_SESSION['flash_error'])): ?><p class="text-danger"><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></p><?php unset($_SESSION['flash_error']); endif; ?>
                </div>
            </div>
        </div>
        <div class="row g-4" id="carreras-list">
            <?php foreach($listConsole as $c): ?>
            <div class="col-md-4 carrera-card" data-nombre="<?= htmlspecialchars(strtolower($c->getName().' '.$c->getGeneration()), ENT_QUOTES, 'UTF-8') ?>">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center"><div class="card-body p-4">
                    <div class="bg-primary text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width:60px;height:60px;"><i class="fa-solid fa-tv fs-4"></i></div>
                    <h3 class="h5 fw-bold mb-1"><?= htmlspecialchars($c->getName(), ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="text-muted small mb-1"><?= htmlspecialchars($c->getGeneration(), ENT_QUOTES, 'UTF-8') ?> · <?= $c->getReleaseYear() ?></p>
                    <p class="text-muted small"><?= htmlspecialchars($c->getDescription(), ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="fw-bold text-primary mb-2">$<?= number_format($c->getPrice(), 2) ?> MXN</p>
                    <div class="game-actions">
                        <button type="button" class="btn btn-outline-primary btn-sm mt-1 btn-carrera-info" data-carrera="<?= htmlspecialchars($c->getName(),ENT_QUOTES,'UTF-8') ?>" data-description="<?= htmlspecialchars($c->getDescription(),ENT_QUOTES,'UTF-8') ?>" data-price="<?= number_format($c->getPrice(),2) ?>">Ver detalles</button>
                        <?php if (($_SESSION['login'] ?? 0) === 1): ?>
                        <form method="post" action="<?= $base ?>/consolas/edit" class="d-inline-block"><input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'],ENT_QUOTES,'UTF-8') ?>"><input type="hidden" name="id" value="<?= $c->getId() ?>"><button class="btn btn-outline-warning btn-sm mt-1">Editar</button></form>
                        <form method="post" action="<?= $base ?>/consolas/delete" class="d-inline-block delete-form"><input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'],ENT_QUOTES,'UTF-8') ?>"><input type="hidden" name="id" value="<?= $c->getId() ?>"><button class="btn btn-outline-danger btn-sm mt-1">Eliminar</button></form>
                        <?php endif; ?>
                    </div>
                </div></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
