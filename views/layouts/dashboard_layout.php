<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></title>
    <style>
        :root {
            --bg: #0f0f14;
            --card: #1a1a24;
            --accent: #00d4aa;
            --accent-soft: rgba(0, 212, 170, .12);
            --text: #e8e8ed;
            --muted: #888;
            --border: #2a2a36;
        }
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; margin: 0; }

        .dashboard-shell { display: flex; min-height: 100vh; }
        .sidebar {
            width: 250px;
            background: var(--card);
            border-right: 1px solid var(--border);
            padding: 1.25rem 0.75rem;
        }
        .sidebar-title { font-weight: 700; font-size: 1.1rem; margin: 0 1rem 1rem; }
        .sidebar-section { margin: 1rem 0; }
        .sidebar-section-title {
    font-size: .75rem;
    text-transform: uppercase;
    letter-spacing: .08em;
    color: var(--muted);
    margin: .75rem 1rem .35rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    line-height: 1.2;

}

.dropdown-toggle {
    cursor: pointer;
}

.dropdown-arrow {
    font-size: .7rem;
    transition: transform .3s ease;
    margin-left: 8px;
    flex-shrink: 0;
        }
        .sidebar a {
            display: block;
            padding: .55rem 1rem;
            color: var(--text);
            text-decoration: none;
            border-radius: 8px;
            font-size: .9rem;
        }
        .sidebar a:hover { background: rgba(255,255,255,.04); }
        .sidebar a.active { background: var(--accent-soft); color: var(--accent); font-weight: 600; }

        .main { flex: 1; padding: 1.75rem 2rem; }
        .main-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem; }
        .main-title h1 { margin: 0; font-size: 1.25rem; }
        .main-title p { margin: .2rem 0 0; color: var(--muted); font-size: .9rem; }
        .user-box { display: flex; align-items: center; gap: .75rem; }
        .user-box span { font-size: .85rem; color: var(--muted); }
        .logout-btn { padding: .45rem .9rem; border: 1px solid var(--border); background: var(--card); border-radius: 8px; cursor: pointer; color: var(--text); }
        .logout-btn:hover { background: rgba(255,255,255,.04); }

        .module-tabs { display: flex; gap: .4rem; margin: .75rem 0 1.25rem; }
        .module-tabs a {
            padding: .55rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            color: var(--muted);
            border: 1px solid transparent;
            font-size: .9rem;
        }
        .module-tabs a.active {
            color: var(--accent);
            border-color: var(--accent);
            background: var(--accent-soft);
            font-weight: 600;
        }
        .dropdown-toggle{
            cursor:pointer;
            display:flex;
            justify-content: space-between;
            align-items: center;
        }
        .dropdown-arrow{
            font-size:.7rem;
            transition: transform .3s ease;
            
        }
        .dropdown-menu {
            display:none;
            margin-top:.3rem;

        }
         .dropdown-menu a {
          padding-left: 1.5rem;
          font-size: .85rem;

        }
        .dropdown-open .dropdown-menu{
            display:block
        }
        .dropdown-open .dropdown-arrow{
            transform: rotate(90deg);
        }
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.65);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 999;
}

