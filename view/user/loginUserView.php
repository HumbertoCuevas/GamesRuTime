<section id="oferta" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Iniciar sesion</h2>
            <p class="text-muted">Ingresa tus credenciales para administrar los videojuegos, pedidos, ofertas y usuarios</p>
            <?php if (!empty($_SESSION['flash_success'])): ?><p class="text-success fw-semibold"><?= htmlspecialchars($_SESSION['flash_success'], ENT_QUOTES, 'UTF-8') ?></p><?php unset($_SESSION['flash_success']); endif; ?>
            <?php foreach($errors as $error): ?><p class="text-danger fw-semibold"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
            <form method="post" action="<?= $base ?>/user/login" id="login-form">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="email" id="email" name="email" class="form-control" placeholder="Correo electronico" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" autocomplete="username" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="password" id="password" name="password" class="form-control" placeholder="Contrasena" autocomplete="current-password" required></div></div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-2"><input type="submit" class="btn btn-outline-primary" value="Ingresar"></div>
                    <div class="col-md-2"><a href="<?= $base ?>/" class="btn btn-outline-secondary">Cancelar</a></div>
                </div>
                <p class="mt-3 small text-muted">No tienes cuenta? <a href="<?= $base ?>/user/register">Registrate aqui</a></p>
            </form>
        </div>
    </div>
</section>
