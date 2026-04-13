<?php
namespace App\Controllers;

use App\Models\User;
use App\Models\Employee;
use App\Models\AuditLog;
use App\Models\LandingStatistics;

class DashboardController
{
    private \PDO $db;
    private User $userModel;

    public function __construct()
    {
        $this->db = getConnection();
        $this->userModel = new User($this->db);
    }

    /**
     * Muestra el dashboard con el módulo seleccionado.
     * Rutas: ?action=dashboard&module=rrhh|soporte|comunidad|auditoria
     */
    public function dashboard(): void
    {
        session_start();
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
        if (!empty($_SESSION['force_password_change'])) {
            header('Location: index.php?action=change-password');
            exit;
        }

        $user = $this->userModel->findById((int) $_SESSION['user_id']);
        $module = $_GET['module'] ?? 'rrhh';
        $rrhhTab = $_GET['tab'] ?? 'personal';
        

        $allowedModules = ['rrhh', 'soporte', 'comunidad', 'analitica'];
        if (!in_array($module, $allowedModules)) {
            $module = 'rrhh';
        }

        $data = [
            'user' => $user,
            'currentModule' => $module,
        ];

        // RRHH
        if ($module === 'rrhh') {
            $data = array_merge($data, $this->getRrhhData());
             $data['rrhhTab'] = $rrhhTab;
        }

        // ✅ ANALITICA
        if ($module === 'analitica') {
            $data = array_merge($data, $this->getAnaliticaData());
        }

        $view = 'modules/' . $module;
        $this->renderDashboardView($view, $data);

        
    }

    public function saveEmployee(): void
    {
        $this->handleEmployeeSave('create');
    }

    public function updateEmployee(): void
    {
        $this->handleEmployeeSave('update');
    }

    public function deleteEmployee(): void
    {
        session_start();
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id > 0) {
            $employeeModel = new Employee($this->db);
            $employeeModel->delete($id);
        }

