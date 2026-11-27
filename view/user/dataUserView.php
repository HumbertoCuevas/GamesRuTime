<section id="oferta" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?= htmlspecialchars($titleDlg, ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="text-muted">Proporciona los datos del usuario</p>
            <?php foreach ($errors as $error): ?><p class="text-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
            <form method="post" action="<?= $base ?>/user/new">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id" value="<?= $objUser->getId() ?>">
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="text" id="name" name="name" class="form-control" maxlength="100" placeholder="Nombre completo" value="<?= htmlspecialchars($objUser->getName(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="tel" id="phone" name="phone" class="form-control" maxlength="30" placeholder="Telefono" value="<?= htmlspecialchars($objUser->getPhone(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="email" id="email" name="email" class="form-control" maxlength="160" placeholder="Correo electronico" value="<?= htmlspecialchars($objUser->getEmail(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <?php if ($objUser->getId()===0): ?>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="password" id="password" name="password" class="form-control" minlength="8" placeholder="Contrasena (8 caracteres o mas)" required></div></div>
                <?php else: ?><p class="text-muted small mt-3">Al editar se conserva la contrasena actual.</p><?php endif; ?>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-2"><input type="submit" class="btn btn-outline-primary" value="Guardar"></div>
                    <div class="col-md-2"><a href="<?= $base ?>/user/main" class="btn btn-outline-secondary">Cancelar</a></div>
                </div>
            </form>
        </div>
    </div>
</section>
