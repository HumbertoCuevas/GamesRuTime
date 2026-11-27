# SEGA Game Store - Desarrollo de Back-end (U3)

Adaptacion directa del ZIP `proyectoPHP_04`: misma estructura visual de encabezado, navegacion, hero, tarjetas de tres columnas, formularios, filtro y noticias. Se respeta el esquema de clases `FrontController`, controladores, entidades, repositorios y conexion PDO. Cambia el dominio de carreras a videojuegos SEGA y conserva las operaciones de CRUD y de usuarios.

**Importante:** este es un proyecto escolar tematico no oficial. **No hay carrito, cobro en linea, ni pagos**, porque esas funcionalidades NO estaban en el proyecto original y se pidio no agregar funciones. Los precios son datos ilustrativos, y las seis ilustraciones locales son arte nuevo inspirado en videojuegos retro, **no las portadas oficiales**.

## Instalacion rapida en XAMPP y DBeaver

1. Descomprime `SEGA_JUEGOS_MVC.zip` y copia la carpeta `SEGA_JUEGOS_MVC` directamente a `C:\xampp\htdocs\SEGA_JUEGOS_MVC`. Evita una carpeta duplicada dentro de otra.
2. Abre XAMPP y activa **Apache** y **MySQL** (MariaDB).
3. Abre **DBeaver**. Crea una conexion nueva: **MariaDB**, servidor **localhost** (o `127.0.0.1`), puerto **3306**, usuario **root**, contrasena vacia si tu XAMPP no tiene contrasena. Presiona **Test Connection**, descarga el driver si DBeaver lo pide y guarda.
4. En DBeaver abre `database/sega_juegos_DBeaver.sql` (o el SQL suelto) en el Editor SQL. Selecciona la conexion MariaDB activa y ejecuta **el script completo** con el boton *Execute SQL Script* o `Alt+X` (no solo Ctrl+Enter sobre una linea).
5. Confirma que se crearon `sega_juegos`, `game` y `user`. Debes ver 6 videojuegos y un administrador en los SELECT finales.
6. Revisa `src/persistence/MyConnection.php`: por defecto usa `127.0.0.1`, `root`, contrasena vacia, `sega_juegos`, puerto `3306`. Si tu conexion tiene otra clave o puerto, cambia esos valores. Necesitas habilitar `pdo_mysql` en PHP (incluido normalmente en XAMPP).
7. Abre `http://localhost/SEGA_JUEGOS_MVC/` en tu navegador. Entra a **Videojuegos** para mostrar los seis juegos.
8. Presiona **Iniciar sesion** y usa la cuenta de prueba indicada abajo. Al entrar veras **Panel** y **Usuarios**, y en Videojuegos veras **Agregar**, **Editar** y **Eliminar**.
9. Antes de entregar, edita `config.php` con institucion, carrera, asignatura, nombres del equipo y URL real de GitHub publico. Cambia la contrasena de prueba si publicas la web en Internet.

## Credenciales de prueba

- Correo: `admin@sega.local`
- Contrasena: `Sega2026!Demo`

No se guarda contrasena en texto plano en MariaDB; se almacena un hash hecho con `password_hash()`, validado al entrar con `password_verify()`.

## Pruebas manuales esenciales

| Que probar | Resultado esperado |
| --- | --- |
| Inicio / | Hero azul con datos de la portada digital y boton para ir al catalogo |
| Videojuegos /juegos/main | Seis juegos con imagen, nombre, descripcion y precio |
| Filtro | Las tarjetas se filtran al escribir parte del nombre |
| Ver detalles | Aparece alerta con nombre, descripcion y precio |
| Novedades /noticias | Dos notas y boton que agrega una nota mas |
| Como comprar /admisiones | Vista informativa estilo hero (sin pagos) |
| Panel /metricas SIN sesion | Redirige al formulario de login |
| Crear, editar o eliminar SIN sesion | Redirige al login |
| Login correcto | Redirige al Panel privado |
| Login incorrecto | Muestra error sin iniciar sesion |
| Agregar juego | Aparece en la lista y en MariaDB |
| Editar juego | Cambia el registro existente en MariaDB |
| Eliminar juego | Se elimina despues de confirmar |
| Usuarios | Crea, lista, actualiza y elimina usuarios, solo tras login |
| Salir | Destruye sesion y bloquea rutas privadas |

