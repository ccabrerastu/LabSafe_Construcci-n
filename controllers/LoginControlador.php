<?php
require_once 'vendor/autoload.php';
require_once 'model/usuarioModel.php';
require_once 'model/ReactivoModel.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
define('ENTORNO', 'desarrollo');

class LoginControlador {
    // Requerimiento Funcional 01 
    // Camila, 16/09/25
    // Método principal que carga la vista del formulario de inicio de sesión

    public function index() { // El primer método que se usa es index, para que cargue la vista del login
        // Incluye la vista donde el usuario ingresa sus credenciales
        require 'views/loginVista.php';
    }

    // Método que carga la vista para que el administrador ingrese un código de validación
    public function validarAdministradorCodigo() {
        // Incluye la vista para validar el código de administrador
        require 'views/validarAdministrador.php';
    }

     // Requerimiento Funcional 01 

    public function autenticar() {
        
        // Muestra la vista de inicio de sesión y la vista para validar el código del administrador.
        //Req. Funcional 01, Camila, 16/09/25
        session_start();
        $codigo_institucional = $_POST['codigo_institucional'] ?? '';
        $clave = $_POST['clave'] ?? '';
    
    // Validación de reCAPTCHA solo si no estás en entorno de desarrollo
    if (defined('ENTORNO') && ENTORNO !== 'desarrollo') {
        $recaptcha_response = $_POST['g-recaptcha-response'] ?? '';
        $recaptcha_secret = '6Ld-zKwrAAAAADiqpf5EI-E6FggvgXHqErV5yRkV';
        $remoteip = $_SERVER['REMOTE_ADDR'];

        $verify = file_get_contents(
            "https://www.google.com/recaptcha/api/siteverify?secret={$recaptcha_secret}&response={$recaptcha_response}&remoteip={$remoteip}"
        );
        $responseData = json_decode($verify);

        if (empty($recaptcha_response) || !$responseData->success) {
            $error = "Verificación CAPTCHA fallida.";
            require 'views/loginVista.php';
            return;
        }
    }
    
        if (!empty($codigo_institucional) && !empty($clave)) {
            $modelo = new UsuarioModel();
            $usuarioData = $modelo->verificarCredenciales($codigo_institucional, $clave);
    
            if ($usuarioData) {
                $_SESSION['codigo_institucional'] = $usuarioData['codigo_institucional'];
                $_SESSION['idRol'] = $usuarioData['idRol'];
                $_SESSION['idusuario'] = $usuarioData['idusuario'];
                $_SESSION['nombre_docente'] = $usuarioData['nombre'];
                $_SESSION['apellido_docente'] = $usuarioData['apellido'];
    
                if ($usuarioData['idRol'] == 1) { //Si es 
                    
                    header("Location:  index.php?c=Dashboard&a=index2");
                    exit;
                    
                } elseif ($usuarioData['idRol'] == 2) { // Si es administrador

                    $codigoVerificacion = substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz"), 0, 7);
                    $_SESSION['codigo_verificacion'] = $codigoVerificacion;
    
                    $correoDestino = $usuarioData['email_insitucional'];
                    $nombreUsuario = $usuarioData['nombre'] ?? 'Usuario';

                    $_SESSION['correo'] = $correoDestino;
                    $_SESSION['nombre'] = $nombreUsuario;
                
                    $modelo->guardarCodigoVerificacion($usuarioData['codigo_institucional'], $codigoVerificacion);
                    $asunto = "Código de verificación - LabSafe";
                    $mensaje = "Hola, tu código de verificación es: $codigoVerificacion";
    
                    
                    $mail = new PHPMailer(true);
    
                    try {
                        
                        $mail->isSMTP();
                        $mail->Host = 'smtp.gmail.com'; 
                        $mail->SMTPAuth = true;
                        $mail->Username = 'cabreritch@gmail.com'; 
                        $mail->Password = 'hxmv pxru dbhu otir'; 
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                        $mail->Port = 587; 
                        $mail->setFrom('cabreritch@gmail.com', 'LabSafe'); 
                        $mail->addAddress($correoDestino); 

                        $mail->isHTML(true);
                        $mail->Subject = $asunto;
                        $mail->Body    = $mensaje;
                        $mail->send();
                        header("Location:  index.php?c=Login&a=validarAdministradorCodigo");
                        exit;
                    } catch (Exception $e) {
                        $error = "Error al enviar el correo de verificación: {$mail->ErrorInfo}";
                        require 'views/loginVista.php';
                        return;
                    }
                } else {
                    $error = "Rol no reconocido";
                    require 'views/loginVista.php';
                    return;
                }
            } else {
                $error = "Credenciales inválidas";
                require 'views/loginVista.php';
            }
        } else {
            $error = "Por favor, complete todos los campos";
            require 'views/loginVista.php';
        }
    }
// Valida el código de verificación del administrador y redirige al dashboard si es correcto, o muestra error si no lo es.
//Req. Funcional 01, Camila, 16/09/25
    public function validarCodigo() {
        session_start();
    
        $codigo_institucional = $_SESSION['codigo_institucional'] ?? '';
        $codigo_ingresado = $_POST['codigo_verificacion'] ?? '';

        
        $modelo = new UsuarioModel();
        $usuarioData = $modelo->verificarCodigo($codigo_institucional, $codigo_ingresado);
        
        if ($usuarioData) {
            $dashboardModel = new ReactivoModel(); 
            $reactivos = $dashboardModel->obtenerReactivosCriticos(); 
                $_SESSION['reactivos'] = $reactivos; 
            
             header("Location: index.php?c=Dashboard&a=index");
            exit;  
        } else {
            
            $error = "Código de verificación incorrecto.";
            require 'views/validarAdministrador.php';
        }
    }
// Cierra la sesión del usuario eliminando datos y cookies, y redirige a la página de inicio de sesión.
//Req. Funcional 01, Camila, 08/08/25
    public function logout() {
        session_start();
        $_SESSION = array();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
        header("Location: index.php?c=Login&a=index");
        exit;
    }
}