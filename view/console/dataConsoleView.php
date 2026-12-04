<section id="oferta" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?= htmlspecialchars($titleDlg, ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="text-muted">Proporciona los datos de la consola SEGA</p>
            <?php foreach ($errors as $error): ?><p class="text-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
            <form method="post" action="<?= $base ?>/consolas/new">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id" value="<?= $objConsole->getId() ?>">
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Nombre de la consola" value="<?= htmlspecialchars($objConsole->getName(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="number" name="release_year" class="form-control" placeholder="Ano de lanzamiento" value="<?= $objConsole->getReleaseYear() ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="text" name="generation" class="form-control" placeholder="Generacion (ej. 16 bits)" value="<?= htmlspecialchars($objConsole->getGeneration(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="text" name="description" class="form-control" placeholder="Descripcion" value="<?= htmlspecialchars($objConsole->getDescription(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="number" step="0.01" name="price" class="form-control" placeholder="Precio en MXN" value="<?= $objConsole->getPrice() ?>" required></div></div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-2"><input type="submit" class="btn btn-outline-primary" value="Guardar"></div>
                    <div class="col-md-2"><a href="<?= $base ?>/consolas/main" class="btn btn-outline-secondary">Cancelar</a></div>
                </div>
            </form>
        </div>
    </div>
</section>
