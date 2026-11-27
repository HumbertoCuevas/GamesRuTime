<!-- Tarjetas de usuarios: mismo estilo que la referencia -->
<section id="oferta" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Usuarios</h2>
            <p class="text-muted">Lista de usuarios del sistema</p>
            <div class="row justify-content-center mt-3">
                <div class="col-md-6"><input type="text" id="filter-carreras" class="form-control" placeholder="Filtrar por nombre..." aria-label="Filtrar usuarios"></div>
                <div class="col-md-3"><a href="<?= $base ?>/user/new" class="btn btn-outline-primary btn-sm mt-2">Agregar nuevo usuario</a></div>
                <div class="col-md-12">
                    <?php foreach($errors as $error): ?><p class="text-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
                    <?php if (!empty($_SESSION['flash_error'])): ?><p class="text-danger"><?= htmlspecialchars($_SESSION['flash_error'], ENT_QUOTES, 'UTF-8') ?></p><?php unset($_SESSION['flash_error']); endif; ?>
                </div>
            </div>
        </div>
        <div class="row g-4" id="carreras-list">
            <?php foreach($listUser as $user): ?>
            <div class="col-md-4 carrera-card" data-nombre="<?= htmlspecialchars(strtolower($user->getName()), ENT_QUOTES, 'UTF-8') ?>">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center"><div class="card-body p-4">
                    <div class="bg-primary text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width:60px;height:60px;"><i class="fa-solid fa-user fs-4"></i></div>
                    <h3 class="h5 fw-bold mb-2"><?= htmlspecialchars($user->getName(), ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="text-muted small mb-1"><?= htmlspecialchars($user->getEmail(), ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="text-muted small"><?= htmlspecialchars($user->getPhone(), ENT_QUOTES, 'UTF-8') ?></p>
                    <div class="game-actions">
                        <button type="button" class="btn btn-outline-primary btn-sm mt-1 btn-carrera-info" data-carrera="<?= htmlspecialchars($user->getName(),ENT_QUOTES,'UTF-8') ?>">Ver</button>
                        <form method="post" action="<?= $base ?>/user/edit" class="d-inline-block"><input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'],ENT_QUOTES,'UTF-8') ?>"><input type="hidden" name="id" value="<?= $user->getId() ?>"><button class="btn btn-outline-warning btn-sm mt-1">Editar</button></form>
                        <form method="post" action="<?= $base ?>/user/delete" class="d-inline-block delete-form"><input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'],ENT_QUOTES,'UTF-8') ?>"><input type="hidden" name="id" value="<?= $user->getId() ?>"><button class="btn btn-outline-danger btn-sm mt-1">Eliminar</button></form>
                    </div>
                </div></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
