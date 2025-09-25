<?php
session_start();
include("dbconnection.php");
include("checklogin.php");
check_login();

// Obtener filtros
$estado_filter = isset($_GET['estado']) ? $_GET['estado'] : '';
$prioridad_filter = isset($_GET['prioridad']) ? $_GET['prioridad'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Construir consulta con filtros
$user_email = $_SESSION['login'];
$where_conditions = ["u.email = '$user_email'"];

if ($estado_filter) {
    $where_conditions[] = "t.estado = '$estado_filter'";
}
if ($prioridad_filter) {
    $where_conditions[] = "t.prioridad = '$prioridad_filter'";
}
if ($search) {
    $search_escaped = mysqli_real_escape_string($con, $search);
    $where_conditions[] = "(t.titulo LIKE '%$search_escaped%' OR t.descripcion LIKE '%$search_escaped%' OR t.ticket_id LIKE '%$search_escaped%')";
}

$where_clause = implode(' AND ', $where_conditions);

// Consulta principal
$tickets_query = mysqli_query($con, "
    SELECT t.*, c.nombre as categoria_nombre, u.nombre as cliente_nombre
    FROM tickets t 
    LEFT JOIN usuarios u ON t.cliente_id = u.id 
    LEFT JOIN categorias c ON t.categoria_id = c.id
    WHERE $where_clause
    ORDER BY t.fecha_creacion DESC
");

// Obtener estadísticas
$stats_query = mysqli_query($con, "
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN estado = 'nuevo' THEN 1 ELSE 0 END) as nuevos,
        SUM(CASE WHEN estado = 'asignado' THEN 1 ELSE 0 END) as asignados,
        SUM(CASE WHEN estado = 'proceso' THEN 1 ELSE 0 END) as en_proceso,
        SUM(CASE WHEN estado = 'resuelto' THEN 1 ELSE 0 END) as resueltos,
        SUM(CASE WHEN estado = 'cerrado' THEN 1 ELSE 0 END) as cerrados
    FROM tickets t 
    LEFT JOIN usuarios u ON t.cliente_id = u.id 
    WHERE u.email = '$user_email'
");
$stats = mysqli_fetch_array($stats_query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Tickets - SoportePlus</title>
    
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS Moderno de SoportePlus -->
    <link href="assets/css/soporteplus-modern.css" rel="stylesheet">
</head>
<body data-theme="light">
    <!-- Header Moderno -->
    <?php include("header-modern.php"); ?>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Moderno -->
            <div class="col-md-3 col-lg-2 px-0">
                <?php include("leftbar-modern.php"); ?>
            </div>
            
            <!-- Contenido Principal -->
            <div class="col-md-9 col-lg-10">
                <div class="sp-main-content">
                    
                    <!-- Encabezado de Página -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="h3 mb-1">Mis Tickets</h1>
                            <p class="text-muted mb-0">Gestiona y da seguimiento a tus solicitudes de soporte</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-secondary" onclick="exportTickets()">
                                <i data-feather="download" style="width: 16px; height: 16px;"></i>
                                Exportar
                            </button>
                            <a href="create-ticket.php" class="btn btn-sp-primary">
                                <i data-feather="plus" style="width: 16px; height: 16px;"></i>
                                Nuevo Ticket
                            </a>
                        </div>
                    </div>

                    <!-- Estadísticas Rápidas -->
                    <div class="row mb-4">
                        <div class="col-md-2 col-6 mb-3">
                            <div class="card-sp text-center sp-hover-scale">
                                <div class="card-sp-body py-3">
                                    <div class="h4 mb-1 sp-text-primary"><?php echo $stats['total']; ?></div>
                                    <small class="text-muted">Total</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="card-sp text-center sp-hover-scale">
                                <div class="card-sp-body py-3">
                                    <div class="h4 mb-1 text-warning"><?php echo $stats['nuevos']; ?></div>
                                    <small class="text-muted">Nuevos</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="card-sp text-center sp-hover-scale">
                                <div class="card-sp-body py-3">
                                    <div class="h4 mb-1 text-info"><?php echo $stats['asignados']; ?></div>
                                    <small class="text-muted">Asignados</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="card-sp text-center sp-hover-scale">
                                <div class="card-sp-body py-3">
                                    <div class="h4 mb-1 sp-text-secondary"><?php echo $stats['en_proceso']; ?></div>
                                    <small class="text-muted">En Proceso</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="card-sp text-center sp-hover-scale">
                                <div class="card-sp-body py-3">
                                    <div class="h4 mb-1 sp-text-success"><?php echo $stats['resueltos']; ?></div>
                                    <small class="text-muted">Resueltos</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="card-sp text-center sp-hover-scale">
                                <div class="card-sp-body py-3">
                                    <div class="h4 mb-1 text-secondary"><?php echo $stats['cerrados']; ?></div>
                                    <small class="text-muted">Cerrados</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filtros y Búsqueda -->
                    <div class="card-sp mb-4">
                        <div class="card-sp-body">
                            <form method="GET" id="filterForm" class="row g-3 align-items-end">
                                
                                <!-- Búsqueda -->
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i data-feather="search" style="width: 14px; height: 14px;" class="me-1"></i>
                                        Buscar
                                    </label>
                                    <div class="position-relative">
                                        <input type="text" 
                                               class="form-control" 
                                               name="search" 
                                               value="<?php echo htmlspecialchars($search); ?>"
                                               placeholder="ID, título o descripción...">
                                        <i data-feather="search" class="position-absolute top-50 end-0 translate-middle-y me-3 text-muted" style="width: 16px; height: 16px;"></i>
                                    </div>
                                </div>

                                <!-- Estado -->
                                <div class="col-md-2">
                                    <label class="form-label">Estado</label>
                                    <select class="form-select" name="estado">
                                        <option value="">Todos</option>
                                        <option value="nuevo" <?php echo $estado_filter == 'nuevo' ? 'selected' : ''; ?>>Nuevo</option>
                                        <option value="asignado" <?php echo $estado_filter == 'asignado' ? 'selected' : ''; ?>>Asignado</option>
                                        <option value="proceso" <?php echo $estado_filter == 'proceso' ? 'selected' : ''; ?>>En Proceso</option>
                                        <option value="resuelto" <?php echo $estado_filter == 'resuelto' ? 'selected' : ''; ?>>Resuelto</option>
                                        <option value="cerrado" <?php echo $estado_filter == 'cerrado' ? 'selected' : ''; ?>>Cerrado</option>
                                    </select>
                                </div>

                                <!-- Prioridad -->
                                <div class="col-md-2">
                                    <label class="form-label">Prioridad</label>
                                    <select class="form-select" name="prioridad">
                                        <option value="">Todas</option>
                                        <option value="baja" <?php echo $prioridad_filter == 'baja' ? 'selected' : ''; ?>>Baja</option>
                                        <option value="media" <?php echo $prioridad_filter == 'media' ? 'selected' : ''; ?>>Media</option>
                                        <option value="alta" <?php echo $prioridad_filter == 'alta' ? 'selected' : ''; ?>>Alta</option>
                                        <option value="critica" <?php echo $prioridad_filter == 'critica' ? 'selected' : ''; ?>>Crítica</option>
                                    </select>
                                </div>

                                <!-- Botones -->
                                <div class="col-md-2">
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-sp-primary flex-fill">
                                            <i data-feather="filter" style="width: 14px; height: 14px;"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary" onclick="clearFilters()">
                                            <i data-feather="x" style="width: 14px; height: 14px;"></i>
                                        </button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>

                    <!-- Lista de Tickets -->
                    <div class="card-sp">
                        <div class="card-sp-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i data-feather="list" class="me-2"></i>
                                    Lista de Tickets
                                    <span class="badge bg-primary ms-2"><?php echo mysqli_num_rows($tickets_query); ?></span>
                                </h5>
                            </div>
                        </div>
                        <div class="card-sp-body p-0">
                            
                            <?php if (mysqli_num_rows($tickets_query) > 0): ?>
                                <?php while ($ticket = mysqli_fetch_array($tickets_query)): ?>
                                <div class="border-bottom p-4 sp-hover-lift">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <h6 class="mb-0 me-3"><?php echo htmlspecialchars($ticket['titulo']); ?></h6>
                                                <span class="badge-sp badge-sp-<?php echo $ticket['estado']; ?> me-2">
                                                    <?php echo ucfirst($ticket['estado']); ?>
                                                </span>
                                                <span class="badge-sp badge-sp-<?php echo $ticket['prioridad']; ?>">
                                                    <?php echo ucfirst($ticket['prioridad']); ?>
                                                </span>
                                            </div>
                                            <div class="d-flex align-items-center text-muted small mb-2">
                                                <strong class="sp-text-primary me-3"><?php echo $ticket['ticket_id']; ?></strong>
                                                <i data-feather="calendar" style="width: 14px; height: 14px;" class="me-1"></i>
                                                <?php echo date('d/m/Y H:i', strtotime($ticket['fecha_creacion'])); ?>
                                                <?php if ($ticket['categoria_nombre']): ?>
                                                <span class="ms-3">
                                                    <i data-feather="folder" style="width: 14px; height: 14px;" class="me-1"></i>
                                                    <?php echo htmlspecialchars($ticket['categoria_nombre']); ?>
                                                </span>
                                                <?php endif; ?>
                                            </div>
                                            <p class="text-muted mb-0">
                                                <?php echo substr(htmlspecialchars($ticket['descripcion']), 0, 150) . '...'; ?>
                                            </p>
                                        </div>
                                        <div class="ms-3">
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" 
                                                        onclick="viewTicket('<?php echo $ticket['ticket_id']; ?>')"
                                                        title="Ver detalles">
                                                    <i data-feather="eye" style="width: 14px; height: 14px;"></i>
                                                </button>
                                                <button class="btn btn-outline-secondary" 
                                                        onclick="addComment('<?php echo $ticket['ticket_id']; ?>')"
                                                        title="Agregar comentario">
                                                    <i data-feather="message-circle" style="width: 14px; height: 14px;"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <?php if (!empty($ticket['admin_remark'])): ?>
                                    <div class="mt-3 p-3 bg-light rounded">
                                        <div class="d-flex align-items-start">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                    <i data-feather="user" class="text-white" style="width: 16px; height: 16px;"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="fw-semibold mb-1">Respuesta del Administrador</div>
                                                <p class="mb-0"><?php echo htmlspecialchars($ticket['admin_remark']); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                            <div class="text-center py-5">
                                <i data-feather="search" style="width: 48px; height: 48px;" class="text-muted mb-3"></i>
                                <h6 class="text-muted">No se encontraron tickets</h6>
                                <p class="text-muted mb-3">
                                    <?php if ($search || $estado_filter || $prioridad_filter): ?>
                                        Intenta ajustar los filtros de búsqueda
                                    <?php else: ?>
                                        Aún no has creado ningún ticket
                                    <?php endif; ?>
                                </p>
                                <?php if (!$search && !$estado_filter && !$prioridad_filter): ?>
                                <a href="create-ticket.php" class="btn btn-sp-primary">
                                    <i data-feather="plus" class="me-2"></i>
                                    Crear Primer Ticket
                                </a>
                                <?php else: ?>
                                <button class="btn btn-outline-secondary" onclick="clearFilters()">
                                    <i data-feather="x" class="me-2"></i>
                                    Limpiar Filtros
                                </button>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SoportePlus JS -->
    <script src="assets/js/soporteplus-modern.js"></script>
    
    <script>
        // Funciones de filtros
        function clearFilters() {
            window.location.href = window.location.pathname;
        }

        // Funciones de tickets
        function viewTicket(ticketId) {
            window.location.href = `ticket-details.php?id=${ticketId}`;
        }

        function addComment(ticketId) {
            window.location.href = `ticket-details.php?id=${ticketId}#comments`;
        }

        function exportTickets() {
            SoportePlus.LoadingManager.show(event.target, 'Exportando...');
            
            // Simular exportación
            setTimeout(() => {
                SoportePlus.LoadingManager.hide(event.target);
                SoportePlus.toastManager.success('Tickets exportados exitosamente');
            }, 2000);
        }

        // Búsqueda en tiempo real
        document.querySelector('input[name="search"]').addEventListener('input', 
            SoportePlus.Utils.debounce(function(e) {
                if (e.target.value.length >= 3 || e.target.value.length === 0) {
                    document.getElementById('filterForm').submit();
                }
            }, 500)
        );

        // Inicialización
        document.addEventListener('DOMContentLoaded', function() {
            feather.replace();
        });
    </script>
</body>
</html>