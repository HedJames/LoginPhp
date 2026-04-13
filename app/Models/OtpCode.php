<?php
namespace App\Models; //Organiza y evita choques de nombres

use PDO; //Importa PDO 

class OtpCode //Define la clase
{ 
    private PDO $db;  // Propiedad privada que guarda conexión a la BD

    public function __construct(PDO $db) //Recibe la conexión a la PDO y la guarda
    {
        $this->db = $db; 
    }

    public function create(int $userId, string $code, string $expiresAt): int //Guarda un nuevo código OTP en tabla otp_codes
    {
        $stmt = $this->db->prepare('INSERT INTO otp_codes (user_id, code, expires_at) VALUES (?, ?, ?)');
        $stmt->execute([$userId, $code, $expiresAt]);
        return (int) $this->db->lastInsertId();
    }

    //Uso en verifyOtp para obtener codigo y compararlo con lo que ingresó el usuario
    public function findValidCode(int $userId): ?array //Busca el OTP más reciente, no usao y no expirado para un usuario
    {
        $stmt = $this->db->prepare(
            'SELECT id, code, expires_at FROM otp_codes 
             WHERE user_id = ? AND used = 0 AND expires_at > NOW() -- Solo el usuario actual - no ha usado todavía y no ha expirado 
             ORDER BY created_at DESC LIMIT 1' //El codigo más reciente
        );
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
    //Uso en verifyOtp justo después de que el código sea correcto
    public function markAsUsed(int $otpId): void //Marca el otp como usado para que no se pueda usar
    {
        $stmt = $this->db->prepare('UPDATE otp_codes SET used = 1 WHERE id = ?');  //Prepara consulta segura
        $stmt->execute([$otpId]); //Ejecuta consulta preparada
    }

    public static function generateCode(int $length = 6): string //Genera código de 6 dígitos
    {
        $min = (int) str_pad('1', $length, '0'); //Crea número mínimo posible con esa longitud 100000
        $max = (int) str_repeat('9', $length); //Crea número máximo posible 999999
        return str_pad((string) random_int($min, $max), $length, '0', STR_PAD_LEFT); //Genera código entre 100000 y 999999
    }
}
