<?php
namespace App\Controllers;    //Nombre específico por el namespace

use App\Models\User;    //llama la clase user
use App\Models\OtpCode; //llama a la clase otpcode
use App\Models\LoginAttemptIp; //llama a la clase loginAttempt
use App\Models\AuditLog;
use App\Services\OtpMailer;  // llama a la clase otpMailer


class AuthController  //Clase authcontroller y 5 clases privadas 
{
    private \PDO $db;  //La conexión a base de datos
    private User $userModel; //Objeto que habla con la tabla users de la db
    private OtpCode $otpModel; // Objeto que maneja códigos otp
    private AuditLog $auditModel; // Objeto para guardar registros de auditoria
    private LoginAttemptIp $ipAttemptsModel; //Maneja intentos fallidos por IP o si está bloqueada

    //Método    
    public function __construct()  
    {
        $this->db = getConnection(); //llama a la función que abre la conexión a la bd y la guarda aquí
        $this->userModel = new User($this->db);  //Cuando alguien entra al sistema, primero se "prepara 
        $this->otpModel = new OtpCode($this->db); //la caja de herramientas" (conexión BD + 4 ayudantes especializados).
        $this->auditModel = new AuditLog($this->db);
        $this->ipAttemptsModel = new LoginAttemptIp($this->db);
    }

    public function showRegister(): void  //Define un método llamado Showregistrer que es público
    {
        $this->renderView('register'); //Método que solo muestra el formulario de registro vacío
    }

