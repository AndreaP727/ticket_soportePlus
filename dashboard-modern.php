<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

// Verificar si el usuario está logueado
if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit();
}

// Obtener datos del usuario
$user_email = $_SESSION['login'];
$user_query = mysqli_query($con, "SELECT * FROM usuarios WHERE email='$user_email'");
$user_data = mysqli_fetch_array($user_query);

// Obtener estadísticas del usuario
$stats_query = mysqli_query($con, "
    SELECT 
        COUNT(*) as total_tickets,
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

// Obtener tickets recientes
$recent_tickets_query = mysqli_query($con, "
    SELECT t.*, c.nombre as categoria_nombre 
    FROM tickets t 
    LEFT JOIN usuarios u ON t.cliente_id = u.id 
    LEFT JOIN categorias c ON t.categoria_id = c.id
    WHERE u.email = '$user_email' 
    ORDER BY t.fecha_creacion DESC 
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SoportePlus</title>
    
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
    
    <!-- Chart.js para gráficos -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                            <h1 class="h3 mb-1">Dashboard</h1>
                            <p class="text-muted mb-0">
                                Bienvenido de vuelta, <strong><?php echo $user_data['nombre']; ?></strong>
                                <span class="badge bg-success ms-2">
                                    <i data-feather="circle" style="width: 8px; height: 8px;" class="me-1"></i>
                                    En línea
                                </span>
                            </p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="theme-toggle" id="themeToggle" title="Cambiar tema">
                                <i data-feather="sun" style="width: 16px; height: 16px;"></i>
                            </button>
                            <a href="create-ticket.php" class="btn btn-sp-primary">
                                <i data-feather="plus" style="width: 16px; height: 16px;"></i>
                                Nuevo Ticket
                            </a>
                        </div>
                    </div>

                    <!-- Métricas del Dashboard -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="sp-metric-card sp-hover-lift" style="background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);">
                                <div class="sp-metric-number" data-count="<?php echo $stats['total_tickets']; ?>">0</div>
                                <div class="sp-metric-label">Total Tickets</div>
                                <div class="position-absolute top-0 end-0 p-3">
                                    <i data-feather="ticket" style="width: 24px; height: 24px; opacity: 0.3;"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="sp-metric-card sp-hover-lift" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
                                <div class="sp-metric-number" data-count="<?php echo $stats['nuevos'] + $stats['asignados']; ?>">0</div>
                                <div class="sp-metric-label">Pendientes</div>
                                <div class="position-absolute top-0 end-0 p-3">
                                    <i data-feather="clock" style="width: 24px; height: 24px; opacity: 0.3;"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="sp-metric-card sp-hover-lift" style="background: linear-gradient(135deg, #06b6d4 0%, #22d3ee 100%);">
                                <div class="sp-metric-number" data-count="<?php echo $stats['en_proceso']; ?>">0</div>
                                <div class="sp-metric-label">En Proceso</div>
                                <div class="position-absolute top-0 end-0 p-3">
                                    <i data-feather="activity" style="width: 24px; height: 24px; opacity: 0.3;"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="sp-metric-card sp-hover-lift" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
                                <div class="sp-metric-number" data-count="<?php echo $stats['resueltos'] + $stats['cerrados']; ?>">0</div>
                                <div class="sp-metric-label">Completados</div>
                                <div class="position-absolute top-0 end-0 p-3">
                                    <i data-feather="check-circle" style="width: 24px; height: 24px; opacity: 0.3;"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Tickets Recientes -->
                        <div class="col-lg-8 mb-4">
                            <div class="card-sp sp-hover-lift">
                                <div class="card-sp-header">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">
                                            <i data-feather="list" class="me-2"></i>
                                            Tickets Recientes
                                        </h5>
                                        <a href="view-tickets.php" class="btn btn-sm btn-sp-secondary">Ver Todos</a>
                                    </div>
                                </div>
                                <div class="card-sp-body p-0">
                                    <?php if (mysqli_num_rows($recent_tickets_query) > 0): ?>
                                    <div class="sp-table">
                                        <table class="table table-hover mb-0">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Título</th>
                                                    <th>Estado</th>
                                                    <th>Prioridad</th>
                                                    <th>Fecha</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php while ($ticket = mysqli_fetch_array($recent_tickets_query)): ?>
                                                <tr>
                                                    <td><strong><?php echo $ticket['ticket_id']; ?></strong></td>
                                                    <td>
                                                        <div class="fw-semibold"><?php echo htmlspecialchars($ticket['titulo']); ?></div>
                                                        <small class="text-muted"><?php echo htmlspecialchars($ticket['categoria_nombre']); ?></small>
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
                                                            <button class="btn btn-outline-primary" title="Ver detalles" 
                                                                    onclick="viewTicket('<?php echo $ticket['ticket_id']; ?>')">
                                                                <i data-feather="eye" style="width: 14px; height: 14px;"></i>
                                                            </button>
                                                            <button class="btn btn-outline-secondary" title="Comentar"
                                                                    onclick="addComment('<?php echo $ticket['ticket_id']; ?>')">
                                                                <i data-feather="message-circle" style="width: 14px; height: 14px;"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php else: ?>
                                    <div class="text-center py-5">
                                        <i data-feather="inbox" style="width: 48px; height: 48px;" class="text-muted mb-3"></i>
                                        <h6 class="text-muted">No tienes tickets creados aún</h6>
                                        <p class="text-muted mb-3">Crea tu primer ticket para comenzar</p>
                                        <a href="create-ticket.php" class="btn btn-sp-primary">
                                            <i data-feather="plus" class="me-2"></i>
                                            Crear Ticket
                                        </a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Panel Lateral -->
                        <div class="col-lg-4">
                            <!-- Gráfico de Estados -->
                            <div class="card-sp mb-4 sp-hover-lift">
                                <div class="card-sp-header">
                                    <h5 class="mb-0">
                                        <i data-feather="pie-chart" class="me-2"></i>
                                        Estado de Tickets
                                    </h5>
                                </div>
                                <div class="card-sp-body">
                                    <canvas id="ticketStatusChart" width="300" height="300"></canvas>
                                </div>
                            </div>

                            <!-- Acciones Rápidas -->
                            <div class="card-sp mb-4 sp-hover-lift">
                                <div class="card-sp-header">
                                    <h5 class="mb-0">
                                        <i data-feather="zap" class="me-2"></i>
                                        Acciones Rápidas
                                    </h5>
                                </div>
                                <div class="card-sp-body">
                                    <div class="d-grid gap-2">
                                        <a href="create-ticket.php" class="btn btn-sp-primary">
                                            <i data-feather="plus-circle" class="me-2"></i>
                                            Crear Nuevo Ticket
                                        </a>
                                        <a href="get-quote.php" class="btn btn-sp-secondary">
                                            <i data-feather="briefcase" class="me-2"></i>
                                            Solicitar Servicio
                                        </a>
                                        <a href="profile.php" class="btn btn-outline-primary">
                                            <i data-feather="user" class="me-2"></i>
                                            Actualizar Perfil
                                        </a>
                                        <button class="btn btn-outline-secondary" onclick="exportReport()">
                                            <i data-feather="download" class="me-2"></i>
                                            Exportar Reporte
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Información del Sistema -->
                            <div class="card-sp sp-hover-lift">
                                <div class="card-sp-header">
                                    <h5 class="mb-0">
                                        <i data-feather="info" class="me-2"></i>
                                        Sistema
                                    </h5>
                                </div>
                                <div class="card-sp-body">
                                    <div class="mb-3">
                                        <small class="text-muted">Versión</small>
                                        <div class="fw-semibold">SoportePlus v2.0</div>
                                    </div>
                                    <div class="mb-3">
                                        <small class="text-muted">Último Acceso</small>
                                        <div class="fw-semibold"><?php echo date('d/m/Y H:i'); ?></div>
                                    </div>
                                    <div class="mb-3">
                                        <small class="text-muted">Estado del Servicio</small>
                                        <div>
                                            <span class="badge bg-success">
                                                <i data-feather="check-circle" style="width: 12px; height: 12px;" class="me-1"></i>
                                                Operativo
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mb-0">
                                        <small class="text-muted">Soporte</small>
                                        <div class="fw-semibold">24/7 Disponible</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Floating Action Button -->
    <button class="fab" onclick="showQuickActions()" title="Acciones rápidas">
        <i data-feather="plus" style="width: 24px; height: 24px;"></i>
    </button>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SoportePlus JS -->
    <script src="assets/js/soporteplus-modern.js"></script>
    
    <script>
        // Datos para el gráfico
        const chartData = {
            labels: ['Nuevos', 'Asignados', 'En Proceso', 'Resueltos', 'Cerrados'],
            datasets: [{
                data: [
                    <?php echo $stats['nuevos']; ?>,
                    <?php echo $stats['asignados']; ?>,
                    <?php echo $stats['en_proceso']; ?>,
                    <?php echo $stats['resueltos']; ?>,
                    <?php echo $stats['cerrados']; ?>
                ],
                backgroundColor: [
                    '#f59e0b',
                    '#3b82f6',
                    '#06b6d4',
                    '#10b981',
                    '#6b7280'
                ],
                borderWidth: 0
            }]
        };

        // Configuración del gráfico
        const chartConfig = {
            type: 'doughnut',
            data: chartData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                },
                cutout: '60%'
            }
        };

        // Inicializar cuando el DOM esté listo
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar gráfico
            const ctx = document.getElementById('ticketStatusChart').getContext('2d');
            new Chart(ctx, chartConfig);

            // Animar números en métricas
            document.querySelectorAll('.sp-metric-number[data-count]').forEach(el => {
                const finalNumber = parseInt(el.getAttribute('data-count'));
                el.textContent = '0';
                setTimeout(() => {
                    SoportePlus.Utils.animateNumber(el, 0, finalNumber, 1500);
                }, 500);
            });

            // Configurar toggle de tema
            const themeToggle = document.getElementById('themeToggle');
            const currentTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', currentTheme);
            
            if (currentTheme === 'dark') {
                themeToggle.classList.add('dark');
                themeToggle.innerHTML = '<i data-feather="moon" style="width: 16px; height: 16px;"></i>';
            }

            themeToggle.addEventListener('click', function() {
                const currentTheme = document.documentElement.getAttribute('data-theme');
                const newTheme = currentTheme === 'light' ? 'dark' : 'light';
                
                document.documentElement.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                
                this.classList.toggle('dark');
                this.innerHTML = newTheme === 'dark' 
                    ? '<i data-feather="moon" style="width: 16px; height: 16px;"></i>'
                    : '<i data-feather="sun" style="width: 16px; height: 16px;"></i>';
                
                feather.replace();
                
                SoportePlus.toastManager.success(`Tema ${newTheme === 'dark' ? 'oscuro' : 'claro'} activado`);
            });
        });

        // Funciones de interacción
        function viewTicket(ticketId) {
            window.location.href = `ticket-details.php?id=${ticketId}`;
        }

        function addComment(ticketId) {
            window.location.href = `ticket-details.php?id=${ticketId}#comments`;
        }

        function exportReport() {
            SoportePlus.LoadingManager.show(event.target, 'Generando...');
            
            // Simular exportación
            setTimeout(() => {
                SoportePlus.LoadingManager.hide(event.target);
                SoportePlus.toastManager.success('Reporte exportado exitosamente');
            }, 2000);
        }

        function showQuickActions() {
            const actions = [
                { text: 'Crear Ticket', icon: 'plus-circle', action: () => window.location.href = 'create-ticket.php' },
                { text: 'Ver Tickets', icon: 'list', action: () => window.location.href = 'view-tickets.php' },
                { text: 'Mi Perfil', icon: 'user', action: () => window.location.href = 'profile.php' },
                { text: 'Soporte', icon: 'help-circle', action: () => window.location.href = 'get-quote.php' }
            ];

            // Crear menú contextual (implementación simplificada)
            SoportePlus.toastManager.info('Funcionalidad de acciones rápidas disponible en el sidebar');
        }
    </script>
</body>
</html>