<section id="oferta" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?= htmlspecialchars($titleDlg, ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="text-muted">Proporciona los datos del pedido</p>
            <?php foreach ($errors as $error): ?><p class="text-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
            <form method="post" action="<?= $base ?>/pedidos/new">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id" value="<?= $objOrder->getId() ?>">
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="text" name="customer_name" class="form-control" placeholder="Nombre del cliente" value="<?= htmlspecialchars($objOrder->getCustomerName(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="email" name="customer_email" class="form-control" placeholder="Correo del cliente" value="<?= htmlspecialchars($objOrder->getCustomerEmail(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="text" name="game_title" class="form-control" placeholder="Nombre del videojuego" value="<?= htmlspecialchars($objOrder->getGameTitle(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="number" name="quantity" min="1" class="form-control" placeholder="Cantidad" value="<?= $objOrder->getQuantity() ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="number" step="0.01" name="total" class="form-control" placeholder="Total en MXN" value="<?= $objOrder->getTotal() ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><input type="date" name="order_date" class="form-control" value="<?= htmlspecialchars($objOrder->getOrderDate(), ENT_QUOTES, 'UTF-8') ?>" required></div></div>
                <div class="row justify-content-center mt-3"><div class="col-md-6"><select name="status" class="form-select"><?php foreach (['Pendiente','Confirmado','Entregado','Cancelado'] as $st): ?><option value="<?= $st ?>" <?= $objOrder->getStatus()===$st?'selected':'' ?>><?= $st ?></option><?php endforeach; ?></select></div></div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-2"><input type="submit" class="btn btn-outline-primary" value="Guardar"></div>
                    <div class="col-md-2"><a href="<?= $base ?>/pedidos/main" class="btn btn-outline-secondary">Cancelar</a></div>
                </div>
            </form>
        </div>
    </div>
</section>
