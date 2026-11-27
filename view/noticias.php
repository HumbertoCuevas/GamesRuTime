<!-- Noticias y actualidad: mismos 2 articulos y boton de ver mas -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 gap-3">
            <div><h2 class="h3 fw-bold text-dark mb-1">Novedades del mundo SEGA</h2><p class="text-muted mb-0">Conoce historias de juegos clasicos de nuestro catalogo.</p></div>
            <button class="btn btn-outline-primary btn-sm" id="btn-toggle-noticias">Cargar mas novedades</button>
        </div>
        <div class="row g-4" id="contenedor-noticias">
            <div class="col-lg-8">
                <article class="card h-100 shadow-sm border-0 overflow-hidden">
                    <div class="card-body p-4">
                        <header class="mb-3">
                            <span class="badge bg-primary mb-2">Clasicos</span>
                            <h3 class="card-title h4 fw-bold"><a href="<?= $base ?>/juegos/main" class="text-decoration-none text-dark hover-primary">Sonic y la velocidad de los 16 bits</a></h3>
                            <p class="card-meta text-muted small mb-0">Publicado por: <span class="fw-semibold">SEGA Game Store</span> el <time datetime="2026-11-27">27 de noviembre de 2026</time></p>
                        </header>
                        <p class="card-text text-secondary">Los juegos de plataformas de Sonic son una parte esencial del legado de SEGA. Revisa nuestro catalogo para conocer distintas experiencias retro.</p>
                        <footer><a href="<?= $base ?>/juegos/main" class="btn btn-sm btn-link text-primary p-0 text-decoration-none fw-bold">Ver videojuegos <i class="fa-solid fa-chevron-right ms-1"></i></a></footer>
                    </div>
                </article>
            </div>
            <div class="col-lg-4">
                <article class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <header>
                            <span class="badge bg-success mb-2">Retro</span>
                            <h3 class="card-title h5 fw-bold"><a href="<?= $base ?>/juegos/main" class="text-decoration-none text-dark">La aventura sigue en Mega Drive</a></h3>
                            <p class="card-meta text-muted small mb-2"><time datetime="2026-11-27">27 de noviembre de 2026</time></p>
                        </header>
                        <p class="card-text text-secondary small">Accion, carreras y fantasia: explora nuestros titulos inspirados en el catalogo clasico de SEGA.</p>
                        <footer><a href="<?= $base ?>/juegos/main" class="btn btn-sm btn-link text-primary p-0 text-decoration-none fw-bold">Ver videojuegos <i class="fa-solid fa-chevron-right ms-1"></i></a></footer>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
