<?php
$pageTitle = 'Código OTP'; //Código 
ob_start();
?>
<h1>Verificación en dos pasos</h1>
<p style="color: var(--muted); margin-bottom: 1rem;">Hemos enviado un código de 6 dígitos a tu correo. Introdúcelo aquí.</p>
<?php if (!empty($last_otp)): ?>
<p style="background: rgba(0,212,170,.2); border: 1px solid var(--accent); border-radius: 8px; padding: .75rem 1rem; margin-bottom: 1rem; font-size: .95rem;">
    <strong>Modo pruebas (correo no configurado):</strong> tu código es <strong><?= htmlspecialchars($last_otp) ?></strong>
</p>
<?php endif; ?>
<form method="post" action="index.php?action=verify-otp">
    <label for="otp">Código OTP</label>
    <input type="text" id="otp" name="otp" required maxlength="6" pattern="[0-9]{6}" placeholder="000000" autocomplete="one-time-code">
    <button type="submit" class="btn">Verificar</button>
</form>
<div class="links">
    <a href="index.php?action=logout" class="btn-link">Cancelar y volver al login</a>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';

//YA LO VIMOS