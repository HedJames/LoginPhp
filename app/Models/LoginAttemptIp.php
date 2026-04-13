<?php
namespace App\Models;

use PDO;

class LoginAttemptIp
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getByIp(string $ip): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM login_attempts_ip WHERE ip_address = ? LIMIT 1');
        $stmt->execute([$ip]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function increment(string $ip, int $maxAttempts, int $lockoutMinutes): bool
    {
        $row = $this->getByIp($ip);
        if (!$row) {
            $stmt = $this->db->prepare('INSERT INTO login_attempts_ip (ip_address, attempt_count) VALUES (?, 1)');
            $stmt->execute([$ip]);
            return 1 < $maxAttempts;
        }
        if ($row['locked_until'] && strtotime($row['locked_until']) > time()) {
            return false; // ya bloqueado
        }
        $newCount = (int) $row['attempt_count'] + 1;
        $lockedUntil = null;
        if ($newCount >= $maxAttempts) {
            $lockedUntil = date('Y-m-d H:i:s', strtotime("+{$lockoutMinutes} minutes"));
        }
        $stmt = $this->db->prepare('UPDATE login_attempts_ip SET attempt_count = ?, locked_until = ? WHERE ip_address = ?');
        $stmt->execute([$newCount, $lockedUntil, $ip]);
        return $newCount < $maxAttempts;
    }

    public function reset(string $ip): void
    {
        $stmt = $this->db->prepare('UPDATE login_attempts_ip SET attempt_count = 0, locked_until = NULL WHERE ip_address = ?');
        $stmt->execute([$ip]);
    }

    public function isBlocked(string $ip): bool
    {
        $row = $this->getByIp($ip);
        if (!$row || !$row['locked_until']) {
            return false;
        }
        return strtotime($row['locked_until']) > time();
    }
}
