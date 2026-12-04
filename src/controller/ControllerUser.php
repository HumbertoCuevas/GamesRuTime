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
                    $objUser->setPassword($existing->getPassword());
                }
                $this->save($objUser);
                SimpleLogger::getInstance()->info('Usuario guardado', ['email'=>$objUser->getEmail()]);
                header('Location: '.$base.'/user/main'); exit;
            }
        } catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/user/dataUserView.php';
    }
    public function edit(): void {
        $base = $GLOBALS['base'] ?? '';
        $titleDlg='Editar usuario'; $objUser=new User(); $errors=[];
        try {
            if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: '.$base.'/user/main'); exit; }
            $objUser=$this->getRepository()->getById((int)($_POST['id']??0));
            if ($objUser===null) { $objUser=new User(); throw new Exception('Usuario no encontrado'); }
        } catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        require dirname(__DIR__,2).'/view/user/dataUserView.php';
    }
    public function delete(): void {
        $base = $GLOBALS['base'] ?? '';
        try {
            if ($_SERVER['REQUEST_METHOD']==='POST') {
                $id=(int)($_POST['id']??0);
                if ($id===(int)($_SESSION['userId']??0)) throw new Exception('No puedes borrar tu propia cuenta activa');
                $this->getRepository()->delete($id);
                SimpleLogger::getInstance()->info('Usuario eliminado', ['id'=>$id]);
            }
        } catch (Throwable $ex) { $_SESSION['flash_error']=$ex->getMessage(); }
        header('Location: '.$base.'/user/main'); exit;
    }
    public function login(): void {
        $base = $GLOBALS['base'] ?? '';
        $errors=[]; $email='';
        if (($_SESSION['login']??0)===1) { header('Location: '.$base.'/metricas'); exit; }
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            try {
                $email=trim((string)($_POST['email']??''));
                $user=$this->getRepository()->getByEmail($email);
                if ($user===null || !password_verify((string)($_POST['password']??''),$user->getPassword())) {
                    SimpleLogger::getInstance()->error('Login incorrecto', ['email'=>$email]);
                    throw new Exception('Credenciales incorrectas');
                }
                session_regenerate_id(true);
                $_SESSION['userName']=$user->getName();
                $_SESSION['userEmail']=$user->getEmail();
                $_SESSION['userId']=$user->getId();
                $_SESSION['login']=1;
                SimpleLogger::getInstance()->info('Inicio de sesion', ['email'=>$email]);
                header('Location: '.$base.'/metricas'); exit;
            } catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        }
        require dirname(__DIR__,2).'/view/user/loginUserView.php';
    }
    public function register(): void {
        $base = $GLOBALS['base'] ?? '';
        $errors=[]; $objUser=new User();
        if (($_SESSION['login']??0)===1) { header('Location: '.$base.'/metricas'); exit; }
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            try {
                $objUser->setName(trim((string)($_POST['name']??'')));
                $objUser->setPhone(trim((string)($_POST['phone']??'')));
                $objUser->setEmail(trim((string)($_POST['email']??'')));
                $plain=(string)($_POST['password']??'');
                $confirm=(string)($_POST['password_confirm']??'');
                if (strlen($plain)<8) throw new Exception('La contrasena debe tener al menos 8 caracteres');
                if ($plain!==$confirm) throw new Exception('Las contrasenas no coinciden');
                if ($this->getRepository()->getByEmail($objUser->getEmail())!==null) throw new Exception('Ese correo ya esta registrado');
                $objUser->setPassword(password_hash($plain, PASSWORD_DEFAULT));
                $this->save($objUser);
                SimpleLogger::getInstance()->info('Nuevo usuario registrado', ['email'=>$objUser->getEmail()]);
                $_SESSION['flash_success']='Cuenta creada correctamente. Ya puedes iniciar sesion.';
                header('Location: '.$base.'/user/login'); exit;
            } catch (Throwable $ex) { $errors[]=$ex->getMessage(); }
        }
        require dirname(__DIR__,2).'/view/user/registerUserView.php';
    }
    public function logout(): void {
        $base = $GLOBALS['base'] ?? '';
        if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: '.$base.'/'); exit; }
        SimpleLogger::getInstance()->info('Cierre de sesion', ['email'=>(string)($_SESSION['userEmail']??'')]);
        $_SESSION=[];
        if (ini_get('session.use_cookies')) {
            $params=session_get_cookie_params();
            setcookie(session_name(),'',time()-42000,$params['path'],$params['domain'],$params['secure'],$params['httponly']);
        }
        session_destroy();
        header('Location: '.$base.'/'); exit;
    }
}
