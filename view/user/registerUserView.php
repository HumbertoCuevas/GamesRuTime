<section id="oferta" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Registrar nuevo usuario</h2>
            <p class="text-muted">Crea una cuenta para acceder a las secciones protegidas</p>
            <?php foreach ($errors as $error): ?><p class="text-danger fw-semibold"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
            <form method="post" action="<?= $base ?>/user/register">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="text" name="name" class="form-control" maxlength="100" placeholder="Nombre completo" value="<?= htmlspecialchars($objUser->getName(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="tel" name="phone" class="form-control" maxlength="30" placeholder="Telefono" value="<?= htmlspecialchars($objUser->getPhone(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="email" name="email" class="form-control" maxlength="160" placeholder="Correo electronico" value="<?= htmlspecialchars($objUser->getEmail(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="password" name="password" class="form-control" minlength="8" placeholder="Contrasena (8 caracteres o mas)" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="password" name="password_confirm" class="form-control" minlength="8" placeholder="Confirmar contrasena" required></div></div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-2"><input type="submit" class="btn btn-outline-primary" value="Registrar"></div>
                    <div class="col-md-2"><a href="<?= $base ?>/user/login" class="btn btn-outline-secondary">Volver</a></div>
                </div>
            </form>
        </div>
    </div>
</section>
