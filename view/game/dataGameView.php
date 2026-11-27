<!-- Formulario: mismo flujo de la vista original dataDegreeView -->
<section id="oferta" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?= htmlspecialchars($titleDlg, ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="text-muted">Proporciona los datos del videojuego SEGA</p>
            <?php foreach ($errors as $error): ?><p class="text-danger fw-semibold"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
            <form method="post" action="<?= $base ?>/juegos/new">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id" value="<?= $objGame->getId() ?>">
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="text" id="name" name="name" class="form-control" maxlength="120" placeholder="Nombre del videojuego" value="<?= htmlspecialchars($objGame->getName(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="text" id="description" name="description" class="form-control" maxlength="500" placeholder="Descripcion del videojuego" value="<?= htmlspecialchars($objGame->getDescription(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="number" id="price" name="price" min="0" max="100000" step="0.01" class="form-control" placeholder="Precio en MXN" value="<?= htmlspecialchars((string)$objGame->getPrice(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6">
                    <?php
                    $imageOptions = ['angrybirds.webp'=>'Angry Birds','bayoneta.webp'=>'Bayonetta','migamitensei.jpe'=>'Shin Megami Tensei','persona5.jpe'=>'Persona 5','sonic.jpe'=>'Sonic','yakuza0.jpg'=>'Yakuza 0','sin-imagen.svg'=>'Generica'];
                    $currentImage = $objGame->getImage();
                    if ($currentImage === 'sonic.webp') {
                        $currentImage = 'sonic.jpe';
                    }
                    if (!isset($imageOptions[$currentImage])) {
                        $currentImage = 'sin-imagen.svg';
                    }
                    ?>
                    <select name="image" id="image" class="form-select" aria-label="Ilustracion del juego">
                        <?php foreach ($imageOptions as $file=>$label): ?>
                            <option value="<?= $file ?>" <?= $currentImage===$file ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div></div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-2"><input type="submit" class="btn btn-outline-primary" value="Guardar"></div>
                    <div class="col-md-2"><a href="<?= $base ?>/juegos/main" class="btn btn-outline-secondary">Cancelar</a></div>
                </div>
            </form>
        </div>
    </div>
</section>
