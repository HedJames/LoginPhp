<?php
/**
 * Front controller - Punto de entrada MVC
 * Ruta: index.php?action=login|register|otp|dashboard|logout
 */
require_once dirname(__DIR__) . '/bootstrap.php'; //Incluye archivo bootstrap.php (lo que carga todo para que funcione)

$action = $_GET['action'] ?? 'landing'; 

// Estadísticas de landing (público, sin login)
if ($action === 'record-landing-visit') {
    (new \App\Controllers\StatsController())->recordLandingVisit();
    exit;
}
if ($action === 'record-product-click') {
    (new \App\Controllers\StatsController())->recordProductClick();
    exit;
}

// Landing: primera pantalla al entrar al sistema
if ($action === 'landing') {
    $controller = new \App\Controllers\AuthController();
    $controller->showLanding();
    exit;
}

// Dashboard usa su propio controlador con módulos (RRHH, Soporte, Comunidad)
if ($action === 'dashboard') {
    $controller = new \App\Controllers\DashboardController();
    $controller->dashboard();
    exit;
}

// Auditoría como pantalla separada
if ($action === 'auditoria') {
    $controller = new \App\Controllers\AuditController();
    $controller->index();
    exit;
}

// Acciones de RRHH (CRUD de empleados)
if (in_array($action, ['guardarEmpleado', 'actualizarEmpleado', 'eliminarEmpleado'], true)) {
    $controller = new \App\Controllers\DashboardController();
    $method = match ($action) {
        'guardarEmpleado' => 'saveEmployee',
        'actualizarEmpleado' => 'updateEmployee',
        'eliminarEmpleado' => 'deleteEmployee',
    };
    $controller->$method();
    exit;
}

// Exportar auditoría
if ($action === 'exportAuditCsv') {
    $controller = new \App\Controllers\AuditController();
    $controller->exportDuplicateAuditCsv();
    exit;
}

$controller = new \App\Controllers\AuthController();
$allowed = ['login', 'showLogin', 'register', 'showRegister', 'otp', 'showOtp', 'verifyOtp', 'logout', 'change-password', 'update-password'];
$method = match ($action) {
    'login'       => 'login',
    'register'    => 'register',
    'otp'         => 'showOtp',
    'verify-otp'  => 'verifyOtp',
    'change-password' => 'showChangePassword',
    'update-password' => 'updatePassword',
    'logout'      => 'logout',
    'registro'    => 'showRegister',
    default       => 'showLanding',
};

if (!method_exists($controller, $method)) {
    $method = 'showLogin';
}

$controller->$method();

//Este public/index.php es el cerebro central del sitio:

//Carga todo lo necesario (bootstrap).
//Mira qué pide el usuario en ?action=...
//Decide qué método del AuthController ejecutar.
//Si no sabe qué hacer → muestra el login por defecto.