        header('Location: index.php?action=dashboard&module=rrhh&tab=personal');
        exit;
    }

    private function handleEmployeeSave(string $mode): void
    {
        session_start();
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $id = isset($_POST['employee_id']) ? (int) $_POST['employee_id'] : 0;
        $name = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $position = trim($_POST['puesto'] ?? '');
        $department = trim($_POST['departamento'] ?? '');
        $type = $_POST['tipo'] ?? 'instructor';
        $status = $_POST['estado'] ?? 'activo';
        $hireDate = trim($_POST['fecha_contratacion'] ?? '');

        $allowedTypes = ['instructor', 'desarrollador', 'administrador', 'asistente'];
        $allowedStatus = ['activo', 'inactivo'];

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header('Location: index.php?action=dashboard&module=rrhh&tab=personal&error=invalid');
            exit;
        }

        if (!in_array($type, $allowedTypes, true)) {
            $type = 'instructor';
        }

        if (!in_array($status, $allowedStatus, true)) {
            $status = 'activo';
        }

        if ($position === '') {
            $position = 'No especificado';
        }

        if ($department === '') {
            $department = 'No especificado';
        }

        $hireDateValue = $hireDate !== '' ? $hireDate : null;

        $employeeModel = new Employee($this->db);
        $auditModel = new AuditLog($this->db);

        $existingByEmail = $employeeModel->findByEmail($email);
        if ($existingByEmail && ($mode !== 'update' || (int) $existingByEmail['id'] !== $id)) {
            $details = json_encode([
                'employee_name' => $name,
                'employee_email' => $email,
                'attempted_email' => $email,
                'similarity' => 100,
                'admin_email' => $_SESSION['email'] ?? 'Sistema',
                'reason' => 'Email duplicado',
            ], JSON_UNESCAPED_UNICODE);
            $auditModel->log($_SESSION['user_id'], 'EMPLOYEE_DUPLICATE', AuditLog::getClientIp(), $details);
            header('Location: index.php?action=dashboard&module=rrhh&tab=personal&error=duplicate');
            exit;
        }

        $existingUser = $this->userModel->findByEmail($email);
        $currentEmployee = $id > 0 ? $employeeModel->findById($id) : null;
        $emailChanged = $currentEmployee && ($currentEmployee['email'] ?? '') !== $email;
        if ($existingUser && ($mode !== 'update' || $emailChanged)) {
            $details = json_encode([
                'employee_name' => $name,
                'employee_email' => $email,
                'attempted_email' => $email,
                'similarity' => 100,
                'admin_email' => $_SESSION['email'] ?? 'Sistema',
                'reason' => 'El correo ya existe como usuario',
            ], JSON_UNESCAPED_UNICODE);
            $auditModel->log($_SESSION['user_id'], 'EMPLOYEE_DUPLICATE', AuditLog::getClientIp(), $details);
            header('Location: index.php?action=dashboard&module=rrhh&tab=personal&error=duplicate');
            exit;
        }

        $similarMatch = $this->findSimilarEmployeeName($name, $employeeModel, $id);
        if ($similarMatch['similarity'] >= 85) {
            $details = json_encode([
                'employee_name' => $name,
                'employee_email' => $email,
                'attempted_email' => $email,
                'similarity' => $similarMatch['similarity'],
                'admin_email' => $_SESSION['email'] ?? 'Sistema',
                'reason' => 'Nombre muy similar a ' . $similarMatch['match_name'],
            ], JSON_UNESCAPED_UNICODE);
            $auditModel->log($_SESSION['user_id'], 'EMPLOYEE_DUPLICATE', AuditLog::getClientIp(), $details);
            header('Location: index.php?action=dashboard&module=rrhh&tab=personal&error=duplicate');
            exit;
        }

        $payload = [
            'name' => $name,
            'email' => $email,
            'type' => $type,
            'position' => $position,
            'department' => $department,
            'status' => $status,
            'hire_date' => $hireDateValue,
        ];

        if ($mode === 'update' && $id > 0) {
            $employeeModel->update($id, $payload);
            $_SESSION['rrhh_success'] = 'Empleado actualizado correctamente.';
        } else {
            $employeeModel->create($payload);
            $tempPassword = $this->generateTempPassword();
            $passwordHash = password_hash($tempPassword, PASSWORD_BCRYPT);
            $this->userModel->create($email, $passwordHash, 1);
            $_SESSION['rrhh_success'] = 'Empleado creado exitosamente. El empleado debe crear su contraseña al ingresar.';
        }

        header('Location: index.php?action=dashboard&module=rrhh&tab=personal');
        exit;
    }

    private function generateTempPassword(): string
    {
        $upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lower = 'abcdefghijklmnopqrstuvwxyz';
        $digits = '0123456789';
        $special = '!@#$%^&*';
        $all = $upper . $lower . $digits . $special;

        $password = $upper[random_int(0, strlen($upper) - 1)]
            . $lower[random_int(0, strlen($lower) - 1)]
            . $digits[random_int(0, strlen($digits) - 1)]
            . $special[random_int(0, strlen($special) - 1)];

        for ($i = 0; $i < 6; $i++) {
            $password .= $all[random_int(0, strlen($all) - 1)];
        }

        return str_shuffle($password);
    }

    private function findSimilarEmployeeName(string $name, Employee $employeeModel, int $ignoreId = 0): array
    {
        $best = ['similarity' => 0, 'match_name' => ''];
        $candidates = $employeeModel->getNameCandidates($name);
        foreach ($candidates as $candidate) {
            if ($ignoreId > 0 && (int) $candidate['id'] === $ignoreId) {
                continue;
            }
            $similarity = $this->computeSimilarity($name, $candidate['name'] ?? '');
            if ($similarity > $best['similarity']) {
                $best = ['similarity' => $similarity, 'match_name' => $candidate['name'] ?? ''];
            }
        }
        return $best;
    }

    private function computeSimilarity(string $a, string $b): float
    {
        $a = trim(mb_strtolower($a));
        $b = trim(mb_strtolower($b));
        if ($a === '' || $b === '') {
            return 0;
        }
        $percent = 0.0;
        similar_text($a, $b, $percent);
        return round($percent, 1);
    }

