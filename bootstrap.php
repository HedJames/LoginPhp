<?php
/**
 * Carga de configuración y clases (autoload mínimo para MVC)
 */
require_once __DIR__ . '/config/database.php'; //Incluye archivo de confg de la BD
require_once __DIR__ . '/config/app.php'; //Incluye configuración genera de la aplicación

//Carga todos los modelos de la aplicación
require_once __DIR__ . '/app/Models/User.php';  //Maneja usuarios (crear, buscar por email, bloquear, resetear intentos)
require_once __DIR__ . '/app/Models/OtpCode.php'; //Genera, guarda, busca y marca OTP como usado
require_once __DIR__ . '/app/Models/AuditLog.php'; //Registra acciones en la tabla audit_Logs
require_once __DIR__ . '/app/Models/LoginAttemptIp.php'; //Maneja bloqueos y contador por IP
require_once __DIR__ . '/app/Models/Employee.php'; //Maneja empleados del módulo RRHH
require_once __DIR__ . '/app/Models/LandingStatistics.php'; //Estadísticas de landing (visitas, clics en Comprar)


require_once __DIR__ . '/app/Services/OtpMailer.php'; //Carga el serivcio que envía correos con el OTP
require_once __DIR__ . '/app/Controllers/AuthController.php'; //Carga el controlador principal
require_once __DIR__ . '/app/Controllers/DashboardController.php'; //Controlador del dashboard con módulos
require_once __DIR__ . '/app/Controllers/AuditController.php'; //Controlador de auditoría (pantalla separada)
require_once __DIR__ . '/app/Controllers/StatsController.php'; //Registro de estadísticas (visitas, clics)


//SIN ESTE ARCHIVO NADA FUNCIONA, NO HAY CONEXION A DB, NI CLASES NI NADA