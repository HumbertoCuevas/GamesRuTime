<?php
class ControllerGame extends Controller {
    private static ?ControllerGame $instance = null;
    public static function getInstance(): self {
        if (self::$instance === null) self::$instance=new self();
        return self::$instance;
    }
    public function __construct() { $this->repository=new RepositoryGame(); }
    protected function validate(object $object): bool {
        if ($object->getId() < 0) throw new Exception('ID no valido');
        if (trim($object->getName()) === '') throw new Exception('Proporciona el nombre del juego');
        if (trim($object->getDescription()) === '') throw new Exception('Proporciona una descripcion');
        if ($object->getPrice() < 0 || $object->getPrice() > 100000) throw new Exception('El precio debe estar entre 0 y 100000');
        if (!in_array($object->getImage(), ['angrybirds.webp','bayoneta.webp','migamitensei.jpe','persona5.jpe','sonic.jpe','yakuza0.jpg','sin-imagen.svg'], true)) throw new Exception('Selecciona una imagen del catalogo');
        return true;
    }
    public function main(): void {
        $base = $GLOBALS['base'] ?? '';
        $listGame=[]; $errors=[];
        try { $listGame=$this->getRepository()->getAll(); }
        catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/game/mainGameView.php';
    }
    public function new(): void {
        $base = $GLOBALS['base'] ?? '';
        $titleDlg='Agregar nuevo videojuego'; $objGame=new Game(); $errors=[];
        try {
            if ($_SERVER['REQUEST_METHOD']==='POST') {
                $objGame->setId((int)($_POST['id'] ?? 0));
                $objGame->setName(trim((string)($_POST['name'] ?? '')));
                $objGame->setDescription(trim((string)($_POST['description'] ?? '')));
                $price=filter_var($_POST['price'] ?? null,FILTER_VALIDATE_FLOAT);
                if ($price===false) throw new Exception('Indica un precio numerico valido');
                $objGame->setPrice((float)$price);
                $objGame->setImage((string)($_POST['image'] ?? 'sin-imagen.svg'));
                if ($objGame->getId()>0 && $this->getRepository()->getById($objGame->getId())===null) throw new Exception('El juego que intentas editar ya no existe');
                $this->save($objGame);
                header('Location: ../juegos/main'); exit;
            }
        } catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/game/dataGameView.php';
    }
    public function edit(): void {
        $base = $GLOBALS['base'] ?? '';
        $titleDlg='Editar informacion del videojuego'; $objGame=new Game(); $errors=[];
        try {
            if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: ../juegos/main'); exit; }
            $objGame=$this->getRepository()->getById((int)($_POST['id']??0));
            if ($objGame===null) { $objGame=new Game(); throw new Exception('Juego no encontrado'); }
        } catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/game/dataGameView.php';
    }
    public function delete(): void {
        try {
            if ($_SERVER['REQUEST_METHOD']==='POST') $this->getRepository()->delete((int)($_POST['id']??0));
        } catch (Throwable $ex) {
            SimpleLogger::getInstance()->error('No se pudo borrar juego',['error'=>$ex->getMessage()]);
            $_SESSION['flash_error']='No se pudo eliminar el juego';
        }
        header('Location: ../juegos/main'); exit;
    }
}
