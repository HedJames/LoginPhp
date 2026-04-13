<?php  //Arhicvo que se encarga de hablar directamente con la tabla user de la DB
namespace App\Models;

use PDO; //Importa la clase PDO para conectar y constular la BD de forma segura

class User // CLASE
{
    private PDO $db;    //propiedad privada que guarda la conexión a la bd

    public function __construct(PDO $db)  //Constructor-método: se ejecuta cuando haces new User, recibe la conexión PDO
    {
        $this->db = $db; //Lo guarda en $this->db para usarla en todos los métodos-
    }

    public function findByEmail(string $email): ?array //Usado en Login
    {
        $stmt = $this->db->prepare('SELECT id, email, password_hash, failed_attempts, locked_until, must_change_password FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]); //envía email de forma segura
        $row = $stmt->fetch(); //trae la fila como array asociativo
        return $row ?: null;     }

    public function findById(int $id): ?array  //Usado en Dashboard
    {
        $stmt = $this->db->prepare('SELECT id, email, created_at, must_change_password FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $email, string $passwordHash, int $mustChange = 0): int //Uso en register  después de hashear la contraseña
    {
        $stmt = $this->db->prepare('INSERT INTO users (email, password_hash, must_change_password) VALUES (?, ?, ?)'); //Guarda email y password_hash
        $stmt->execute([$email, $passwordHash, $mustChange]);
        return (int) $this->db->lastInsertId(); //Devuelve el ID autoincremental del nuevo usuario
    }

    public function updatePassword(int $userId, string $passwordHash, int $mustChange = 0): void
    {
        $stmt = $this->db->prepare('UPDATE users SET password_hash = ?, must_change_password = ? WHERE id = ?');
        $stmt->execute([$passwordHash, $mustChange, $userId]);
    }

    public function incrementFailedAttempts(int $userId): void //Uso cuando la contra falla en login
    {
        $stmt = $this->db->prepare('UPDATE users SET failed_attempts = failed_attempts + 1 WHERE id = ?'); //Suma +1 en la tabla failed_attempts en la tabla users
        $stmt->execute([$userId]);
    }

    public function lockAccount(int $userId, int $minutes): void //Calcula fecha y hora de bloqueo
    {
        $until = date('Y-m-d H:i:s', strtotime("+{$minutes} minutes"));
        $stmt = $this->db->prepare('UPDATE users SET locked_until = ?, failed_attempts = 0 WHERE id = ?');
        $stmt->execute([$until, $userId]);
    }

    public function resetFailedAttempts(int $userId): void //Resetea contador de intentos
    {
        $stmt = $this->db->prepare('UPDATE users SET failed_attempts = 0, locked_until = NULL WHERE id = ?');
        $stmt->execute([$userId]);
    }

    public function isLocked(array $user): bool //Calcula si la cuenta tiene fecha de bloque y si ya pasó o no
    {
        if (empty($user['locked_until'])) { 
            return false; //La cuenta no está bloqueada?
        }
        return strtotime($user['locked_until']) > time(); //Convierte la fecha guardada en la DB en segundos y pregunta ¿La fecha de desbloqueo es mayor a la hora actual?
    }
}