## Estructura del proyecto

```text
SEGA_JUEGOS_MVC/
  .htaccess                 <- rutas limpias y proteccion de archivos internos
  index.php                 <- acceso directo a public/index.php
  public/index.php          <- Front Controller principal
  config.php                <- datos editables de la portada digital
  src/
    FrontController.php     <- enrutamiento
    loader.php              <- carga de clases
    controller/             <- ControllerGame, ControllerUser, Controller
    persistence/
      MyConnection.php      <- PDO para MariaDB, prepare + execute
      entity/               <- Game y User
      repository/           <- Repository, RepositoryGame, RepositoryUser
    utils/SimpleLogger.php  <- registro de errores
  view/
    admisiones.php          <- portada y como comprar
    noticias.php            <- novedades
    metricas.php            <- Panel solo con sesion
    game/                   <- catalogo y formulario de juegos
    user/                   <- login, listado y formulario de usuarios
    static/                 <- header, navigator, footer
  resources/
    style.css               <- conserva los estilos del ZIP original con paleta SEGA
    main.js                 <- filtro, ver detalles y boton de novedades
    imagenes/               <- logo SVG + 6 ilustraciones WebP + imagen generica
  database/
    sega_juegos_DBeaver.sql <- MariaDB con tablas y datos de ejemplo
  docs/
    GUIA_INSTALACION.md     <- explicacion detallada
```

## Rutas y correspondencia con el proyecto original

| Original | Adaptacion | Acceso |
| --- | --- | --- |
| `/` y `/admisiones` | `/` y `/admisiones` (portada y como comprar) | Publico |
| `/noticias` | `/noticias` (novedades de juegos) | Publico |
| `/ofertaAcademica/main` | `/juegos/main` (catalogo) | Publico |
| `/ofertaAcademica/new` | `/juegos/new` (crear o guardar) | Privado |
| `/ofertaAcademica/edit` | `/juegos/edit` (cargar edicion) | Privado |
| `/ofertaAcademica/delete` | `/juegos/delete` (eliminar) | Privado |
| `/metricas` | `/metricas` (panel con indicadores) | Privado |
| `/user/main`, `/user/new`, `/user/edit`, `/user/delete` | Las mismas rutas, gestion de usuarios | Privado |
| `/user/login`, `/user/logout` | Las mismas rutas, login y cierre de sesion | Publico / sesion |

Las funciones `getAll`, `getById`, `save`, `delete`, `getByEmail`, `main`, `new`, `edit`, `delete`, `login`, `logout` conservan su finalidad. Correcciones necesarias: UPDATE en lugar de REPLACE, no mostrar hash en formularios, sesiones verificadas en rutas, token CSRF y redireccion antes de imprimir HTML.

## Git y GitHub publico

El ZIP contiene un repositorio `.git` con commits de la construccion. Abre una terminal en la carpeta y comprueba `git log --oneline`. Luego crea un repositorio vacio **publico** en tu GitHub (sin archivos README creados desde GitHub) y ejecuta:

```bash
git remote add origin https://github.com/TU_USUARIO/SEGA_JUEGOS_MVC.git
git branch -M main
git push -u origin main
```

Si ya existe `origin` utiliza `git remote set-url origin URL_REAL`. Verifica que la URL se abra sin iniciar sesion desde una ventana privada. Copia la URL correcta en la clave `github` de `config.php` y haz `git add config.php && git commit -m "docs: completar datos del equipo y enlace GitHub" && git push`.

## Notas tecnicas

- PHP 8 o superior, Apache con `mod_rewrite`, MariaDB y driver `pdo_mysql` de PHP.
- Bootstrap 5 y Font Awesome se sirven mediante CDN: **se necesita Internet para esos estilos e iconos**. Las imagenes, el CSS propio y el JavaScript se incluyen en local.
- Si Apache no aplica las URL limpias, habilita `mod_rewrite` y `AllowOverride All` en XAMPP; reinicia Apache.
- Se comprueba el token CSRF en formularios POST y la sesion en las rutas privadas.
- Cambiar el nombre de la carpeta no requiere modificar rutas fijas; se detectan automaticamente desde `SCRIPT_NAME`.
- El archivo `config.php` incluye los campos aun no proporcionados. No se inventaron integrantes, carrera, ni URL publica de GitHub.
