<?php
$pageTitle = 'Cambio de contraseña';
ob_start();
?>
<h1>Cambio de Contraseña Obligatorio</h1>
<p style="margin-top:-.75rem; color:var(--muted); font-size:.85rem;">
    Por seguridad, debes cambiar tu contraseña temporal antes de continuar.
</p>
<form method="post" action="index.php?action=update-password">
    <label for="email">Correo electrónico</label>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" readonly>

    <label for="new_password">Nueva contraseña</label>
    <input type="password" id="new_password" name="new_password" required autocomplete="new-password">

    <label for="confirm_password">Confirmar contraseña</label>
    <input type="password" id="confirm_password" name="confirm_password" required autocomplete="new-password">

    <div style="margin:-.25rem 0 1rem;">
        <div style="display:flex; justify-content:space-between; font-size:.8rem; color:var(--muted);">
            <span>Fortaleza de la contraseña</span>
            <span id="strengthLabel">Débil</span>
        </div>
        <div style="height:6px; background:#222; border-radius:999px; overflow:hidden; margin-top:.4rem;">
            <div id="strengthBar" style="height:100%; width:0%; background:#ff6b6b;"></div>
        </div>
        <ul style="list-style:none; padding:0; margin:.6rem 0 0; font-size:.8rem; color:var(--muted);">
            <li id="ruleLen">• Al menos 8 caracteres</li>
            <li id="ruleLower">• Una letra minúscula</li>
            <li id="ruleUpper">• Una letra mayúscula</li>
            <li id="ruleNumber">• Un número</li>
            <li id="ruleSpecial">• Un carácter especial (!@#$%^&*)</li>
        </ul>
    </div>

    <button type="submit" class="btn">Cambiar Contraseña</button>
</form>
<script>
const passInput = document.getElementById('new_password');
const bar = document.getElementById('strengthBar');
const label = document.getElementById('strengthLabel');
const rules = {
  len: document.getElementById('ruleLen'),
  lower: document.getElementById('ruleLower'),
  upper: document.getElementById('ruleUpper'),
  number: document.getElementById('ruleNumber'),
  special: document.getElementById('ruleSpecial'),
};

function updateRule(el, ok) {
  el.style.color = ok ? '#00d4aa' : 'var(--muted)';
}

function updateStrength(value) {
  const len = value.length >= 8;
  const lower = /[a-z]/.test(value);
  const upper = /[A-Z]/.test(value);
  const number = /[0-9]/.test(value);
  const special = /[!@#$%^&*]/.test(value);
  const score = [len, lower, upper, number, special].filter(Boolean).length;

  updateRule(rules.len, len);
  updateRule(rules.lower, lower);
  updateRule(rules.upper, upper);
  updateRule(rules.number, number);
  updateRule(rules.special, special);

  const percent = (score / 5) * 100;
  bar.style.width = percent + '%';
  if (score <= 2) {
    bar.style.background = '#ff6b6b';
    label.textContent = 'Débil';
  } else if (score <= 4) {
    bar.style.background = '#f59e0b';
    label.textContent = 'Media';
  } else {
    bar.style.background = '#00d4aa';
    label.textContent = 'Fuerte';
  }
}

if (passInput) {
  passInput.addEventListener('input', e => updateStrength(e.target.value));
}
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
