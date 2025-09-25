<!-- SoportePlus - Header Moderno -->
<nav class="sp-header navbar navbar-expand-lg">
  <div class="container-fluid">
    <!-- Logo y Marca -->
    <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
      <img src="assets/img/logo.svg" alt="SoportePlus" height="32" class="me-2">
      <span class="fw-bold">SoportePlus</span>
    </a>

    <!-- Título del Sistema -->
    <div class="d-none d-md-block">
      <h6 class="mb-0 text-white-50">Sistema de Gestión de Tickets</h6>
      <small class="text-white-50">
        <?php 
        $rol_usuario = $_SESSION['rol'] ?? 'cliente';
        echo ucfirst($rol_usuario) . ' - ' . ($_SESSION['name'] ?? 'Usuario');
        ?>
      </small>
    </div>

    <!-- Botón móvil -->
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <i data-feather="menu" class="text-white"></i>
    </button>

    <!-- Navegación -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        
        <!-- Notificaciones -->
        <li class="nav-item dropdown me-3">
          <a class="nav-link position-relative" href="#" data-bs-toggle="dropdown">
            <i data-feather="bell" class="text-white"></i>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
              3
            </span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="min-width: 300px;">
            <li class="dropdown-header d-flex justify-content-between align-items-center">
              <span class="fw-bold">Notificaciones</span>
              <span class="badge bg-primary rounded-pill">3</span>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item py-2" href="#">
                <div class="d-flex">
                  <div class="flex-shrink-0">
                    <div class="bg-success rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                      <i data-feather="check" class="text-white" style="width: 16px; height: 16px;"></i>
                    </div>
                  </div>
                  <div class="flex-grow-1 ms-3">
                    <div class="fw-semibold">Ticket Resuelto</div>
                    <div class="small text-muted">TK-000005 ha sido marcado como resuelto</div>
                    <div class="small text-muted">Hace 5 minutos</div>
                  </div>
                </div>
              </a>
            </li>
            <li>
              <a class="dropdown-item py-2" href="#">
                <div class="d-flex">
                  <div class="flex-shrink-0">
                    <div class="bg-info rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                      <i data-feather="message-circle" class="text-white" style="width: 16px; height: 16px;"></i>
                    </div>
                  </div>
                  <div class="flex-grow-1 ms-3">
                    <div class="fw-semibold">Nuevo Comentario</div>
                    <div class="small text-muted">El técnico Juan agregó un comentario</div>
                    <div class="small text-muted">Hace 15 minutos</div>
                  </div>
                </div>
              </a>
            </li>
            <li>
              <a class="dropdown-item py-2" href="#">
                <div class="d-flex">
                  <div class="flex-shrink-0">
                    <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                      <i data-feather="clock" class="text-white" style="width: 16px; height: 16px;"></i>
                    </div>
                  </div>
                  <div class="flex-grow-1 ms-3">
                    <div class="fw-semibold">Ticket Asignado</div>
                    <div class="small text-muted">TK-000006 te ha sido asignado</div>
                    <div class="small text-muted">Hace 1 hora</div>
                  </div>
                </div>
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item text-center py-2" href="#">
                <small class="text-primary fw-semibold">Ver todas las notificaciones</small>
              </a>
            </li>
          </ul>
        </li>

        <!-- Búsqueda rápida -->
        <li class="nav-item me-3">
          <div class="position-relative">
            <input type="text" class="form-control form-control-sm bg-white bg-opacity-25 border-0 text-white placeholder-white-50" 
                   placeholder="Buscar tickets..." style="padding-left: 2.5rem; min-width: 200px;">
            <i data-feather="search" class="position-absolute top-50 start-0 translate-middle-y ms-2 text-white-50" style="width: 16px; height: 16px;"></i>
          </div>
        </li>

        <!-- Perfil de Usuario -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
            <img src="assets/img/user.png" alt="Usuario" class="rounded-circle me-2" width="32" height="32">
            <span class="d-none d-lg-inline text-white"><?php echo $_SESSION['name'] ?? 'Usuario'; ?></span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0">
            <li class="dropdown-header">
              <div class="d-flex align-items-center">
                <img src="assets/img/user.png" alt="Usuario" class="rounded-circle me-2" width="40" height="40">
                <div>
                  <div class="fw-bold"><?php echo $_SESSION['name'] ?? 'Usuario'; ?></div>
                  <small class="text-muted"><?php echo $_SESSION['login'] ?? 'email@ejemplo.com'; ?></small>
                </div>
              </div>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item" href="profile.php">
                <i data-feather="user" class="me-2" style="width: 16px; height: 16px;"></i>
                Mi Perfil
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="view-tickets.php">
                <i data-feather="ticket" class="me-2" style="width: 16px; height: 16px;"></i>
                Mis Tickets
              </a>
            </li>
            <li>
              <a class="dropdown-item" href="#">
                <i data-feather="settings" class="me-2" style="width: 16px; height: 16px;"></i>
                Configuración
              </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a class="dropdown-item text-danger" href="logout.php">
                <i data-feather="log-out" class="me-2" style="width: 16px; height: 16px;"></i>
                Cerrar Sesión
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Scripts para Feather Icons -->
<script>
  // Inicializar Feather Icons cuando el DOM esté listo
  document.addEventListener('DOMContentLoaded', function() {
    if (typeof feather !== 'undefined') {
      feather.replace();
    }
  });
</script>

<style>
/* Estilos específicos para el header */
.sp-header {
  background: linear-gradient(135deg, #4f46e5 0%, #8b5cf6 100%);
  box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
  border-bottom: none;
}

.sp-header .navbar-brand:hover {
  transform: scale(1.05);
  transition: transform 0.2s ease;
}

.sp-header .nav-link {
  transition: all 0.2s ease;
  border-radius: 0.5rem;
  padding: 0.5rem 0.75rem;
}

.sp-header .nav-link:hover {
  background-color: rgba(255, 255, 255, 0.1);
  transform: translateY(-1px);
}

.dropdown-menu {
  border-radius: 0.75rem;
  border: none;
  box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
}

.dropdown-item {
  transition: all 0.2s ease;
  border-radius: 0.5rem;
  margin: 0.125rem 0.5rem;
}

.dropdown-item:hover {
  background-color: #f8fafc;
  transform: translateX(4px);
}

.placeholder-white-50::placeholder {
  color: rgba(255, 255, 255, 0.5) !important;
}

/* Animación para notificaciones */
@keyframes bounce {
  0%, 20%, 53%, 80%, 100% {
    transform: translate(-50%, -50%) scale(1);
  }
  40%, 43% {
    transform: translate(-50%, -50%) scale(1.1);
  }
}

.badge.rounded-pill {
  animation: bounce 2s infinite;
}
</style>