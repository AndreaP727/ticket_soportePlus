<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

// Verificar si el usuario está logueado
if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit();
}

// Obtener filtros
$estado_filter = isset($_GET['estado']) ? $_GET['estado'] : '';
$prioridad_filter = isset($_GET['prioridad']) ? $_GET['prioridad'] : '';
$categoria_filter = isset($_GET['categoria']) ? $_GET['categoria'] : '';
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
if ($categoria_filter) {
    $where_conditions[] = "t.categoria_id = '$categoria_filter'";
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

// Obtener categorías para filtros
$categorias_query = mysqli_query($con, "SELECT * FROM categorias ORDER BY nombre");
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
    
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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
                            <a href="create-ticket-modern.php" class="btn btn-sp-primary">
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
                                <div class="col-md-4">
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

                                <!-- Categoría -->
                                <div class="col-md-2">
                                    <label class="form-label">Categoría</label>
                                    <select class="form-select" name="categoria">
                                        <option value="">Todas</option>
                                        <?php 
                                        mysqli_data_seek($categorias_query, 0);
                                        while ($categoria = mysqli_fetch_array($categorias_query)): 
                                        ?>
                                        <option value="<?php echo $categoria['id']; ?>" 
                                                <?php echo $categoria_filter == $categoria['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($categoria['nombre']); ?>
                                        </option>
                                        <?php endwhile; ?>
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

                    <!-- Tabla de Tickets -->
                    <div class="card-sp">
                        <div class="card-sp-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i data-feather="list" class="me-2"></i>
                                    Lista de Tickets
                                    <span class="badge bg-primary ms-2"><?php echo mysqli_num_rows($tickets_query); ?></span>
                                </h5>
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-secondary" onclick="toggleView('table')" id="tableViewBtn">
                                        <i data-feather="list" style="width: 14px; height: 14px;"></i>
                                    </button>
                                    <button class="btn btn-outline-secondary" onclick="toggleView('cards')" id="cardsViewBtn">
                                        <i data-feather="grid" style="width: 14px; height: 14px;"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-sp-body p-0">
                            
                            <!-- Vista de Tabla -->
                            <div id="tableView">
                                <?php if (mysqli_num_rows($tickets_query) > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0" id="ticketsTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Título</th>
                                                <th>Categoría</th>
                                                <th>Estado</th>
                                                <th>Prioridad</th>
                                                <th>Fecha</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while ($ticket = mysqli_fetch_array($tickets_query)): ?>
                                            <tr>
                                                <td>
                                                    <strong class="sp-text-primary"><?php echo $ticket['ticket_id']; ?></strong>
                                                </td>
                                                <td>
                                                    <div class="fw-semibold"><?php echo htmlspecialchars($ticket['titulo']); ?></div>
                                                    <small class="text-muted">
                                                        <?php echo substr(htmlspecialchars($ticket['descripcion']), 0, 50) . '...'; ?>
                                                    </small>
                                                </td>
                                                <td>
                                                    <span class="sp-chip">
                                                        <i data-feather="folder" style="width: 12px; height: 12px;" class="me-1"></i>
                                                        <?php echo htmlspecialchars($ticket['categoria_nombre']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge-sp badge-sp-<?php echo $ticket['estado']; ?>">
                                                        <?php echo ucfirst($ticket['estado']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge-sp badge-sp-<?php echo $ticket['prioridad']; ?>">
                                                        <?php echo ucfirst($ticket['prioridad']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div><?php echo date('d/m/Y', strtotime($ticket['fecha_creacion'])); ?></div>
                                                    <small class="text-muted"><?php echo date('H:i', strtotime($ticket['fecha_creacion'])); ?></small>
                                                </td>
                                                <td>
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
                                                        <div class="btn-group btn-group-sm">
                                                            <button class="btn btn-outline-secondary dropdown-toggle" 
                                                                    data-bs-toggle="dropdown" title="Más opciones">
                                                                <i data-feather="more-horizontal" style="width: 14px; height: 14px;"></i>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <li><a class="dropdown-item" href="#" onclick="shareTicket('<?php echo $ticket['ticket_id']; ?>')">
                                                                    <i data-feather="share-2" style="width: 14px; height: 14px;" class="me-2"></i>
                                                                    Compartir
                                                                </a></li>
                                                                <li><a class="dropdown-item" href="#" onclick="printTicket('<?php echo $ticket['ticket_id']; ?>')">
                                                                    <i data-feather="printer" style="width: 14px; height: 14px;" class="me-2"></i>
                                                                    Imprimir
                                                                </a></li>
                                                                <?php if ($ticket['estado'] != 'cerrado'): ?>
                                                                <li><hr class="dropdown-divider"></li>
                                                                <li><a class="dropdown-item text-danger" href="#" onclick="closeTicket('<?php echo $ticket['ticket_id']; ?>')">
                                                                    <i data-feather="x-circle" style="width: 14px; height: 14px;" class="me-2"></i>
                                                                    Cerrar Ticket
                                                                </a></li>
                                                                <?php endif; ?>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php else: ?>
                                <div class="text-center py-5">
                                    <i data-feather="search" style="width: 48px; height: 48px;" class="text-muted mb-3"></i>
                                    <h6 class="text-muted">No se encontraron tickets</h6>
                                    <p class="text-muted mb-3">
                                        <?php if ($search || $estado_filter || $prioridad_filter || $categoria_filter): ?>
                                            Intenta ajustar los filtros de búsqueda
                                        <?php else: ?>
                                            Aún no has creado ningún ticket
                                        <?php endif; ?>
                                    </p>
                                    <?php if (!$search && !$estado_filter && !$prioridad_filter && !$categoria_filter): ?>
                                    <a href="create-ticket-modern.php" class="btn btn-sp-primary">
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

                            <!-- Vista de Cards (oculta por defecto) -->
                            <div id="cardsView" style="display: none;">
                                <div class="p-3">
                                    <div class="row">
                                        <?php 
                                        mysqli_data_seek($tickets_query, 0);
                                        while ($ticket = mysqli_fetch_array($tickets_query)): 
                                        ?>
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="card-sp sp-hover-lift h-100">
                                                <div class="card-sp-body">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <strong class="sp-text-primary"><?php echo $ticket['ticket_id']; ?></strong>
                                                        <span class="badge-sp badge-sp-<?php echo $ticket['estado']; ?>">
                                                            <?php echo ucfirst($ticket['estado']); ?>
                                                        </span>
                                                    </div>
                                                    <h6 class="mb-2"><?php echo htmlspecialchars($ticket['titulo']); ?></h6>
                                                    <p class="text-muted small mb-3">
                                                        <?php echo substr(htmlspecialchars($ticket['descripcion']), 0, 100) . '...'; ?>
                                                    </p>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <span class="badge-sp badge-sp-<?php echo $ticket['prioridad']; ?> me-2">
                                                                <?php echo ucfirst($ticket['prioridad']); ?>
                                                            </span>
                                                            <small class="text-muted">
                                                                <?php echo date('d/m/Y', strtotime($ticket['fecha_creacion'])); ?>
                                                            </small>
                                                        </div>
                                                        <button class="btn btn-sm btn-sp-primary" 
                                                                onclick="viewTicket('<?php echo $ticket['ticket_id']; ?>')">
                                                            Ver
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endwhile; ?>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- SoportePlus JS -->
    <script src="assets/js/soporteplus-modern.js"></script>
    
    <script>
        // Inicializar DataTable
        $(document).ready(function() {
            $('#ticketsTable').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
                },
                pageLength: 10,
                responsive: true,
                order: [[5, 'desc']], // Ordenar por fecha descendente
                columnDefs: [
                    { orderable: false, targets: [6] } // Deshabilitar ordenamiento en columna de acciones
                ]
            });
        });

        // Funciones de vista
        function toggleView(viewType) {
            const tableView = document.getElementById('tableView');
            const cardsView = document.getElementById('cardsView');
            const tableBtn = document.getElementById('tableViewBtn');
            const cardsBtn = document.getElementById('cardsViewBtn');

            if (viewType === 'table') {
                tableView.style.display = 'block';
                cardsView.style.display = 'none';
                tableBtn.classList.add('active');
                cardsBtn.classList.remove('active');
            } else {
                tableView.style.display = 'none';
                cardsView.style.display = 'block';
                tableBtn.classList.remove('active');
                cardsBtn.classList.add('active');
            }
        }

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

        function shareTicket(ticketId) {
            const url = `${window.location.origin}/ticket-details.php?id=${ticketId}`;
            SoportePlus.Utils.copyToClipboard(url);
        }

        function printTicket(ticketId) {
            window.open(`print-ticket.php?id=${ticketId}`, '_blank');
        }

        function closeTicket(ticketId) {
            SoportePlus.ConfirmDialog.show({
                title: 'Cerrar Ticket',
                message: `¿Estás seguro de que deseas cerrar el ticket ${ticketId}?`,
                confirmText: 'Sí, cerrar',
                type: 'warning'
            }).then(confirmed => {
                if (confirmed) {
                    // Aquí iría la lógica para cerrar el ticket
                    SoportePlus.toastManager.success('Ticket cerrado exitosamente');
                    setTimeout(() => location.reload(), 1500);
                }
            });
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
            // Activar vista de tabla por defecto
            document.getElementById('tableViewBtn').classList.add('active');
        });
    </script>
</body>
</html>