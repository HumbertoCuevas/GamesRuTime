<?php
class ControllerStudio extends Controller {
    private static ?ControllerStudio $instance = null;
    public static function getInstance(): self {
        if (self::$instance===null) self::$instance=new self();
        return self::$instance;
    }
    public function __construct() { $this->repository=new RepositoryStudio(); }
    protected function validate(object $object): bool {
        if ($object->getId()<0) throw new Exception('ID no valido');
        if (trim($object->getName())==='') throw new Exception('Proporciona el nombre del estudio');
        if (trim($object->getCountry())==='') throw new Exception('Proporciona el pais');
        if ($object->getFoundedYear()<1950 || $object->getFoundedYear()>2030) throw new Exception('Ano de fundacion no valido');
        if (trim($object->getNotableGame())==='') throw new Exception('Proporciona el juego destacado');
        return true;
    }
    public function main(): void {
        $base = $GLOBALS['base'] ?? '';
        $listStudio=[]; $errors=[];
        try { $listStudio=$this->getRepository()->getAll(); }
        catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/studio/mainStudioView.php';
    }
    public function new(): void {
        $base = $GLOBALS['base'] ?? '';
        $titleDlg='Agregar nuevo estudio'; $objStudio=new Studio(); $errors=[];
        try {
            if ($_SERVER['REQUEST_METHOD']==='POST') {
                $objStudio->setId((int)($_POST['id']??0));
                $objStudio->setName(trim((string)($_POST['name']??'')));
                $objStudio->setCountry(trim((string)($_POST['country']??'')));
                $objStudio->setFoundedYear((int)($_POST['founded_year']??1990));
                $objStudio->setNotableGame(trim((string)($_POST['notable_game']??'')));
                $this->save($objStudio);
                SimpleLogger::getInstance()->info('Estudio guardado', ['name'=>$objStudio->getName()]);
                header('Location: '.$base.'/estudios/main'); exit;
            }
        } catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/studio/dataStudioView.php';
    }
    public function edit(): void {
        $base = $GLOBALS['base'] ?? '';
        $titleDlg='Editar estudio desarrollador'; $objStudio=new Studio(); $errors=[];
        try {
            if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: '.$base.'/estudios/main'); exit; }
            $objStudio=$this->getRepository()->getById((int)($_POST['id']??0));
            if ($objStudio===null) { $objStudio=new Studio(); throw new Exception('Estudio no encontrado'); }
        } catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/studio/dataStudioView.php';
    }
    public function delete(): void {
        $base = $GLOBALS['base'] ?? '';
        try {
            if ($_SERVER['REQUEST_METHOD']==='POST') {
                $this->getRepository()->delete((int)($_POST['id']??0));
                SimpleLogger::getInstance()->info('Estudio eliminado', ['id'=>(int)($_POST['id']??0)]);
            }
        } catch (Throwable $ex) { $_SESSION['flash_error']='No se pudo eliminar el estudio'; }
        header('Location: '.$base.'/estudios/main'); exit;
    }
}
