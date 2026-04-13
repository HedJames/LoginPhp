<?php
$pageTitle = 'Iniciar sesión'; //Define el título - se usa con el layout
ob_start();
?>
<h1>Iniciar sesión</h1> <!-- Titulo -->
<form method="post" action="index.php?action=login"> <!--Llama al método login de AuthController-->
    <label for="email">Email</label>
    <input type="email" id="email" name="email" required autocomplete="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" autocomplete="current-password">
    <p style="margin-top:-.6rem; color:var(--muted); font-size:.8rem;">
        Si es tu primer ingreso, deja la contraseña en blanco y continúa.
    </p>
    <button type="submit" class="btn">Entrar</button>
</form>
<div class="links"> <!--Contenedor de links -->
    <a href="index.php?action=registro" class="btn-link">Crear cuenta</a> <!--Enlace para ir a la página de registro -->
</div>
<?php
$content = ob_get_clean(); //→ Termina la captura del buffer y guarda todo el HTML generado (desde <h1> hasta el enlace) en la variable $content.
require __DIR__ . '/layout.php'; //Incluye archivo layout, arma página completa
