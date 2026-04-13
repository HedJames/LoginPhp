<?php
$tab = $_GET['tab'] ?? 'personal';
$viewMode = $_GET['view'] ?? 'tabla';
$employees = $employees ?? [];
$stats = $stats ?? ['total' => 0, 'instructores' => 0, 'desarrolladores' => 0, 'administradores' => 0, 'asistentes' => 0];

$typeLabels = [
    'instructor' => 'Instructor',
    'desarrollador' => 'Desarrollador',
    'administrador' => 'Administrador',
    'asistente' => 'Asist. Administrativo',
];
?>
<style>
    .rrhh-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem; gap: 1rem; }
    
    .empty-state { text-align: center; padding: 2.5rem; color: var(--muted); }

    /* ===== AUDITORÍA RRHH ===== */
    .audit-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(220px, 1fr));
        gap: 1rem;
        margin: 1rem 0 1.5rem;
    }

    .audit-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 1rem;
    }

    .audit-card-title {
        font-size: 0.8rem;
        color: var(--muted);
        margin-bottom: .25rem;
    }

    .audit-card-number {
        font-size: 1.6rem;
        font-weight: 700;
        margin-bottom: .25rem;
    }

    .audit-card-desc {
        font-size: 0.75rem;
        color: var(--muted);
    }

    @media (max-width: 900px) {
        .audit-stats {
            grid-template-columns: 1fr;
        }
    }
    
