<?php
namespace App\Controllers;

use App\Models\AuditLog;
use App\Models\User;

class AuditController
{
    private \PDO $db;
    private AuditLog $auditModel;
    private User $userModel;

    public function __construct()
    {
        $this->db = getConnection();
        $this->auditModel = new AuditLog($this->db);
        $this->userModel = new User($this->db);
    }

    public function index(): void
    {
        session_start();
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $summary = $this->auditModel->getSummary();
        $logs = $this->auditModel->getAll();
        $user = $this->userModel->findById((int) $_SESSION['user_id']);

        $data = [
            'summary' => $summary,
            'logs' => $logs,
            'user' => $user,
            'currentModule' => 'auditoria',
            'pageTitle' => 'Auditoría de Registros Duplicados',
        ];

        $this->renderDashboardView('modules/auditoria', $data);
    }

    public function exportDuplicateAuditCsv(): void
    {
        session_start();
        if (empty($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $logs = $this->auditModel->getAll(500);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="auditoria_duplicados.csv"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['Fecha y Hora', 'Empleado', 'Similitud', 'Intento', 'Admin', 'Detalles']);
        foreach ($logs as $row) {
            fputcsv($output, [
                $row['fecha_hora'],
                $row['empleado_nombre'],
                $row['similitud'],
                $row['intento'],
                $row['admin'],
                $row['detalle'],
            ]);
        }
        fclose($output);
        exit;
    }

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
        $currentModule = $data['currentModule'] ?? 'auditoria';
        $user = $data['user'] ?? null;

        require dirname(__DIR__, 2) . '/views/layouts/dashboard_layout.php';
    }
}