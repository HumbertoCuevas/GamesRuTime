<?php
class FrontController {
    private string $prefix = '';
    public function __construct() {
        $dir=str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        $dir=preg_replace('~/public$~i','',$dir);
        $this->prefix = ($dir==='/' || $dir==='.') ? '' : rtrim($dir,'/');
    }
    public function getRoute(): void {
        $base = $GLOBALS['base'] ?? '';
        $project = $GLOBALS['project'] ?? [];
        $path=parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        if ($this->prefix !== '' && ($path===$this->prefix || str_starts_with($path, $this->prefix.'/'))) {
            $path=substr($path,strlen($this->prefix));
        }
        $route='/'.trim($path, '/');
        if (in_array($route,['/index.php','/public/index.php'], true)) $route='/';
        $auth = ($_SESSION['login'] ?? 0) === 1;
        // 3 secciones CRUD completas bajo autenticacion (Usuarios, Pedidos, Ofertas) + Panel + escrituras
        $locked = [
            '/metricas',
            '/juegos/new','/juegos/edit','/juegos/delete',
            '/consolas/new','/consolas/edit','/consolas/delete',
            '/estudios/new','/estudios/edit','/estudios/delete',
            '/pedidos/main','/pedidos/new','/pedidos/edit','/pedidos/delete',
            '/ofertas/main','/ofertas/new','/ofertas/edit','/ofertas/delete',
            '/user/main','/user/new','/user/edit','/user/delete',
        ];
        if (in_array($route,$locked,true) && !$auth) {
            SimpleLogger::getInstance()->info('Acceso bloqueado sin sesion', ['route'=>$route]);
            header('Location: '.$this->prefix.'/user/login',true,302);
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = (string)($_POST['_csrf'] ?? '');
            if ($csrf==='' || !hash_equals((string)($_SESSION['csrf'] ?? ''),$csrf)) {
                http_response_code(419);
                echo '<section class="container py-5"><div class="alert alert-danger">Solicitud no valida. Recarga la pagina e intenta de nuevo.</div></section>';
                return;
            }
        }
        switch ($route) {
            case '/': require dirname(__DIR__).'/view/admisiones.php'; break;
            case '/metricas': require dirname(__DIR__).'/view/metricas.php'; break;
            case '/admisiones': require dirname(__DIR__).'/view/admisiones.php'; break;
            case '/noticias': require dirname(__DIR__).'/view/noticias.php'; break;

            case '/juegos/main': ControllerGame::getInstance()->main(); break;
            case '/juegos/new': ControllerGame::getInstance()->new(); break;
            case '/juegos/edit': ControllerGame::getInstance()->edit(); break;
            case '/juegos/delete': ControllerGame::getInstance()->delete(); break;

            case '/consolas/main': ControllerConsole::getInstance()->main(); break;
            case '/consolas/new': ControllerConsole::getInstance()->new(); break;
            case '/consolas/edit': ControllerConsole::getInstance()->edit(); break;
            case '/consolas/delete': ControllerConsole::getInstance()->delete(); break;

            case '/estudios/main': ControllerStudio::getInstance()->main(); break;
            case '/estudios/new': ControllerStudio::getInstance()->new(); break;
            case '/estudios/edit': ControllerStudio::getInstance()->edit(); break;
            case '/estudios/delete': ControllerStudio::getInstance()->delete(); break;

            case '/pedidos/main': ControllerOrderItem::getInstance()->main(); break;
            case '/pedidos/new': ControllerOrderItem::getInstance()->new(); break;
            case '/pedidos/edit': ControllerOrderItem::getInstance()->edit(); break;
            case '/pedidos/delete': ControllerOrderItem::getInstance()->delete(); break;

            case '/ofertas/main': ControllerOffer::getInstance()->main(); break;
            case '/ofertas/new': ControllerOffer::getInstance()->new(); break;
            case '/ofertas/edit': ControllerOffer::getInstance()->edit(); break;
            case '/ofertas/delete': ControllerOffer::getInstance()->delete(); break;

            case '/user/main': ControllerUser::getInstance()->main(); break;
            case '/user/new': ControllerUser::getInstance()->new(); break;
            case '/user/edit': ControllerUser::getInstance()->edit(); break;
            case '/user/delete': ControllerUser::getInstance()->delete(); break;
            case '/user/login': ControllerUser::getInstance()->login(); break;
            case '/user/register': ControllerUser::getInstance()->register(); break;
            case '/user/logout': ControllerUser::getInstance()->logout(); break;

            default:
                http_response_code(404);
                echo '<section class="container py-5"><h2>Pagina no encontrada</h2><a href="'.htmlspecialchars($this->prefix,ENT_QUOTES,'UTF-8').'/">Volver al inicio</a></section>';
        }
    }
}
