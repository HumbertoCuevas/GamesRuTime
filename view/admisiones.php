<!-- Banner hero: conserva la misma disposicion del proyecto original -->
<?php $isGuide = str_ends_with((string)parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/admisiones'); ?>
<section id="admisiones" class="hero-section text-white text-center py-5 position-relative overflow-hidden">
    <div class="container py-4 position-relative z-1">
        <div class="row justify-content-center">
            <div class="col-lg-8" id="institucion">
                <span class="badge bg-warning text-dark fs-6 mb-3 fw-bold px-3 py-2 rounded-pill"><?= $isGuide ? 'Guia de la tienda' : 'Videojuegos clasicos SEGA' ?></span>
                <h2 class="display-5 fw-bold mb-3 text-white"><?= $isGuide ? 'Como explorar nuestros videojuegos' : 'Descubre los juegos que marcaron una epoca' ?></h2>
                <p class="lead mb-4"><?= $isGuide ? 'Entra al catalogo, busca tu juego favorito y utiliza Ver detalles para consultar su descripcion y precio de referencia. Este proyecto de clase no procesa compras, pedidos ni pagos reales.' : 'Explora nuestro catalogo tematico de videojuegos SEGA, conoce sus detalles y precios de referencia. Una experiencia retro con acceso al panel administrativo.' ?></p>
                <a href="<?= $base ?>/juegos/main" class="btn btn-warning btn-lg fw-bold px-4 shadow">Explorar videojuegos <i class="fa-solid fa-arrow-right ms-1"></i></a>
                <div class="project-info small mt-4 pt-3 border-top border-light border-opacity-25">
                    <div><strong>Institucion:</strong> <?= htmlspecialchars($project['institucion'], ENT_QUOTES, 'UTF-8') ?></div>
                    <div><strong>Carrera:</strong> <?= htmlspecialchars($project['carrera'], ENT_QUOTES, 'UTF-8') ?></div>
                    <div><strong>Asignatura:</strong> <?= htmlspecialchars($project['asignatura'], ENT_QUOTES, 'UTF-8') ?></div>
                    <div><strong>Docente:</strong> <?= htmlspecialchars($project['docente'], ENT_QUOTES, 'UTF-8') ?></div>
                    <div><strong>Integrantes:</strong> <?= htmlspecialchars($project['integrantes'], ENT_QUOTES, 'UTF-8') ?></div>
                    <div class="mt-2"><strong>Repositorio GitHub:</strong>
                    <?php if (!empty($project['github']) && filter_var($project['github'], FILTER_VALIDATE_URL) && in_array(parse_url($project['github'], PHP_URL_HOST), ['github.com','www.github.com'], true)): ?>
                        <a class="link-light fw-semibold" href="<?= htmlspecialchars($project['github'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Ver repositorio publico</a>
                    <?php else: ?>
                        <span> PENDIENTE: agrega tu enlace real en config.php</span>
                    <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-bg-overlay"></div>
</section>
