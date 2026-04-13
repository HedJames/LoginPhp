<style>
    .audit-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem; gap:1rem; }
    .audit-header h2 { margin:0; font-size:1.05rem; }
    .audit-sub { margin:.25rem 0 0; color:var(--muted); font-size:.8rem; }
    .btn-export { padding:.4rem .8rem; border-radius:8px; border:1px solid var(--accent); color:var(--accent); text-decoration:none; font-size:.8rem; }
    .audit-stats { display:grid; grid-template-columns: repeat(3, minmax(220px, 1fr)); gap:1rem; margin:1rem 0 1.25rem; }
    .audit-card { background: var(--card); border:1px solid var(--border); border-radius:12px; padding:1rem; display:flex; gap:.75rem; align-items:flex-start; }
    .audit-card-icon { width:34px; height:34px; border-radius:10px; display:flex; align-items:center; justify-content:center; background: rgba(0, 212, 170, .12); color: var(--accent); font-size:.9rem; flex-shrink:0; }
    .audit-card-title { font-size:.75rem; color:var(--muted); margin:0; }
    .audit-card-number { font-size:1.25rem; font-weight:700; margin:.2rem 0; }
    .audit-card-desc { font-size:.72rem; color:var(--muted); margin:0; }
    .audit-search { display:flex; gap:.6rem; align-items:center; background: var(--card); border:1px solid var(--border); border-radius:8px; padding:.5rem .7rem; margin: .75rem 0 1rem; }
    .audit-search input { flex:1; background: transparent; border: none; color: var(--text); font-size:.85rem; outline: none; }
    .audit-table { width:100%; border-collapse: collapse; background: var(--card); border-radius:10px; overflow: hidden; }
    .audit-table th, .audit-table td { padding:.7rem .9rem; text-align:left; border-bottom:1px solid var(--border); font-size:.85rem; }
    .audit-table th { color: var(--muted); font-weight:600; background: rgba(0,0,0,.2); }
    .audit-empty { text-align:center; padding:1.5rem; color: var(--muted); }
    .audit-section-title { margin: 0; font-size: .95rem; }
    .audit-section-sub { margin:.25rem 0 0; color:var(--muted); font-size:.75rem; }
    @media (max-width: 900px) {
        .audit-stats { grid-template-columns: 1fr; }
    }
</style>

<div class="audit-header">
    <div>
        <h2>Auditoría de Registros Duplicados</h2>
        <p class="audit-sub">Registro de intentos de registros duplicados detectados</p>
    </div>
    <a class="btn-export" href="index.php?action=exportAuditCsv">⬇ Exportar CSV</a>
</div>

<div class="audit-stats">
    <div class="audit-card">
        <div class="audit-card-icon">!</div>
        <div>
            <div class="audit-card-title">Total de Intentos</div>
            <div class="audit-card-number"><?= $summary['total_intentos'] ?? 0 ?></div>
            <div class="audit-card-desc">Intentos de registro duplicado</div>
        </div>
    </div>
    <div class="audit-card">
        <div class="audit-card-icon">U</div>
        <div>
            <div class="audit-card-title">Empleados Afectados</div>
            <div class="audit-card-number"><?= $summary['empleados_afectados'] ?? 0 ?></div>
            <div class="audit-card-desc">Empleados con intentos duplicados</div>
        </div>
    </div>
    <div class="audit-card">
        <div class="audit-card-icon">%</div>
        <div>
            <div class="audit-card-title">Similitud Promedio</div>
            <div class="audit-card-number"><?= $summary['similitud_promedio'] ?? 'N/A' ?></div>
            <div class="audit-card-desc">Promedio de similitud detectada</div>
        </div>
    </div>
</div>

<h3 class="audit-section-title">Registro de Intentos</h3>
<p class="audit-section-sub">Historial completo de intentos de registro con rostros duplicados</p>
<div class="audit-search">
    <span style="color:var(--muted); font-size:.8rem;">🔎</span>
    <input id="auditSearchInput" type="text" placeholder="Buscar por nombre, email o admin...">
</div>

<table class="audit-table" id="auditTable">
    <thead>
        <tr>
            <th>Fecha y Hora</th>
            <th>Empleado Duplicado</th>
            <th>Similitud</th>
            <th>Intento de Registro</th>
            <th>Admin Responsable</th>
            <th>Detalles</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($logs)): ?>
            <tr><td colspan="6" class="audit-empty">No hay intentos de duplicados registrados</td></tr>
        <?php else: ?>
            <?php foreach ($logs as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['fecha_hora'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['empleado_nombre'] ?? '') ?></td>
                    <td><?= htmlspecialchars((string) ($row['similitud'] ?? 'N/A')) ?>%</td>
                    <td><?= htmlspecialchars($row['intento'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['admin'] ?? 'Sistema') ?></td>
                    <td><?= htmlspecialchars($row['detalle'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<script>
const auditInput = document.getElementById('auditSearchInput');
if (auditInput) {
    auditInput.addEventListener('input', function () {
        const value = this.value.toLowerCase();
        const rows = document.querySelectorAll('#auditTable tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(value) ? '' : 'none';
        });
    });
}
</script>