private function getAnaliticaData(): array
{
    $metrics = [
        'total_visits' => 0,
        'unique_sessions' => 0,
        'registered_users' => 0,
        'pages_per_session' => 0,
    ];

    $trafficSeries = [12, 8, 6, 9, 11, 7, 13];
    $pagesSeries = [
        ['label' => '/home', 'value' => 48],
        ['label' => '/dashboard', 'value' => 32],
        ['label' => '/rrhh', 'value' => 22],
        ['label' => '/soporte', 'value' => 18],
        ['label' => '/comunidad', 'value' => 12],
    ];
    $deviceSeries = [
        ['label' => 'Desktop', 'value' => 72],
        ['label' => 'Móvil', 'value' => 22],
        ['label' => 'Tablet', 'value' => 6],
    ];

    try {
        $users = (int) $this->db->query('SELECT COUNT(*) FROM users')->fetchColumn();
        $employees = (int) $this->db->query('SELECT COUNT(*) FROM employees')->fetchColumn();
        $audits = (int) $this->db->query('SELECT COUNT(*) FROM audit_logs')->fetchColumn();

        $metrics['registered_users'] = $users;
        $metrics['unique_sessions'] = max(1, $users);
        $metrics['total_visits'] = $audits > 0 ? $audits : ($users + $employees);
        $metrics['pages_per_session'] = $metrics['unique_sessions'] > 0
            ? round($metrics['total_visits'] / $metrics['unique_sessions'], 1)
            : 0;
    } catch (\Throwable $e) {
        // fallback silencioso con métricas por defecto
    }

    $totalLandingVisits = 0;
    $totalProductClicks = 0;
    $productClicks = [];
    try {
        $statsModel = new LandingStatistics($this->db);
        $totalLandingVisits = $statsModel->getTotalVisits();
        $totalProductClicks = $statsModel->getTotalProductClicks();
        $productClicks = $statsModel->getProductClicksByProduct();
    } catch (\Throwable $e) {
        // Tabla puede no existir aún
    }

    return [
        'pageTitle' => 'Analítica Web',
        'metrics' => $metrics,
        'trafficSeries' => $trafficSeries,
        'pagesSeries' => $pagesSeries,
        'deviceSeries' => $deviceSeries,
        'totalLandingVisits' => $totalLandingVisits,
        'totalProductClicks' => $totalProductClicks,
        'productClicks' => $productClicks,
    ];
}

    /* =========================
       RRHH (sin cambios)
    ========================== */
    private function getRrhhData(): array
    {
        $employees = [];
        $stats = [
            'total' => 0,
            'instructores' => 0,
            'desarrolladores' => 0,
            'administradores' => 0,
            'asistentes' => 0
        ];

        try {
            $employeeModel = new Employee($this->db);
            $employees = $employeeModel->getAll();
            $stats = $employeeModel->getStats();
        } catch (\Throwable $e) {
            $employees = [
                [
                    'id' => 1,
                    'name' => 'Carlos',
                    'email' => 'carlos@ejemplo.com',
                    'type' => 'instructor',
                    'position' => 'Coordinador de Contenido',
                    'department' => 'Desarrollo',
                    'status' => 'Activo'
                ],
            ];
            $stats = [
                'total' => 1,
                'instructores' => 1,
                'desarrolladores' => 0,
                'administradores' => 0,
                'asistentes' => 0
            ];
        }

        return [
            'employees' => $employees,
            'stats' => $stats,
            'pageTitle' => 'Recursos Humanos'
        ];
    }

    
    /* =========================
       Render principal
    ========================== */
    private function renderDashboardView(string $view, array $data = []): void
    {
        extract($data);
        $viewPath = dirname(__DIR__, 2) . '/views/' . $view . '.php';

        ob_start();
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            echo '<p>Módulo no encontrado.</p>';
        }
        $content = ob_get_clean();

        $pageTitle = $data['pageTitle'] ?? 'Dashboard';
        $currentModule = $data['currentModule'] ?? 'rrhh';
        $user = $data['user'] ?? null;

        require dirname(__DIR__, 2) . '/views/layouts/dashboard_layout.php';
    }
}