.modal-box {
    background: var(--card);
    width: 650px;
    max-width: 95%;
    border-radius: 12px;
    padding: 1.5rem;
    animation: fadeIn .25s ease;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

.close-btn {
    cursor: pointer;
    color: var(--muted);
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.form-grid label {
    font-size: .8rem;
    color: var(--muted);
}

.form-grid input,
.form-grid select {
    width: 100%;
    padding: .5rem;
    background: #12121a;
    border: 1px solid var(--border);
    border-radius: 6px;
    color: var(--text);
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: .5rem;
    margin-top: 1.5rem;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

:root {
            --bg: #0f0f14;
            --card: #1a1a24;
            --accent: #00d4aa;
            --accent-soft: rgba(0, 212, 170, .12);
            --text: #e8e8ed;
            --muted: #888;
            --border: #2a2a36;
        }
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; margin: 0; }

        .dashboard-shell { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: var(--card); border-right: 1px solid var(--border); padding: 1.25rem 0.75rem; }
        .sidebar-title { font-weight: 700; font-size: 1.1rem; margin: 0 1rem 1rem; }
        .sidebar-section { margin: 1rem 0; }
        .sidebar-section-title { font-size: .75rem; text-transform: uppercase; color: var(--muted); margin: .75rem 1rem .35rem; display: flex; justify-content: space-between; align-items: center; }

        .sidebar a { display: block; padding: .55rem 1rem; color: var(--text); text-decoration: none; border-radius: 8px; font-size: .9rem; cursor: pointer; }
        .sidebar a:hover { background: rgba(255,255,255,.04); }
        .sidebar a.active { background: var(--accent-soft); color: var(--accent); font-weight: 600; }

        .main { flex: 1; padding: 1.75rem 2rem; overflow-y: auto; }
        .main-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem; }
        .main-title h1 { margin: 0; font-size: 1.25rem; }
        
        /* Estilos de Analítica (Tarjetas) */
        .analytics-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-top: 1.5rem; }
        .stat-card { background: var(--card); border: 1px solid var(--border); padding: 1.25rem; border-radius: 12px; }
        .stat-card h3 { font-size: .8rem; color: var(--muted); margin: 0; }
        .stat-value { font-size: 1.8rem; font-weight: 700; display: block; margin: .5rem 0; }
        .stat-footer { font-size: .75rem; color: var(--muted); }

        /* Contenedor de Gráficos */
        .chart-container { background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 1.5rem; margin-top: 1.5rem; }
        .chart-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
        
        .hidden { display: none; }

        /* Estilos del Modal y otros */
        .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.65); display: none; justify-content: center; align-items: center; z-index: 999; }
        .modal-box { background: var(--card); width: 600px; padding: 1.5rem; border-radius: 12px; }
        .dropdown-menu { display:none; padding-left: 1rem; }
        .dropdown-open .dropdown-menu { display: block; }
    </style>
    
</head>
<body>
    <div class="dashboard-shell">
        <aside class="sidebar">
            <div class="sidebar-title">Dashboard</div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Panel de administración</div>
                <a href="#">Email</a>
                <a href="#">Calendario</a>
                <a href="#">Usuarios</a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Comercial / CRM</div>
                <a href="#">CRM</a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Operaciones y servicio</div>
                <a href="#">Facturación</a>
            </div>

                <div class="sidebar-section <?= in_array(($currentModule ?? ''), ['rrhh','soporte','ops']) ? 'dropdown-open' : '' ?>">                <div class="sidebar-section-title dropdown-toggle" onclick ="toggleDropdown(this)">
                    Gestión Interna (RRHH & Ops)
                <span class="dropdown-arrow">▶</span>
                            </div>

        
            <div class = "dropdown-menu">
            <a href ="index.php?action=dashboard&module=rrhh"
             class="<?= ($currentModule ?? 'rrhh') === 'rrhh' ? 'active' : '' ?>">
            Gestión Humana
        </a>

        <a href="index.php?action=dashboard&module=soporte"
           class="<?= ($currentModule ?? '') === 'soporte' ? 'active' : '' ?>">
            Soporte Interno
        </a>

        <a href="index.php?action=dashboard&module=ops"
           class="<?= ($currentModule ?? '') === 'ops' ? 'active' : '' ?>">
            Operaciones
        </a>
     </div>
 </div>
            <div class="sidebar-section">
                <div class="sidebar-section-title">Sistema y seguridad</div>
<a href="index.php?action=dashboard&module=analitica"
   class="<?= ($currentModule ?? '') === 'analitica' ? 'active' : '' ?>">
   Analítica Web
</a>
                <a href="index.php?action=auditoria">Auditoría</a>
                <a href="#">Accesos</a>
                <a href="#">Config. Fiscal</a>
                <a href="#">Configuración</a>
            </div>
        </aside>

        <main class="main">
            <div class="main-header">
                <div class="main-title">
                    <h1>Gestión Interna (RRHH & OPS)</h1>
                    <p>Gestión de Recursos Humanos, soporte a talento y procesos</p>
                </div>
                <div class="user-box">
                    <span><?= htmlspecialchars($user['email'] ?? $_SESSION['email'] ?? 'Usuario') ?></span>
                    <form method="post" action="index.php?action=logout" style="margin: 0;">
                        <button type="submit" class="logout-btn">Cerrar sesión</button>
                    </form>
                </div>
            </div>
