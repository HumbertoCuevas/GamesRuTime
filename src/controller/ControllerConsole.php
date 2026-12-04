<?php
class ControllerConsole extends Controller {
    private static ?ControllerConsole $instance = null;
    public static function getInstance(): self {
        if (self::$instance===null) self::$instance=new self();
        return self::$instance;
    }
    public function __construct() { $this->repository=new RepositoryConsole(); }
    protected function validate(object $object): bool {
        if ($object->getId()<0) throw new Exception('ID no valido');
        if (trim($object->getName())==='') throw new Exception('Proporciona el nombre de la consola');
        if ($object->getReleaseYear()<1970 || $object->getReleaseYear()>2030) throw new Exception('Ano de lanzamiento no valido');
        if (trim($object->getGeneration())==='') throw new Exception('Proporciona la generacion');
        if (trim($object->getDescription())==='') throw new Exception('Proporciona una descripcion');
        if ($object->getPrice()<0) throw new Exception('El precio no puede ser negativo');
        return true;
    }
    public function main(): void {
        $base = $GLOBALS['base'] ?? '';
        $listConsole=[]; $errors=[];
        try { $listConsole=$this->getRepository()->getAll(); }
        catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/console/mainConsoleView.php';
    }
    public function new(): void {
        $base = $GLOBALS['base'] ?? '';
        $titleDlg='Agregar nueva consola SEGA'; $objConsole=new Console(); $errors=[];
        try {
            if ($_SERVER['REQUEST_METHOD']==='POST') {
                $objConsole->setId((int)($_POST['id']??0));
                $objConsole->setName(trim((string)($_POST['name']??'')));
                $objConsole->setReleaseYear((int)($_POST['release_year']??1990));
                $objConsole->setGeneration(trim((string)($_POST['generation']??'')));
                $objConsole->setDescription(trim((string)($_POST['description']??'')));
                $price=filter_var($_POST['price']??null,FILTER_VALIDATE_FLOAT);
                if ($price===false) throw new Exception('Indica un precio numerico valido');
                $objConsole->setPrice((float)$price);
                $this->save($objConsole);
                SimpleLogger::getInstance()->info('Consola guardada', ['name'=>$objConsole->getName()]);
                header('Location: '.$base.'/consolas/main'); exit;
            }
        } catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/console/dataConsoleView.php';
    }
    public function edit(): void {
        $base = $GLOBALS['base'] ?? '';
        $titleDlg='Editar consola SEGA'; $objConsole=new Console(); $errors=[];
        try {
            if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: '.$base.'/consolas/main'); exit; }
            $objConsole=$this->getRepository()->getById((int)($_POST['id']??0));
            if ($objConsole===null) { $objConsole=new Console(); throw new Exception('Consola no encontrada'); }
        } catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/console/dataConsoleView.php';
    }
    public function delete(): void {
        $base = $GLOBALS['base'] ?? '';
        try {
            if ($_SERVER['REQUEST_METHOD']==='POST') {
                $this->getRepository()->delete((int)($_POST['id']??0));
                SimpleLogger::getInstance()->info('Consola eliminada', ['id'=>(int)($_POST['id']??0)]);
            }
        } catch (Throwable $ex) { $_SESSION['flash_error']='No se pudo eliminar la consola'; }
        header('Location: '.$base.'/consolas/main'); exit;
    }
}
