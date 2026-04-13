<?php
namespace App\Models;

class AuditLog
{
    private \PDO $db;

    public function __construct(\PDO $db)
    {
        $this->db = $db;
    }

    /* =========================
       MÉTODO QUE FALTABA ❗
    ========================== */
    public static function getClientIp(): string
    {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        }

        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
        }

        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    /* =========================
       LOG DE EVENTOS
    ========================== */
    public function log(
    ?int $userId,
    string $action,
    string $ip,
    string $details = null
): void {
    $sql = "INSERT INTO audit_logs (user_id, action, ip_address, details, created_at)
            VALUES (?, ?, ?, ?, NOW())";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([$userId, $action, $ip, $details]);
}

    public function getSummary(): array
    {
        $stmt = $this->db->prepare('SELECT details FROM audit_logs WHERE action = ?');
        $stmt->execute(['EMPLOYEE_DUPLICATE']);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];

        $total = 0;
        $emails = [];
        $similaritySum = 0;
        $similarityCount = 0;

        foreach ($rows as $row) {
            $total++;
            $details = json_decode($row['details'] ?? '', true) ?: [];
            if (!empty($details['employee_email'])) {
                $emails[$details['employee_email']] = true;
            }
            if (isset($details['similarity'])) {
                $similaritySum += (float) $details['similarity'];
                $similarityCount++;
            }
        }

        $avg = $similarityCount > 0 ? round($similaritySum / $similarityCount, 1) : null;

        return [
            'total_intentos' => $total,
            'empleados_afectados' => count($emails),
            'similitud_promedio' => $avg ?? 'N/A',
        ];
    }

    public function getAll(int $limit = 200): array
    {
        $stmt = $this->db->prepare('SELECT created_at, details FROM audit_logs WHERE action = ? ORDER BY created_at DESC LIMIT ?');
        $stmt->bindValue(1, 'EMPLOYEE_DUPLICATE', \PDO::PARAM_STR);
        $stmt->bindValue(2, $limit, \PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];

        $result = [];
        foreach ($rows as $row) {
            $details = json_decode($row['details'] ?? '', true) ?: [];
            $result[] = [
                'fecha_hora' => $row['created_at'] ?? '',
                'empleado_nombre' => $details['employee_name'] ?? 'No disponible',
                'similitud' => $details['similarity'] ?? 'N/A',
                'admin' => $details['admin_email'] ?? 'Sistema',
                'intento' => $details['attempted_email'] ?? '',
                'detalle' => $details['reason'] ?? '',
            ];
        }

        return $result;
    }
    /* =========================
       CONSTANTES
    ========================== */
    public const USER_REGISTRATION = 'USER_REGISTRATION';
    public const LOGIN_ATTEMPT_SUCCESS = 'LOGIN_SUCCESS';
    public const LOGIN_ATTEMPT_FAILED = 'LOGIN_FAILED';
    public const OTP_VERIFICATION_SUCCESS = 'OTP_SUCCESS';
    public const OTP_VERIFICATION_FAILED = 'OTP_FAILED';
}