</style>
<style>
    .rrhh-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem; gap: 1rem; }
    .rrhh-title h2 { margin: 0; font-size: 1.1rem; }
    .rrhh-title p { margin: .2rem 0 0; color: var(--muted); font-size: .85rem; }
    .rrhh-actions { display: flex; gap: .6rem; }
    .btn-outline { padding: .45rem .9rem; background: var(--card); border: 1px solid var(--border); color: var(--text); border-radius: 8px; cursor: pointer; font-size: .85rem; }
    .btn-primary { padding: .45rem .9rem; background: var(--accent); color: var(--bg); border: none; border-radius: 8px; cursor: pointer; font-size: .85rem; font-weight: 600; text-decoration: none; display: inline-block; }

    .sub-tabs { display: flex; gap: .5rem; margin: .5rem 0 1rem; }
    .sub-tabs a { padding: .4rem .8rem; color: var(--muted); text-decoration: none; font-size: .85rem; border-radius: 6px; }
    .sub-tabs a.active { background: var(--accent-soft); color: var(--accent); font-weight: 600; }

    .stats-grid { display: grid; grid-template-columns: repeat(5, minmax(150px, 1fr)); gap: .75rem; margin-bottom: 1rem; }
    .stat-card { background: var(--card); border: 1px solid var(--border); border-radius: 10px; padding: .85rem; min-height: 80px; }
    .stat-card .num { font-size: 1.2rem; font-weight: 700; }
    .stat-card .label { font-size: .75rem; color: var(--muted); margin-top: .25rem; line-height: 1.2; }

    .view-tabs { display: flex; gap: .6rem; margin: .25rem 0 .75rem; }
    .view-tabs a { padding: .35rem .6rem; color: var(--muted); text-decoration: none; font-size: .8rem; border-bottom: 2px solid transparent; }
    .view-tabs a.active { color: var(--accent); border-bottom-color: var(--accent); font-weight: 600; }

    .search-bar { display: grid; grid-template-columns: 1fr 180px 180px; gap: .75rem; margin-bottom: .75rem; }
    .search-bar input, .search-bar select { padding: .55rem .8rem; background: var(--bg); border: 1px solid var(--border); border-radius: 8px; color: var(--text); font-size: .85rem; }

    .employee-table { width: 100%; border-collapse: collapse; background: var(--card); border-radius: 10px; overflow: hidden; }
    .employee-table th, .employee-table td { padding: .7rem .9rem; text-align: left; border-bottom: 1px solid var(--border); font-size: .85rem; }
    .employee-table th { background: rgba(0,0,0,.2); color: var(--muted); font-weight: 600; }
    .employee-table tr:hover { background: rgba(255,255,255,.02); }
    .employee-actions { display: flex; gap: .4rem; }
    .btn-xs { padding: .3rem .6rem; font-size: .75rem; border-radius: 6px; }
    .btn-danger { border: 1px solid #a43a3a; color: #f2baba; background: transparent; }

    .empty-state { text-align: center; padding: 2.5rem; color: var(--muted); }
    @media (max-width: 1100px) {
        .stats-grid { grid-template-columns: repeat(2, minmax(150px, 1fr)); }
        .search-bar { grid-template-columns: 1fr; }
    }

</style>

<div class="rrhh-module">
    <div class="rrhh-header">
        <div class="rrhh-title">
            <h2>Recursos Humanos</h2>
            <p>Gestión de personal y empleados</p>
        </div>
        <div class="rrhh-actions">
            <button class="btn-outline">Exportar</button>
            <button type ="button" class="btn-primary" onclick="openModal()">
                Agregar Empleados
                </button>
        </div>
    </div>

    <nav class="sub-tabs">
        <a href="index.php?action=dashboard&module=rrhh&tab=personal" class="<?= $tab === 'personal' ? 'active' : '' ?>">Personal</a>
        <a href="index.php?action=dashboard&module=rrhh&tab=desempeno" class="<?= $tab === 'desempeno' ? 'active' : '' ?>">Desempeño</a>
        <a href="index.php?action=dashboard&module=rrhh&tab=objetivos" class="<?= $tab === 'objetivos' ? 'active' : '' ?>">Objetivos</a>
        <a href="index.php?action=auditoria" class="<?= $tab === 'auditoria' ? 'active' : '' ?>">Auditoría</a>
    </nav>

    <?php if ($tab === 'personal'): ?>
    <?php if (!empty($_SESSION['rrhh_success'])): ?>
        <div style="padding:.6rem .9rem; border:1px solid var(--accent); color:var(--accent); border-radius:8px; margin-bottom:.75rem;">
            <?= htmlspecialchars($_SESSION['rrhh_success']) ?>
        </div>
        <?php unset($_SESSION['rrhh_success']); ?>
    <?php endif; ?>
    <?php if (!empty($_GET['error']) && $_GET['error'] === 'duplicate'): ?>
        <div style="padding:.6rem .9rem; border:1px solid #a43a3a; color:#f2baba; border-radius:8px; margin-bottom:.75rem;">
            Se detectó un intento de registro duplicado. Revisa la auditoría.
        </div>
    <?php endif; ?>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="num"><?= $stats['total'] ?></div>
            <div class="label">Total Personal<br>Empleados registrados</div>
        </div>
        <div class="stat-card">
            <div class="num"><?= $stats['instructores'] ?></div>
            <div class="label">Instructores<br>Equipo docente</div>
        </div>
        <div class="stat-card">
            <div class="num"><?= $stats['desarrolladores'] ?></div>
            <div class="label">Desarrolladores<br>Equipo técnico</div>
        </div>
        <div class="stat-card">
            <div class="num"><?= $stats['administradores'] ?></div>
            <div class="label">Administradores<br>Personal administrativo</div>
        </div>
        <div class="stat-card">
            <div class="num"><?= $stats['asistentes'] ?></div>
            <div class="label">Asist. Administrativos<br>Personal de soporte</div>
        </div>
    </div>

    <nav class="view-tabs">
        <a href="index.php?action=dashboard&module=rrhh&view=galeria" class="<?= $viewMode === 'galeria' ? 'active' : '' ?>">Galería de Fotos</a>
        <a href="index.php?action=dashboard&module=rrhh&view=tabla" class="<?= $viewMode === 'tabla' ? 'active' : '' ?>">Tabla Detallada</a>
    </nav>

    <div class="search-bar">
        <input type="text" placeholder="Buscar por nombre, email o puesto...">
        <select><option>Todos los tipos</option><option>Instructor</option><option>Desarrollador</option><option>Administrador</option><option>Asistente</option></select>
        <select><option>Todos los estados</option><option>Activo</option><option>Inactivo</option></select>
    </div>

    <?php if ($viewMode === 'galeria'): ?>
    <div class="empty-state">La vista de galería estará disponible pronto.</div>
    <?php else: ?>
    <table class="employee-table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Tipo</th>
                <th>Puesto</th>
                <th>Departamento</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($employees)): ?>
            <tr><td colspan="7" class="empty-state">No hay empleados registrados.</td></tr>
            <?php else: ?>
            <?php foreach ($employees as $emp): ?>
            <tr>
                <td><?= htmlspecialchars($emp['name'] ?? '') ?></td>
                <td><?= htmlspecialchars($emp['email'] ?? '') ?></td>
                <td><?= htmlspecialchars($typeLabels[$emp['type'] ?? 'instructor'] ?? '') ?></td>
                <td><?= htmlspecialchars($emp['position'] ?? '') ?></td>
                <td><?= htmlspecialchars($emp['department'] ?? '') ?></td>
                <td><?= ($emp['status'] ?? 'activo') === 'activo' ? 'Activo' : 'Inactivo' ?></td>
                <td>
                    <div class="employee-actions">
                        <button
                            type="button"
                            class="btn-outline btn-xs"
                            onclick="openEditModal(this)"
                            data-id="<?= htmlspecialchars((string) ($emp['id'] ?? '')) ?>"
                            data-name="<?= htmlspecialchars($emp['name'] ?? '') ?>"
                            data-email="<?= htmlspecialchars($emp['email'] ?? '') ?>"
                            data-type="<?= htmlspecialchars($emp['type'] ?? 'instructor') ?>"
                            data-position="<?= htmlspecialchars($emp['position'] ?? '') ?>"
                            data-department="<?= htmlspecialchars($emp['department'] ?? '') ?>"
                            data-status="<?= htmlspecialchars($emp['status'] ?? 'activo') ?>"
                            data-hire-date="<?= htmlspecialchars($emp['hire_date'] ?? '') ?>"
                        >Editar</button>
                        <form method="post" action="index.php?action=eliminarEmpleado" onsubmit="return confirm('¿Eliminar este empleado?');" style="margin:0;">
                            <input type="hidden" name="id" value="<?= htmlspecialchars((string) ($emp['id'] ?? '')) ?>">
                            <button type="submit" class="btn-outline btn-xs btn-danger">Eliminar</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    <?php endif; ?>
    <?php elseif ($tab === 'desempeno'): ?>
    <div class="empty-state">Módulo de Desempeño en desarrollo.</div>
    <?php elseif ($tab === 'objetivos'): ?>
    <div class="empty-state">Módulo de Objetivos en desarrollo.</div>
    <?php endif; ?>
</div>
