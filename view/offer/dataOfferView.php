<section id="oferta" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?= htmlspecialchars($titleDlg, ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="text-muted">Proporciona los datos de la oferta</p>
            <?php foreach ($errors as $error): ?><p class="text-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
            <form method="post" action="<?= $base ?>/ofertas/new">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id" value="<?= $objOffer->getId() ?>">
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="text" name="title" class="form-control" placeholder="Titulo de la oferta" value="<?= htmlspecialchars($objOffer->getTitle(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="text" name="description" class="form-control" placeholder="Descripcion" value="<?= htmlspecialchars($objOffer->getDescription(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="text" name="discount" class="form-control" placeholder="Descuento (ej. 20% OFF)" value="<?= htmlspecialchars($objOffer->getDiscount(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="date" name="valid_until" class="form-control" value="<?= htmlspecialchars($objOffer->getValidUntil(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6 text-start"><div class="form-check"><input class="form-check-input" type="checkbox" id="active" name="active" value="1" <?= $objOffer->getActive()?'checked':'' ?>><label class="form-check-label" for="active">Oferta activa</label></div></div></div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-2"><input type="submit" class="btn btn-outline-primary" value="Guardar"></div>
                    <div class="col-md-2"><a href="<?= $base ?>/ofertas/main" class="btn btn-outline-secondary">Cancelar</a></div>
                </div>
            </form>
        </div>
    </div>
</section>
