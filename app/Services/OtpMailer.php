<?php
namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Carga los archivos de PHPMailer
require_once __DIR__ . '/../Libraries/PHPMailer/src/Exception.php';
require_once __DIR__ . '/../Libraries/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../Libraries/PHPMailer/src/SMTP.php';

/**
 * Envío de OTP por correo usando PHPMailer.
 * Usa la configuración SMTP definida en config/app.php
 */
class OtpMailer
{
    public static function send(string $toEmail, string $otpCode): bool
    {
        $mail = new PHPMailer(true);

        try {
            // Depuración opcional (solo en desarrollo)
            if (defined('SMTP_DEBUG') && SMTP_DEBUG) {
                $mail->SMTPDebug = SMTP::DEBUG_SERVER;
                $mail->Debugoutput = function ($str, $level) {
                    echo "<pre>SMTP $level: " . htmlspecialchars($str) . "</pre>";
                };
            }

            // Configuración SMTP desde config/app.php
            $mail->isSMTP();
            $mail->Host       = defined('SMTP_HOST') ? SMTP_HOST : 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = defined('SMTP_USERNAME') ? SMTP_USERNAME : '';
            $mail->Password   = defined('SMTP_PASSWORD') ? SMTP_PASSWORD : '';
            $mail->SMTPSecure = (defined('SMTP_ENCRYPTION') && SMTP_ENCRYPTION === 'ssl')
                ? PHPMailer::ENCRYPTION_SMTPS
                : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = defined('SMTP_PORT') ? (int) SMTP_PORT : 587;

            // En XAMPP/local, PHP a veces falla con certificados SSL. Esto evita el error.
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                    'allow_self_signed' => true,
                ],
            ];

            // Remitente
            $mail->setFrom(
                defined('SMTP_FROM_EMAIL') ? SMTP_FROM_EMAIL : $mail->Username,
                defined('SMTP_FROM_NAME') ? SMTP_FROM_NAME : 'Sistema de Verificación'
            );

            // Destinatario
            $mail->addAddress($toEmail);

            // Contenido del correo
            $mail->isHTML(false);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Tu código de verificación - ' . ($_SERVER['HTTP_HOST'] ?? 'Sistema');
            $mail->Body    = "Tu código OTP es: {$otpCode}\n\n"
                           . "Válido por " . OTP_EXPIRY_MINUTES . " minutos.\n"
                           . "No lo compartas con nadie.\n\n"
                           . "Si no solicitaste este código, ignora este mensaje.";

            $mail->send();
            return true;

        } catch (Exception $e) {
            error_log("Error al enviar OTP a {$toEmail}: " . $mail->ErrorInfo);
            return false;
        }
    }
}