<!-- Barras de navegación del dashboard-->
            <nav class="module-tabs">
    <a href="index.php?action=dashboard&module=rrhh"
   class="<?= ($currentModule ?? 'rrhh') === 'rrhh' ? 'active' : '' ?>">
    Recursos Humanos
</a>

<a href="index.php?action=dashboard&module=soporte"
   class="<?= ($currentModule ?? '') === 'soporte' ? 'active' : '' ?>">
    Soporte
</a>

<a href="index.php?action=dashboard&module=comunidad"
   class="<?= ($currentModule ?? '') === 'comunidad' ? 'active' : '' ?>">
    Comunidad
</a>

<a href="index.php?action=auditoria"
   class="<?= ($currentModule ?? '') === 'auditoria' ? 'active' : '' ?>">
    Auditoría
</a>
            </nav>

            <?= $content ?? '' ?>
        </main>
    </div>

 <!-- agregar empleado -->
  <div id="employeeModal" class="modal-overlay">
     <div class="modal-box">
         <div class="modal-header">
         <h2 id="employeeModalTitle">Agregar Nuevo Empleado</h2>
         <span class="close-btn" onclick ="closeModal()">X  </span>
     </div> 
    <form id="employeeForm" method="post" action="index.php?action=guardarEmpleado">
        <input type="hidden" name="employee_id" id="employeeId" value="">
        <div class="form-grid"> 
           <div> 
                    <label>Nombre *</label>
                    <input type="text" name="nombre" id="employeeName" required>
           </div>
              <div>
                    <label>Email *</label>
                    <input type="email" name="email" id="employeeEmail" required>
                </div>
<div>
    <label>Fecha de Contratación *</label>
    <input type="date" name="fecha_contratacion" id="employeeHireDate" required>
</div>
                <div>
                    <label>Puesto</label>
                    <input type="text" name="puesto" id="employeePosition">
                </div>

                <div>
                    <label>Departamento</label>
                    <input type="text" name="departamento" id="employeeDepartment">
                </div>

                <div>
                    <label>Tipo</label>
                    <select name="tipo" id="employeeType">
                        <option value="instructor">Instructor</option>
                        <option value="desarrollador">Desarrollador</option>
                        <option value="administrador">Administrador</option>
                        <option value="asistente">Asistente</option>
                    </select>
                </div>

                <div>
                    <label>Estado</label>
                    <select name="estado" id="employeeStatus">
                        <option value="activo">Activo</option>
                        <option value="inactivo">Inactivo</option>
                    </select>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" onclick="closeModal()">Cancelar</button>
                <button type="submit" class="btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>
 
    <script>
        function toggleDropdown(element) {
    const parent = element.parentElement;
    parent.classList.toggle("dropdown-open");
}
function openModal(){
    const modal = document.getElementById("employeeModal");
    const form = document.getElementById("employeeForm");
    document.getElementById("employeeModalTitle").textContent = "Agregar Nuevo Empleado";
    form.action = "index.php?action=guardarEmpleado";
    document.getElementById("employeeId").value = "";
    document.getElementById("employeeName").value = "";
    document.getElementById("employeeEmail").value = "";
    document.getElementById("employeeHireDate").value = "";
    document.getElementById("employeePosition").value = "";
    document.getElementById("employeeDepartment").value = "";
    document.getElementById("employeeType").value = "instructor";
    document.getElementById("employeeStatus").value = "activo";
    modal.style.display="flex";
}
function openEditModal(button){
    const modal = document.getElementById("employeeModal");
    const form = document.getElementById("employeeForm");
    document.getElementById("employeeModalTitle").textContent = "Editar Empleado";
    form.action = "index.php?action=actualizarEmpleado";
    document.getElementById("employeeId").value = button.dataset.id || "";
    document.getElementById("employeeName").value = button.dataset.name || "";
    document.getElementById("employeeEmail").value = button.dataset.email || "";
    document.getElementById("employeeHireDate").value = button.dataset.hireDate || "";
    document.getElementById("employeePosition").value = button.dataset.position || "";
    document.getElementById("employeeDepartment").value = button.dataset.department || "";
    document.getElementById("employeeType").value = button.dataset.type || "instructor";
    document.getElementById("employeeStatus").value = button.dataset.status || "activo";
    modal.style.display="flex";
}
function closeModal(){
        document.getElementById("employeeModal").style.display="none";

}
</script>
</body>
</html>
