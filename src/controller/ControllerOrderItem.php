<?php
class ControllerOrderItem extends Controller {
    private static ?ControllerOrderItem $instance = null;
    public static function getInstance(): self {
        if (self::$instance===null) self::$instance=new self();
        return self::$instance;
    }
    public function __construct() { $this->repository=new RepositoryOrderItem(); }
    protected function validate(object $object): bool {
        if ($object->getId()<0) throw new Exception('ID no valido');
        if (trim($object->getCustomerName())==='') throw new Exception('Proporciona el nombre del cliente');
        if (!filter_var($object->getCustomerEmail(), FILTER_VALIDATE_EMAIL)) throw new Exception('Correo del cliente no valido');
        if (trim($object->getGameTitle())==='') throw new Exception('Proporciona el videojuego');
        if ($object->getQuantity()<1) throw new Exception('La cantidad debe ser al menos 1');
        if ($object->getTotal()<0) throw new Exception('El total no puede ser negativo');
        return true;
    }
    public function main(): void {
        $base = $GLOBALS['base'] ?? '';
        $listOrder=[]; $errors=[];
        try { $listOrder=$this->getRepository()->getAll(); }
        catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/order/mainOrderView.php';
    }
    public function new(): void {
        $base = $GLOBALS['base'] ?? '';
        $titleDlg='Agregar nuevo pedido'; $objOrder=new OrderItem();
        $objOrder->setOrderDate(date('Y-m-d'));
        $errors=[];
        try {
            if ($_SERVER['REQUEST_METHOD']==='POST') {
                $objOrder->setId((int)($_POST['id']??0));
                $objOrder->setCustomerName(trim((string)($_POST['customer_name']??'')));
                $objOrder->setCustomerEmail(trim((string)($_POST['customer_email']??'')));
                $objOrder->setGameTitle(trim((string)($_POST['game_title']??'')));
                $objOrder->setQuantity((int)($_POST['quantity']??1));
                $total=filter_var($_POST['total']??null,FILTER_VALIDATE_FLOAT);
                if ($total===false) throw new Exception('Total numerico no valido');
                $objOrder->setTotal((float)$total);
                $objOrder->setOrderDate(trim((string)($_POST['order_date']??date('Y-m-d'))));
                $objOrder->setStatus(trim((string)($_POST['status']??'Pendiente')));
                $this->save($objOrder);
                SimpleLogger::getInstance()->info('Pedido guardado', ['juego'=>$objOrder->getGameTitle()]);
                header('Location: '.$base.'/pedidos/main'); exit;
            }
        } catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/order/dataOrderView.php';
    }
    public function edit(): void {
        $base = $GLOBALS['base'] ?? '';
        $titleDlg='Editar pedido'; $objOrder=new OrderItem(); $errors=[];
        try {
            if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: '.$base.'/pedidos/main'); exit; }
            $objOrder=$this->getRepository()->getById((int)($_POST['id']??0));
            if ($objOrder===null) { $objOrder=new OrderItem(); throw new Exception('Pedido no encontrado'); }
        } catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/order/dataOrderView.php';
    }
    public function delete(): void {
        $base = $GLOBALS['base'] ?? '';
        try {
            if ($_SERVER['REQUEST_METHOD']==='POST') {
                $this->getRepository()->delete((int)($_POST['id']??0));
                SimpleLogger::getInstance()->info('Pedido eliminado', ['id'=>(int)($_POST['id']??0)]);
            }
        } catch (Throwable $ex) { $_SESSION['flash_error']='No se pudo eliminar el pedido'; }
        header('Location: '.$base.'/pedidos/main'); exit;
    }
}
