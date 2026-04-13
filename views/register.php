<?php
$pageTitle = 'Registro';
ob_start();
?>
<h1>Crear cuenta</h1>
<form method="post" action="index.php?action=register">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" required autocomplete="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    <label for="password">Contraseña (mín. 6 caracteres)</label>
    <input type="password" id="password" name="password" required autocomplete="new-password" minlength="6">
    <button type="submit" class="btn">Registrarme</button>
</form>
<div class="links">
    <a href="index.php?action=login" class="btn-link">Ya tengo cuenta</a>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';

//YA LO VIMOS