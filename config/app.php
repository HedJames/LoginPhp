<?php
/**
 * Configuración de la aplicación
 */
define('MAX_FAILED_ATTEMPTS', 5); //MÁXIMO DE INTENTOS FALLIOD ANTES DE BLOQUEAR LA CUENTA TEMPORALMENTE
define('LOCKOUT_MINUTES', 15);   //TIEMPO DE BLOQUEO DE LA CUENTA O IP DESPUÉS DE SUPERAR INTENTOS FALLIDOS
define('OTP_EXPIRY_MINUTES', 5); //MINUTOS VALIDOS DE UN CÓDIGO OTP ANTES DE EXPIRAR
define('OTP_LENGTH', 6);

// Configuración SMTP para envío de OTP por correo (Gmail)
// IMPORTANTE: Usa una "Contraseña de aplicación" de Gmail, NO tu contraseña normal.
// Cómo obtenerla: Google Cuenta → Seguridad → Verificación en 2 pasos (activar) → Contraseñas de aplicaciones
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);                           // 587 = TLS (más compatible), 465 = SSL
define('SMTP_ENCRYPTION', 'tls');                   // 'tls' para puerto 587, 'ssl' para 465
define('SMTP_USERNAME', 'riossergiogabriel03@gmail.com');
define('SMTP_PASSWORD', 'sfjyxsmmmpkjcbak');        // Contraseña de aplicación de 16 caracteres
define('SMTP_FROM_EMAIL', 'riossergiogabriel03@gmail.com');
define('SMTP_FROM_NAME', 'Sistema de Verificación');
define('SMTP_DEBUG', true);                        // Cambiar a true para ver errores en pantalla (solo desarrollo)

// Sesiones seguras (requerido: session.cookie_httponly = 1 según manual de seguridad)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');  //IMPIDE QUE JAVASCRIPT ACCEDA A LA COOKIE DE SESION
    ini_set('session.use_only_cookies', '1'); //OBLIGA A USAR SOLO COOKIES PARA SESIONES
    ini_set('session.cookie_secure', isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? '1' : '0');
    ini_set('session.cookie_samesite', 'Lax');  //PROTEGE CONTRA CSRF EN PETICIONES CROSS-SITE
    session_set_cookie_params([
        'lifetime' => 0, //la sesión dura hasta que se cierra el navegador (sesión no persistente)
        'path'     => '/', //la cookie está disponible en toda la web
        'domain'   => '', //→ usa el dominio actual (no subdominios)
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on', //→ solo envía la cookie por HTTPS (se activa automáticamente si estás en https)
        'httponly' => true, //repite la protección contra XSS
        'samesite' => 'Lax',//repite la protección CSRF
    ]);
}
