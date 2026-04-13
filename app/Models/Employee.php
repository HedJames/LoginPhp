<?php
namespace App\Models;

use PDO;

class Employee
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM employees ORDER BY name ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM employees WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function getNameCandidates(string $name): array
    {
        $first = trim(explode(' ', $name)[0] ?? $name);
        if ($first === '') {
            return [];
        }
        $stmt = $this->db->prepare('SELECT id, name, email FROM employees WHERE name LIKE ? ORDER BY name ASC LIMIT 25');
        $stmt->execute(['%' . $first . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM employees WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO employees (name, email, type, position, department, status, hire_date)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['name'],
            $data['email'],
            $data['type'],
            $data['position'],
            $data['department'],
            $data['status'],
            $data['hire_date'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE employees
             SET name = ?, email = ?, type = ?, position = ?, department = ?, status = ?, hire_date = ?
             WHERE id = ?'
        );
        return $stmt->execute([
            $data['name'],
            $data['email'],
            $data['type'],
            $data['position'],
            $data['department'],
            $data['status'],
            $data['hire_date'],
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM employees WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function getByType(string $type): array
    {
        $stmt = $this->db->prepare('SELECT * FROM employees WHERE type = ? ORDER BY name ASC');
        $stmt->execute([$type]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function countByType(string $type): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM employees WHERE type = ?');
        $stmt->execute([$type]);
        return (int) $stmt->fetchColumn();
    }

    public function getStats(): array
    {
        $total = $this->db->query('SELECT COUNT(*) FROM employees')->fetchColumn();
        return [
            'total' => (int) $total,
            'instructores' => $this->countByType('instructor'),
            'desarrolladores' => $this->countByType('desarrollador'),
            'administradores' => $this->countByType('administrador'),
            'asistentes' => $this->countByType('asistente'),
        ];
    }
}
