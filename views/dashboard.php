<?php
$pageTitle = 'Dashboard'; //Define varibale con el valor 'Dashboard'
$user = $user ?? null; //Asigna user o null si no existe user
ob_start(); //Todo lo que se imprima a partir de ahora no se envia inmediantamente al navegador, se guarda en memoria temporal Así todo el contenido de la página se captura y se guarda en el layout 
?> 
<h1>Dashboard</h1> <!--Título -->
<p>Bienvenido, <strong><?= htmlspecialchars($user['email'] ?? $_SESSION['email'] ?? 'Usuario') ?></strong>.</p> <!--Bienvenido "correo" -->
<p style="color: var(--muted); font-size: .9rem;">Has iniciado sesión correctamente con verificación OTP.</p> <!-- Mensaje-->
<form method="post" action="index.php?action=logout" style="margin-top: 1.5rem;"> 
    <button type="submit" class="btn">Cerrar sesión</button> <!--Formulario simple para cierre de sesión -->
</form>
<?php
$content = ob_get_clean(); //Termina la captura del buffer y guarda todo el HTML que se generó desde h1 a /form en la variable content
require __DIR__ . '/layout.php'; //Incluye archivo layout.php que está en la misma carpeta que este archivo
