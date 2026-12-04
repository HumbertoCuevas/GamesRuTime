<section id="oferta" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?= htmlspecialchars($titleDlg, ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="text-muted">Proporciona los datos del estudio desarrollador</p>
            <?php foreach ($errors as $error): ?><p class="text-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
            <form method="post" action="<?= $base ?>/estudios/new">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id" value="<?= $objStudio->getId() ?>">
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Nombre del estudio" value="<?= htmlspecialchars($objStudio->getName(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="text" name="country" class="form-control" placeholder="Pais" value="<?= htmlspecialchars($objStudio->getCountry(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="number" name="founded_year" class="form-control" placeholder="Ano de fundacion" value="<?= $objStudio->getFoundedYear() ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="text" name="notable_game" class="form-control" placeholder="Titulo destacado" value="<?= htmlspecialchars($objStudio->getNotableGame(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-2"><input type="submit" class="btn btn-outline-primary" value="Guardar"></div>
                    <div class="col-md-2"><a href="<?= $base ?>/estudios/main" class="btn btn-outline-secondary">Cancelar</a></div>
                </div>
            </form>
        </div>
    </div>
</section>
