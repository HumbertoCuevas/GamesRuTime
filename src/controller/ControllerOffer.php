<?php
class ControllerOffer extends Controller {
    private static ?ControllerOffer $instance = null;
    public static function getInstance(): self {
        if (self::$instance===null) self::$instance=new self();
        return self::$instance;
    }
    public function __construct() { $this->repository=new RepositoryOffer(); }
    protected function validate(object $object): bool {
        if ($object->getId()<0) throw new Exception('ID no valido');
        if (trim($object->getTitle())==='') throw new Exception('Proporciona el titulo de la oferta');
        if (trim($object->getDescription())==='') throw new Exception('Proporciona la descripcion');
        if (trim($object->getDiscount())==='') throw new Exception('Proporciona el descuento');
        if (trim($object->getValidUntil())==='') throw new Exception('Proporciona la vigencia');
        return true;
    }
    public function main(): void {
        $base = $GLOBALS['base'] ?? '';
        $listOffer=[]; $errors=[];
        try { $listOffer=$this->getRepository()->getAll(); }
        catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/offer/mainOfferView.php';
    }
    public function new(): void {
        $base = $GLOBALS['base'] ?? '';
        $titleDlg='Agregar nueva oferta'; $objOffer=new Offer();
        $objOffer->setValidUntil(date('Y-m-d', strtotime('+30 days')));
        $errors=[];
        try {
            if ($_SERVER['REQUEST_METHOD']==='POST') {
                $objOffer->setId((int)($_POST['id']??0));
                $objOffer->setTitle(trim((string)($_POST['title']??'')));
                $objOffer->setDescription(trim((string)($_POST['description']??'')));
                $objOffer->setDiscount(trim((string)($_POST['discount']??'')));
                $objOffer->setValidUntil(trim((string)($_POST['valid_until']??'')));
                $objOffer->setActive(isset($_POST['active']) ? 1 : 0);
                $this->save($objOffer);
                SimpleLogger::getInstance()->info('Oferta guardada', ['title'=>$objOffer->getTitle()]);
                header('Location: '.$base.'/ofertas/main'); exit;
            }
        } catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/offer/dataOfferView.php';
    }
    public function edit(): void {
        $base = $GLOBALS['base'] ?? '';
        $titleDlg='Editar oferta'; $objOffer=new Offer(); $errors=[];
        try {
            if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: '.$base.'/ofertas/main'); exit; }
            $objOffer=$this->getRepository()->getById((int)($_POST['id']??0));
            if ($objOffer===null) { $objOffer=new Offer(); throw new Exception('Oferta no encontrada'); }
        } catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/offer/dataOfferView.php';
    }
    public function delete(): void {
        $base = $GLOBALS['base'] ?? '';
        try {
            if ($_SERVER['REQUEST_METHOD']==='POST') {
                $this->getRepository()->delete((int)($_POST['id']??0));
                SimpleLogger::getInstance()->info('Oferta eliminada', ['id'=>(int)($_POST['id']??0)]);
            }
        } catch (Throwable $ex) { $_SESSION['flash_error']='No se pudo eliminar la oferta'; }
        header('Location: '.$base.'/ofertas/main'); exit;
    }
}
