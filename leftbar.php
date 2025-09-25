<!-- SoportePlus - Sidebar Moderno -->
<div class="sp-sidebar d-flex flex-column">
  
  <!-- Perfil de Usuario -->
  <div class="p-4 border-bottom">
    <div class="d-flex align-items-center">
      <div class="position-relative">
        <img src="assets/img/user.png" alt="Usuario" class="rounded-circle" width="48" height="48">
        <span class="position-absolute bottom-0 end-0 bg-success border border-2 border-white rounded-circle" 
              style="width: 12px; height: 12px;" title="En línea"></span>
      </div>
      <div class="ms-3 flex-grow-1">
        <div class="fw-semibold text-gray-800"><?php echo $_SESSION['name'] ?? 'Usuario'; ?></div>
        <div class="small text-muted"><?php echo ucfirst($_SESSION['rol'] ?? 'cliente'); ?></div>
        <div class="small">
          <span class="badge bg-success bg-opacity-10 text-success">
            <i data-feather="circle" style="width: 8px; height: 8px;" class="me-1"></i>
            En línea
          </span>
        </div>
      </div>
    </div>
  </div>

  <!-- Navegación Principal -->
  <div class="flex-grow-1 p-3">
    <div class="mb-3">
      <small class="text-muted text-uppercase fw-bold px-3" style="font-size: 0.75rem; letter-spacing: 0.05em;">
        Menú Principal
      </small>
    </div>
    
    <nav class="nav flex-column">
      <!-- Dashboard -->
      <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>" 
         href="dashboard.php">
        <i data-feather="home" style="width: 18px; height: 18px;"></i>
        <span>Dashboard</span>
      </a>

      <!-- Crear Ticket -->
      <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'create-ticket.php') ? 'active' : ''; ?>" 
         href="create-ticket.php">
        <i data-feather="plus-circle" style="width: 18px; height: 18px;"></i>
        <span>Crear Ticket</span>
      </a>

      <!-- Ver Tickets -->
      <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'view-tickets.php') ? 'active' : ''; ?>" 
         href="view-tickets.php">
        <i data-feather="list" style="width: 18px; height: 18px;"></i>
        <span>Mis Tickets</span>
        <?php
        // Mostrar contador de tickets activos
        if (isset($_SESSION['login'])) {
          $user_tickets = mysqli_query($con, "SELECT COUNT(*) as total FROM tickets t 
                                             LEFT JOIN usuarios u ON t.cliente_id = u.id 
                                             WHERE u.email = '{$_SESSION['login']}' 
                                             AND t.estado NOT IN ('cerrado')");
          if ($user_tickets) {
            $count = mysqli_fetch_array($user_tickets)['total'];
            if ($count > 0) {
              echo "<span class='badge bg-primary rounded-pill ms-auto'>$count</span>";
            }
          }
        }
        ?>
      </a>

      <!-- Solicitar Servicio -->
      <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'get-quote.php') ? 'active' : ''; ?>" 
         href="get-quote.php">
        <i data-feather="briefcase" style="width: 18px; height: 18px;"></i>
        <span>Solicitar Servicio</span>
      </a>
    </nav>

    <!-- Sección de Cuenta -->
    <div class="mt-4 mb-3">
      <small class="text-muted text-uppercase fw-bold px-3" style="font-size: 0.75rem; letter-spacing: 0.05em;">
        Mi Cuenta
      </small>
    </div>
    
    <nav class="nav flex-column">
      <!-- Perfil -->
      <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'profile.php') ? 'active' : ''; ?>" 
         href="profile.php">
        <i data-feather="user" style="width: 18px; height: 18px;"></i>
        <span>Mi Perfil</span>
      </a>

      <!-- Cambiar Contraseña -->
      <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'change-password.php') ? 'active' : ''; ?>" 
         href="change-password.php">
        <i data-feather="lock" style="width: 18px; height: 18px;"></i>
        <span>Cambiar Contraseña</span>
      </a>

      <!-- Configuración -->
      <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#settingsModal">
        <i data-feather="settings" style="width: 18px; height: 18px;"></i>
        <span>Configuración</span>
      </a>
    </nav>

    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'admin'): ?>
    <!-- Sección Administrativa (solo para admins) -->
    <div class="mt-4 mb-3">
      <small class="text-muted text-uppercase fw-bold px-3" style="font-size: 0.75rem; letter-spacing: 0.05em;">
        Administración
      </small>
    </div>
    
    <nav class="nav flex-column">
      <a class="nav-link" href="admin/manage-tickets.php">
        <i data-feather="clipboard" style="width: 18px; height: 18px;"></i>
        <span>Gestionar Tickets</span>
      </a>
      
      <a class="nav-link" href="admin/manage-users.php">
        <i data-feather="users" style="width: 18px; height: 18px;"></i>
        <span>Gestionar Usuarios</span>
      </a>
      
      <a class="nav-link" href="admin/user-access-log.php">
        <i data-feather="activity" style="width: 18px; height: 18px;"></i>
        <span>Registro de Accesos</span>
      </a>
    </nav>
    <?php endif; ?>
  </div>

  <!-- Footer del Sidebar -->
  <div class="p-3 border-top">
    <div class="d-flex align-items-center justify-content-between">
      <div>
        <small class="text-muted">SoportePlus v2.0</small>
      </div>
      <div>
        <a href="logout.php" class="btn btn-outline-danger btn-sm" title="Cerrar Sesión">
          <i data-feather="log-out" style="width: 14px; height: 14px;"></i>
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Modal de Configuración -->
<div class="modal fade" id="settingsModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i data-feather="settings" class="me-2"></i>
          Configuración
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Tema</label>
          <select class="form-select" id="themeSelector">
            <option value="light">Claro</option>
            <option value="dark">Oscuro</option>
            <option value="auto">Automático</option>
          </select>
        </div>
        
        <div class="mb-3">
          <label class="form-label">Notificaciones</label>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
            <label class="form-check-label" for="emailNotifications">
              Notificaciones por email
            </label>
          </div>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="pushNotifications" checked>
            <label class="form-check-label" for="pushNotifications">
              Notificaciones push
            </label>
          </div>
        </div>
        
        <div class="mb-3">
          <label class="form-label">Idioma</label>
          <select class="form-select">
            <option value="es" selected>Español</option>
            <option value="en">English</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary">Guardar Cambios</button>
      </div>
    </div>
  </div>
</div>

<script>
// Inicializar Feather Icons
document.addEventListener('DOMContentLoaded', function() {
  if (typeof feather !== 'undefined') {
    feather.replace();
  }
});

// Manejar configuración de tema
document.getElementById('themeSelector')?.addEventListener('change', function() {
  const theme = this.value;
  // Aquí se implementaría el cambio de tema
  console.log('Tema cambiado a:', theme);
});
</script>

<style>
/* Estilos específicos para el sidebar */
.sp-sidebar {
  background: white;
  box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
  border-right: 1px solid #e5e7eb;
  min-height: calc(100vh - 80px);
}

.sp-sidebar .nav-link {
  color: #6b7280;
  padding: 1rem 1.5rem;
  border-radius: 0.5rem;
  margin: 0.25rem 1rem;
  transition: all 0.2s ease-in-out;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.sp-sidebar .nav-link:hover {
  background-color: #f3f4f6;
  color: #4f46e5;
  transform: translateX(4px);
}

.sp-sidebar .nav-link.active {
  background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%);
  color: white;
}
</style>