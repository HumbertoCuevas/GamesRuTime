// Misma interactividad del archivo original, adaptada a videojuegos.
document.addEventListener('DOMContentLoaded', () => {
    // 1. Filtro dinamico de tarjetas de juegos y usuarios.
    const filterInput = document.getElementById('filter-carreras');
    const cards = document.querySelectorAll('.carrera-card');
    if (filterInput) {
        filterInput.addEventListener('input', (e) => {
            const term = e.target.value.toLocaleLowerCase('es').trim();
            cards.forEach((card) => {
                const name = (card.getAttribute('data-nombre') || '').toLocaleLowerCase('es');
                card.style.display = name.includes(term) ? 'block' : 'none';
            });
        });
    }

    // 2. Botones Ver: mismo comportamiento de alerta que el ejemplo.
    document.querySelectorAll('.btn-carrera-info').forEach((button) => {
        button.addEventListener('click', () => {
            const title = button.getAttribute('data-carrera') || 'Elemento';
            const description = button.getAttribute('data-description') || '';
            const price = button.getAttribute('data-price') || '';
            alert(`${title}${description ? '\n' + description : ''}${price ? '\nPrecio de ejemplo: $' + price + ' MXN' : ''}`);
        });
    });

    // Confirmacion minima antes de eliminar, conservando el mismo formulario CRUD.
    document.querySelectorAll('.delete-form').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!confirm('Deseas eliminar este registro?')) e.preventDefault();
        });
    });

    // 3. Novedades adicionales: un unico articulo nuevo, como en el original.
    const button = document.getElementById('btn-toggle-noticias');
    const container = document.getElementById('contenedor-noticias');
    if (button && container) {
        button.addEventListener('click', () => {
            const article = document.createElement('div');
            article.className = 'col-lg-12 mt-3';
            article.innerHTML = `<article class="card shadow-sm border-0 bg-light"><div class="card-body p-3"><span class="badge bg-secondary mb-1">Coleccion</span><h3 class="h6 fw-bold mb-1">Los juegos de carreras en SEGA</h3><p class="small text-muted mb-0">OutRun es uno de los referentes de la experiencia arcade de conduccion.</p></div></article>`;
            container.appendChild(article);
            button.disabled = true;
            button.innerText = 'No hay mas novedades por mostrar';
        });
    }
});
