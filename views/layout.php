<!DOCTYPE html> <!--Declara que es documento html -->
<html lang="es">  <!--Idioma -->
<head>
    <meta charset="UTF-8"> <!-- Codificación de caracteres -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- hace que se vea bien en celulares y tables -->
    <title><?= htmlspecialchars($pageTitle ?? 'Login OTP') ?></title> <!--Usa título si la vista lo definió SI NO usa Login OTP -->
    <style>
        :root { --bg: #0f0f14; --card: #1a1a24; --accent: #00d4aa; --text: #e8e8ed; --muted: #888; --err: #ff6b6b; }
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; margin: 0; display: flex; align-items: center; justify-content: center; padding: 1rem; }
        .card { background: var(--card); border-radius: 12px; padding: 2rem; width: 100%; max-width: 380px; box-shadow: 0 8px 32px rgba(0,0,0,.4); }
        h1 { margin: 0 0 1.5rem; font-size: 1.5rem; color: var(--accent); }
        label { display: block; margin-bottom: .35rem; font-size: .9rem; color: var(--muted); }
        input[type="email"], input[type="password"], input[type="text"] { width: 100%; padding: .75rem 1rem; border: 1px solid #333; border-radius: 8px; background: var(--bg); color: var(--text); font-size: 1rem; margin-bottom: 1rem; }
        input:focus { outline: none; border-color: var(--accent); }
        .btn { width: 100%; padding: .85rem; border: none; border-radius: 8px; font-size: 1rem; font-weight: 600; cursor: pointer; background: var(--accent); color: var(--bg); }
        .btn:hover { filter: brightness(1.1); }
        .btn-link { display: inline-block; margin-top: 1rem; color: var(--accent); text-decoration: none; font-size: .9rem; background: none; border: none; cursor: pointer; padding: 0; }
        .btn-link:hover { text-decoration: underline; }
        .alert { padding: .75rem; border-radius: 8px; margin-bottom: 1rem; font-size: .9rem; }
        .alert-error { background: rgba(255,107,107,.15); color: var(--err); border: 1px solid var(--err); }
        .alert-success { background: rgba(0,212,170,.15); color: var(--accent); border: 1px solid var(--accent); }
        .links { text-align: center; margin-top: 1rem; }
        .btn-landing { position: fixed; top: 1rem; right: 1rem; padding: .5rem 1rem; background: var(--accent); color: var(--bg); border-radius: 8px; font-weight: 600; font-size: .9rem; text-decoration: none; z-index: 10; }
        .btn-landing:hover { filter: brightness(1.1); }
    </style>
</head>
<body>
    <a href="index.php?action=landing" class="btn-landing">Ir a Inicio</a>
    <div class="card">
        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div> <!--para mensajes de error -->
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div> <!--Para mensajes de éxito -->
        <?php endif; ?>
        <?= $content ?? '' ?>
    </div>
</body>
</html>

        <!--Resumen: ¿Qué hace layout.php?
Proporciona la estructura HTML completa + todos los estilos CSS.
Centra una tarjeta oscura en pantalla.
Muestra automáticamente mensajes de error o éxito si la vista los envía ($error o $success).
Inserta el contenido real de cada página en $content.
Usa variables como $pageTitle para personalizar el título. -->