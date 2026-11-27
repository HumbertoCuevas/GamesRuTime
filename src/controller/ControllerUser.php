<?php
class ControllerUser extends Controller {
    private static ?ControllerUser $instance = null;
    public static function getInstance(): self {
        if (self::$instance===null) self::$instance=new self();
        return self::$instance;
    }
    public function __construct() { $this->repository=new RepositoryUser(); }
    protected function validate(object $object): bool {
        if ($object->getId()<0) throw new Exception('ID no valido');
        if (trim($object->getName())==='') throw new Exception('Proporciona un nombre');
        if (trim($object->getPhone())==='') throw new Exception('Proporciona un telefono');
        if (!filter_var($object->getEmail(), FILTER_VALIDATE_EMAIL)) throw new Exception('Correo electronico no valido');
        if ($object->getPassword()==='') throw new Exception('Proporciona una contrasena');
        return true;
    }
    public function main(): void {
        $base = $GLOBALS['base'] ?? '';
        $listUser=[]; $errors=[];
        try { $listUser=$this->getRepository()->getAll(); }
        catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/user/mainUserView.php';
    }
    public function new(): void {
        $base = $GLOBALS['base'] ?? '';
        $titleDlg='Agregar usuario'; $objUser=new User(); $errors=[];
        try {
            if ($_SERVER['REQUEST_METHOD']==='POST') {
                $id=(int)($_POST['id']??0); $objUser->setId($id);
                $objUser->setName(trim((string)($_POST['name']??'')));
                $objUser->setPhone(trim((string)($_POST['phone']??'')));
                $objUser->setEmail(trim((string)($_POST['email']??'')));
                if ($id===0) {
                    $plain=(string)($_POST['password']??'');
                    if (strlen($plain)<8) throw new Exception('La contrasena debe tener al menos 8 caracteres');
                    $objUser->setPassword(password_hash($plain, PASSWORD_DEFAULT));
                } else {
                    $existing=$this->getRepository()->getById($id);
                    if ($existing===null) throw new Exception('Usuario no encontrado');
                    // En edicion se conserva el hash; no se muestra en el formulario.
                    $objUser->setPassword($existing->getPassword());
                }
                $this->save($objUser);
                header('Location: ../user/main'); exit;
            }
        } catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/user/dataUserView.php';
    }
    public function edit(): void {
        $base = $GLOBALS['base'] ?? '';
        $titleDlg='Editar usuario'; $objUser=new User(); $errors=[];
        try {
            if ($_SERVER['REQUEST_METHOD']!=='POST') {header('Location: ../user/main');exit;}
            $objUser=$this->getRepository()->getById((int)($_POST['id']??0));
            if ($objUser===null) { $objUser=new User(); throw new Exception('Usuario no encontrado'); }
        } catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/user/dataUserView.php';
    }
    public function delete(): void {
        try {
            if ($_SERVER['REQUEST_METHOD']==='POST') {
                $id=(int)($_POST['id']??0);
                if ($id===(int)($_SESSION['userId']??0)) throw new Exception('No puedes borrar tu propia cuenta activa');
                $this->getRepository()->delete($id);
            }
        } catch (Throwable $ex) { $_SESSION['flash_error']=$ex->getMessage(); }
        header('Location: ../user/main'); exit;
    }
    public function login(): void {
        $base = $GLOBALS['base'] ?? '';
        $errors=[]; $email='';
        if (($_SESSION['login']??0)===1) { header('Location: ../metricas'); exit; }
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            try {
                $email=trim((string)($_POST['email']??''));
                $user=$this->getRepository()->getByEmail($email);
                if ($user===null || !password_verify((string)($_POST['password']??''),$user->getPassword())) {
                    throw new Exception('Credenciales incorrectas');
                }
                session_regenerate_id(true);
                $_SESSION['userName']=$user->getName();
                $_SESSION['userEmail']=$user->getEmail();
                $_SESSION['userId']=$user->getId();
                $_SESSION['login']=1;
                header('Location: ../metricas'); exit;
            } catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        }
        require dirname(__DIR__,2).'/view/user/loginUserView.php';
    }
    public function logout(): void {
        if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: ../'); exit; }
        $_SESSION=[];
        if (ini_get('session.use_cookies')) {
            $params=session_get_cookie_params();
            setcookie(session_name(),'',time()-42000,$params['path'],$params['domain'],$params['secure'],$params['httponly']);
        }
        session_destroy();
        header('Location: ../'); exit;
    }
}
