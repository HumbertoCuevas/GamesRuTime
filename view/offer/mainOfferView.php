<section id="oferta" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Ofertas SEGA</h2>
            <p class="text-muted">Seccion restringida bajo sesion para administrar promociones</p>
            <div class="row justify-content-center mt-3">
                <div class="col-md-6"><input type="text" id="filter-carreras" class="form-control" placeholder="Filtrar oferta..."></div>
                <div class="col-md-3"><a href="<?= $base ?>/ofertas/new" class="btn btn-outline-primary btn-sm mt-2">Agregar nueva oferta</a></div>
                <div class="col-md-12">
                    <?php foreach($errors as $error): ?><p class="text-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
                    <?php if (!empty($_SESSION['flash_error'])): ?><p class="text-danger"><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></p><?php unset($_SESSION['flash_error']); endif; ?>
                </div>
            </div>
        </div>
        <div class="row g-4" id="carreras-list">
            <?php foreach($listOffer as $of): ?>
            <div class="col-md-4 carrera-card" data-nombre="<?= htmlspecialchars(strtolower($of->getTitle().' '.$of->getDescription()), ENT_QUOTES, 'UTF-8') ?>">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center"><div class="card-body p-4">
                    <div class="bg-primary text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width:60px;height:60px;"><i class="fa-solid fa-tags fs-4"></i></div>
                    <h3 class="h5 fw-bold mb-1"><?= htmlspecialchars($of->getTitle(), ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="fw-bold text-primary mb-1"><?= htmlspecialchars($of->getDiscount(), ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="text-muted small mb-1"><?= htmlspecialchars($of->getDescription(), ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="text-muted small mb-2">Vigente hasta: <?= htmlspecialchars($of->getValidUntil(), ENT_QUOTES, 'UTF-8') ?> · <?= $of->getActive() ? 'Activa' : 'Inactiva' ?></p>
                    <div class="game-actions">
                        <form method="post" action="<?= $base ?>/ofertas/edit" class="d-inline-block"><input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'],ENT_QUOTES,'UTF-8') ?>"><input type="hidden" name="id" value="<?= $of->getId() ?>"><button class="btn btn-outline-warning btn-sm mt-1">Editar</button></form>
                        <form method="post" action="<?= $base ?>/ofertas/delete" class="d-inline-block delete-form"><input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'],ENT_QUOTES,'UTF-8') ?>"><input type="hidden" name="id" value="<?= $of->getId() ?>"><button class="btn btn-outline-danger btn-sm mt-1">Eliminar</button></form>
                    </div>
                </div></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
