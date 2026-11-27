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
        $locked = ['/metricas','/juegos/new','/juegos/edit','/juegos/delete','/user/main','/user/new','/user/edit','/user/delete'];
        if (in_array($route,$locked,true) && !$auth) {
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
            case '/user/main': ControllerUser::getInstance()->main(); break;
            case '/user/new': ControllerUser::getInstance()->new(); break;
            case '/user/edit': ControllerUser::getInstance()->edit(); break;
            case '/user/delete': ControllerUser::getInstance()->delete(); break;
            case '/user/login': ControllerUser::getInstance()->login(); break;
            case '/user/logout': ControllerUser::getInstance()->logout(); break;
            default:
                http_response_code(404);
                echo '<section class="container py-5"><h2>Pagina no encontrada</h2><a href="'.htmlspecialchars($this->prefix,ENT_QUOTES,'UTF-8').'/">Volver al inicio</a></section>';
        }
    }
}