    public function register(): void    //Define un método llamado register
    {
        $email = trim($_POST['email'] ?? '');  //Toma el valor que el usuario escribió en el campo email 
        $password = $_POST['password'] ?? '';  //Toma el valor que el usuario escribió en contraseña 

        if (!$email || !$password) { 
            $this->renderView('register', ['error' => 'Email y contraseña son obligatorios.']); //Muestra de nuevo la página de inicio pero ahora con ese mensaje de error
            return; //renderView es un método privado que carga el archivo views/register.php y le pasa el array con el error.

return; //Termina la función aquí mismo. No sigue ejecutando nada más (No crea usuario)
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { //Comprueba si el email tiene el formato válido, como el dominio "@" o etc
            $this->renderView('register', ['error' => 'Email no válido.']); //Si no es válido muestra la página de registro con ese mensaje
            return;//Termina función aquí mismo.
        }
        if (strlen($password) < 6) {  //Comprueba si la contraseña tiene menos de 6 caracteres
            $this->renderView('register', ['error' => 'La contraseña debe tener al menos 6 caracteres.']); //Si tiene menos de 6 vuelve a la página de resgitro con ese mensaje
            return; // Termina función aquí mismo.
        }

        if ($this->userModel->findByEmail($email)) {  //Pregunta al modelo User si ya existe alguien con ese email
            $this->renderView('register', ['error' => 'Ya existe un usuario con ese email.']); //Si existe muestra la página de registro con ese mensaje
            return; //Termina función aquí mismo.
        }

        $passwordHash = password_hash($password, PASSWORD_BCRYPT); //Convierte la contrasñea del usuario en un "hash" seguro
        $userId = $this->userModel->create($email, $passwordHash); //Llama al modelo User para crear el usuario en la BD
        $ip = AuditLog::getClientIp(); //Obtiene la ip del visitante 
        $this->auditModel->log($userId, AuditLog::USER_REGISTRATION, $ip, "Registro: {$email}"); //Registra en la tabla "audit_logs"

        $this->renderView('login', ['success' => 'Cuenta creada. Inicia sesión.']); //Muestra la página de login con ese mensaje
    }
    //Flujo completo en palabras simples (lo que ve el usuario)
    //Llena formulario → email y contraseña → Enviar.
    //Si algo está mal (vacío, email inválido, contraseña corta, email duplicado) → vuelve al formulario con mensaje rojo.
    //Si todo OK →
    //Se crea el usuario en la BD (email + hash de contraseña).
    //Se guarda un log de auditoría.
    //Aparece la página de login con mensaje "¡Cuenta creada! Inicia sesión".


    public function showLanding(): void
    {
        $this->renderView('landing');
    }

    public function showLogin(): void //Define método llamado showlogin que es público
    {
        $this->renderView('login'); ////Formulario de inicio de sesión cuando hay error en login, se vuelve a showLogin con error.
    }

    public function login(): void //Define un método llamado login que es público
    {
        $ip = AuditLog::getClientIp(); //Obtiene la ip del visitante - Usa método estático de la clase AuditLog.php 

        if ($this->ipAttemptsModel->isBlocked($ip)) {  //Pregunta al modelo de intentos por IP ¿está ip está bloqueada ahora mismo?
            $this->renderView('login', ['error' => 'Demasiados intentos fallidos desde esta IP. Intenta más tarde.']); //Si está bloqueada, muestra de nuevo la página de login con este mensaje
            return; //Termina la función aquí mismo.
        }
        //Recibe datos del formulario y validación básica
        $email = trim($_POST['email'] ?? ''); //Recibe gmail
        $password = $_POST['password'] ?? ''; // Recibe contraseña

        if (!$email) {  //Si NO hay email
            $this->renderView('login', ['error' => 'Email es obligatorio.']); //Vuelve a mostrar formulario con este mensaje
            return; //Termina la función aquí mismo
        }
        //Busca al usuario en la base de datos
        $user = $this->userModel->findByEmail($email); //Pregunta al modelo user ¿existe un usuario con este email?
        if (!$user) { //Si NO existe
            $this->recordFailedAndRender($email, $ip, 'Usuario no encontrado'); //Llama a método privado que registra fallo, incrementa contador de intentos y muestra error o bloqueo
            return;//Termina función aquí mismo
        }

        if ($password === '' && !empty($user['must_change_password'])) {
            session_start();
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['force_password_change'] = true;
            header('Location: index.php?action=change-password');
            exit;
        }

        if ($password === '') {
            $this->renderView('login', ['error' => 'Contraseña obligatoria.']);
            return;
        }
        
        //Antes de mirar si la contraseña es correcta, chequea si la cuenta ya está castigada (bloqueada temporalmente)
        if ($this->userModel->isLocked($user)) {   //Llama al modelo user y le pregunta ¿Está cuenta está bloqueada ahora mismo?
            $this->renderView('login', ['error' => 'Cuenta temporalmente bloqueada. Intenta más tarde.']);  //Si sí, Vuelve a mostrar el formulario con este mensaje
            return;//Termina la función aquí mismo
        }
       //Lo que pasa cuando la contraseña es incorrecta
        if (!password_verify($password, $user['password_hash'])) { //Compara la contraseña del usuario con el hash guardado en la bd
            $this->userModel->incrementFailedAttempts((int) $user['id']); //Llama al modelo User para aumentar el contador de intentos fallidos
            $failed = (int) ($user['failed_attempts'] ?? 0) + 1; //Suma intento fallido
            if ($failed >= MAX_FAILED_ATTEMPTS) { //Ya superó el limite?
                $this->userModel->lockAccount((int) $user['id'], LOCKOUT_MINUTES); //Bloquea la cuenta temporalmente
            }
            $this->recordFailedAndRender($email, $ip, 'Contraseña incorrecta', $user['id']); //Método privado que registra fallo en la tabla audit_logs, incrementa contador de intents por IP, muestra la página login con un mensaje de error
            return;
        }
 
        //Resumen de lo que hace este bloque completo
        //Cuando la contraseña es correcta:

        //Limpia contadores de fallos (ya lo vimos antes).
        //Genera un código OTP aleatorio.
        //Lo guarda en la BD con fecha de expiración.
        //Intenta enviarlo por correo.
        //Prepara la sesión con datos del usuario "pendiente".
        //Si estás en desarrollo o falla el correo → muestra el código en pantalla (para probar fácil).
        //Te lleva automáticamente a la página para ingresar el código OTP.
        //El usuario ve: la página cambia sola a un formulario que dice "Ingresa el código de 6 dígitos que te enviamos".
        $this->userModel->resetFailedAttempts((int) $user['id']); //Resetea el contador de intentos fallidos porque la contraseña es correcta
        $this->ipAttemptsModel->reset($ip); //Resetea intentos fallidos de la ip
        $this->auditModel->log((int) $user['id'], AuditLog::LOGIN_ATTEMPT_SUCCESS, $ip); //Registra en la tabla audit_logs que el login fue exitoso.

        $code = OtpCode::generateCode(OTP_LENGTH); //Crea el código OTP de 6 dígitos 
        $expiresAt = date('Y-m-d H:i:s', strtotime('+' . OTP_EXPIRY_MINUTES . ' minutes')); //Calcula hora exacta de expiración de código
        $this->otpModel->create((int) $user['id'], $code, $expiresAt); //Guarda código en la BD
        $mailSent = OtpMailer::send($user['email'], $code); //Envía el correo electrónico con el código OTP

        session_start(); //Inicia la sesión
        $_SESSION['pending_user_id'] = (int) $user['id']; //Gurda en la sesión el ID del usuario que ingresa bien
        $_SESSION['pending_email'] = $user['email']; //Guarda email para mostrarlo en correo en msj de bienvenida
        if (!$mailSent) {
            die("Error: No se pudo enviar el correo OTP");
        }
        header('Location: index.php?action=otp'); //Redirige al navegador de la página donde se ingresa el OTP
        exit; //Detiene inmediatamente el script PHP.
    }
    //En resumen: Este método es el "registrador de fallos": guarda log, cuenta intentos por IP, bloquea IP si es necesario y muestra el mensaje adecuado.
    private function recordFailedAndRender(string $email, string $ip, string $details, ?int $userId = null): void  //Método privado que registra fallos y muestra error
    {
        $this->auditModel->log($userId, AuditLog::LOGIN_ATTEMPT_FAILED, $ip, $details); //Registra intento fallido en audit_logs.
        $allowed = $this->ipAttemptsModel->increment($ip, MAX_FAILED_ATTEMPTS, LOCKOUT_MINUTES); //Incrementa contador de intentos fallidos por IP
        if (!$allowed) {
            $this->renderView('login', ['error' => 'Demasiados intentos fallidos. Bloqueado por ' . LOCKOUT_MINUTES . ' minutos.']); //Suelta ese mensaje y bloquea por 10 minutos
            return; //Termina método aquí
        }
        $this->renderView('login', ['error' => 'Credenciales incorrectas.']); //Si la IP no quedó blouqueada muestra mensaje genérico
    }
    //En resumen: Abre el formulario OTP solo si el usuario pasó por login correcto. En desarrollo, muestra el código en pantalla para no tener que revisar correo.
    public function showOtp(): void
    {
        session_start(); //Incia la sesión
        if (empty($_SESSION['pending_user_id'])) { //Chequea si hay un usuario pendiente en sesión
            header('Location: index.php?action=login'); //Redirige a login si alguien intenta entrar directo a OTP sin haber pasado por login
            exit; //Detiene scrip
        }
        $lastOtp = $_SESSION['last_otp'] ?? null; //Toma el OTP que se mostró en desarrollo
        $this->renderView('otp', ['last_otp' => $lastOtp]); //Muestra views/otp.php y le pasa el último OTP (para mostrarlo en pantalla en pruebas locales).
    }

    public function verifyOtp(): void //Función pública que verifica el OTP ingresa
    {
        session_start(); // Inicia o continúa sesión PHP
        if (empty($_SESSION['pending_user_id'])) { // → Pregunta: "¿existe en la sesión el ID del usuario pendiente?"
                                                   // Si no existe (o está vacío) → significa que el usuario intentó entrar directo a esta página sin haber pasado por el login correcto.
            header('Location: index.php?action=login'); // → Si no hay usuario pendiente → redirige inmediatamente a la página de login.
            exit; //→ Detiene el script PHP aquí mismo para que no siga ejecutando nada más.
        }

        $userId = (int) $_SESSION['pending_user_id']; //Toma el ID del usuario que está esperando verificar el OTP
        $code = trim($_POST['otp'] ?? ''); //Toma el código que el usuario escribió en el formulario

        if (!$code) {  //Si el código está vacio...
            $this->renderView('otp', ['error' => 'Ingresa el código OTP.']); //Muestra de nuevo la página de OTP indicando mensaje de error
            return; //Termina el método aquí mismo
        }

        $otpRow = $this->otpModel->findValidCode($userId); //→ Busca en la base de datos el código OTP válido para este usuario.
        if (!$otpRow || $otpRow['code'] !== $code) { //Condiciones: No encontró otp válido O encontró uno pero el código no coincide con el guardado
            $ip = AuditLog::getClientIp(); //→ Obtiene la IP del usuario (para registrarla en el log).
            $this->auditModel->log($userId, AuditLog::OTP_VERIFICATION_FAILED, $ip, 'Código inválido o expirado'); //→ Registra en la tabla audit_logs que falló la verificación OTP.
            $this->renderView('otp', ['error' => 'Código inválido o expirado.']); //Muestra de nuevo la página de OTP con mensaje error
            return; //Termina método ahí mismo
        }
        //A partir de aquí: el código es correcto → éxito
        $this->otpModel->markAsUsed((int) $otpRow['id']); //Marca el OTP como usado (para que no se pueda reutilizar).
        $ip = AuditLog::getClientIp(); // → Obtiene la IP de nuevo (para el log de éxito).
        $this->auditModel->log($userId, AuditLog::OTP_VERIFICATION_SUCCESS, $ip); //→ Registra en auditoría que la verificación OTP fue exitosa.

        unset($_SESSION['last_otp']); //→ Borra el código OTP que se mostró en pruebas (ya no lo necesitamos).
        $_SESSION['user_id'] = $userId; //→ Guarda el ID del usuario en la sesión principal → ahora sí está logueado completamente.
        $_SESSION['email'] = $_SESSION['pending_email']; //→ Copia el email a la sesión principal (para usarlo en el dashboard, por ejemplo).
        unset($_SESSION['pending_user_id'], $_SESSION['pending_email']); //→ Limpia las variables "pendientes" de la sesión (ya no sirven).

        $user = $this->userModel->findById($userId);
        if (!empty($user['must_change_password'])) {
            $_SESSION['force_password_change'] = true;
            header('Location: index.php?action=change-password');
            exit;
        }

        header('Location: index.php?action=dashboard'); //→ Redirige al navegador a la página del dashboard (el panel principal del usuario).
        exit; //→ Detiene el script inmediatamente después de la redirección.
    }

    public function showChangePassword(): void
    {
        session_start();
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
        $this->renderView('change_password', ['email' => $_SESSION['email'] ?? '']);
    }

    public function updatePassword(): void
    {
        session_start();
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $password = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($password === '' || $confirm === '') {
            $this->renderView('change_password', ['error' => 'Completa todos los campos.', 'email' => $_SESSION['email'] ?? '']);
            return;
        }

        if ($password !== $confirm) {
            $this->renderView('change_password', ['error' => 'Las contraseñas no coinciden.', 'email' => $_SESSION['email'] ?? '']);
            return;
        }

        if (!$this->isStrongPassword($password)) {
            $this->renderView('change_password', ['error' => 'La contraseña no cumple los requisitos.', 'email' => $_SESSION['email'] ?? '']);
            return;
        }

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $this->userModel->updatePassword((int) $_SESSION['user_id'], $hash, 0);
        unset($_SESSION['force_password_change']);

        header('Location: index.php?action=dashboard');
        exit;
    }
    //En palabras simples: Muestra la página principal después del login exitoso
    //Este método es la "puerta de entrada" al sistema protegido.
    //Si no estás logueado → te manda a login.
    //Si sí → te muestra tu panel personal con tus datos.
    public function dashboard(): void //Se llama cuando el usuario ya verificó el OTP y quiere ver su panel principal.
    {
        session_start(); //Inicia o continúa la sesión para poder leer
        if (empty($_SESSION['user_id'])) { //→ Pregunta: "¿existe en la sesión el ID del usuario logueado?"
            header('Location: index.php?action=login'); //→ Redirige inmediatamente a la página de login.
            exit; //→ 7/Detiene el scrip
        }
        $user = $this->userModel->findById((int) $_SESSION['user_id']); // Busca los datos completos del usuario en la base de datos usando su ID de sesión.
        $this->renderView('dashboard', ['user' => $user]); //Muestra la vista views/dashboard.php y le pasa los datos del usuario.
    }
    //En palabras simples:
    //"Cierra todo y te manda de vuelta al login".
    //Es muy corto y directo, como debe ser un logout.
    public function logout(): void //Se llama cuando el usuario hace clic en "Cerrar sesión".
    {
        session_start(); //Inicia o continúa la sesión
        session_destroy(); //Borra toda la sesión del usuario.
        header('Location: index.php?action=login'); //→ Redirige inmediatamente a la página de login.
        exit; //Detiene el scrip
    }

    private function renderView(string $view, array $data = []): void //El método que carga TODAS las vistas del sistema
    {
        extract($data); //→ Convierte el array $data en variables individuales.
        $viewPath = dirname(__DIR__, 2) . '/views/' . $view . '.php'; //→ Construye la ruta completa al archivo de la vista.
        if (file_exists($viewPath)) { //→ Construye la ruta completa al archivo de la vista.
            require $viewPath; // → Incluye y ejecuta el archivo PHP/HTML de la vista. → Aquí se muestra todo el contenido: formulario, mensajes, HTML, etc
        } else {
            echo "Vista no encontrada: {$view}"; //→ Si el archivo no existe → muestra un mensaje simple en pantalla (error de desarrollo).
        }
    }

    private function isStrongPassword(string $password): bool
    {
        if (strlen($password) < 8) {
            return false;
        }
        if (!preg_match('/[a-z]/', $password)) {
            return false;
        }
        if (!preg_match('/[A-Z]/', $password)) {
            return false;
        }
        if (!preg_match('/[0-9]/', $password)) {
            return false;
        }
        if (!preg_match('/[!@#$%^&*]/', $password)) {
            return false;
        }
        return true;
    }
}


//Resumen final del controlador
//Con esto terminamos de analizar todo el AuthController.php línea por línea:

//Registro → login → OTP → verificación → dashboard → logout
//Protección: chequeos de sesión, bloqueos por IP/usuario, auditoría en cada paso
//Vistas cargadas siempre con renderView (el método final que vimos)