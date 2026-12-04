<section id="oferta" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Pedidos y Reservas</h2>
            <p class="text-muted">Seccion restringida bajo sesion para administrar pedidos</p>
            <div class="row justify-content-center mt-3">
                <div class="col-md-6"><input type="text" id="filter-carreras" class="form-control" placeholder="Filtrar por cliente o juego..."></div>
                <div class="col-md-3"><a href="<?= $base ?>/pedidos/new" class="btn btn-outline-primary btn-sm mt-2">Agregar nuevo pedido</a></div>
                <div class="col-md-12">
                    <?php foreach($errors as $error): ?><p class="text-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
                    <?php if (!empty($_SESSION['flash_error'])): ?><p class="text-danger"><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></p><?php unset($_SESSION['flash_error']); endif; ?>
                </div>
            </div>
        </div>
        <div class="row g-4" id="carreras-list">
            <?php foreach($listOrder as $o): ?>
            <div class="col-md-4 carrera-card" data-nombre="<?= htmlspecialchars(strtolower($o->getCustomerName().' '.$o->getGameTitle()), ENT_QUOTES, 'UTF-8') ?>">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center"><div class="card-body p-4">
                    <div class="bg-primary text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width:60px;height:60px;"><i class="fa-solid fa-cart-shopping fs-4"></i></div>
                    <h3 class="h5 fw-bold mb-1"><?= htmlspecialchars($o->getGameTitle(), ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="text-muted small mb-1"><?= htmlspecialchars($o->getCustomerName(), ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($o->getCustomerEmail(), ENT_QUOTES, 'UTF-8') ?>)</p>
                    <p class="text-muted small mb-1">Cant: <?= $o->getQuantity() ?> · Fecha: <?= htmlspecialchars($o->getOrderDate(), ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="fw-bold text-primary mb-2">$<?= number_format($o->getTotal(), 2) ?> MXN · <span class="badge bg-secondary"><?= htmlspecialchars($o->getStatus(), ENT_QUOTES, 'UTF-8') ?></span></p>
                    <div class="game-actions">
                        <form method="post" action="<?= $base ?>/pedidos/edit" class="d-inline-block"><input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'],ENT_QUOTES,'UTF-8') ?>"><input type="hidden" name="id" value="<?= $o->getId() ?>"><button class="btn btn-outline-warning btn-sm mt-1">Editar</button></form>
                        <form method="post" action="<?= $base ?>/pedidos/delete" class="d-inline-block delete-form"><input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'],ENT_QUOTES,'UTF-8') ?>"><input type="hidden" name="id" value="<?= $o->getId() ?>"><button class="btn btn-outline-danger btn-sm mt-1">Eliminar</button></form>
                    </div>
                </div></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
