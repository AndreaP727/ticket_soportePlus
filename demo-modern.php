<?php
session_start();
// Simular datos de sesión para la demo
if (!isset($_SESSION['name'])) {
    $_SESSION['name'] = 'Carlos López';
    $_SESSION['login'] = 'cliente1@empresa.com';
    $_SESSION['rol'] = 'cliente';
    $_SESSION['id'] = 1;
}
include("dbconnection.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoportePlus - Demo Moderno</title>
    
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
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body>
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
                            <p class="text-muted mb-0">Bienvenido de vuelta, <?php echo $_SESSION['name']; ?></p>
                        </div>
                        <div>
                            <button class="btn btn-sp-primary">
                                <i data-feather="plus" style="width: 16px; height: 16px;"></i>
                                Nuevo Ticket
                            </button>
                        </div>
                    </div>

                    <!-- Métricas del Dashboard -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="sp-metric-card" style="background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);">
                                <div class="sp-metric-number">5</div>
                                <div class="sp-metric-label">Total Tickets</div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="sp-metric-card" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
                                <div class="sp-metric-number">2</div>
                                <div class="sp-metric-label">Pendientes</div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="sp-metric-card" style="background: linear-gradient(135deg, #06b6d4 0%, #22d3ee 100%);">
                                <div class="sp-metric-number">1</div>
                                <div class="sp-metric-label">En Proceso</div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="sp-metric-card" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
                                <div class="sp-metric-number">2</div>
                                <div class="sp-metric-label">Resueltos</div>
                            </div>
                        </div>
                    </div>

                    <!-- Tickets Recientes -->
                    <div class="card-sp mb-4">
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
                                        <?php
                                        // Obtener tickets recientes del usuario
                                        $tickets_query = mysqli_query($con, "SELECT t.*, u.nombre as cliente_nombre 
                                                                            FROM tickets t 
                                                                            LEFT JOIN usuarios u ON t.cliente_id = u.id 
                                                                            WHERE u.email = '{$_SESSION['login']}' 
                                                                            ORDER BY t.fecha_creacion DESC LIMIT 5");
                                        
                                        if ($tickets_query && mysqli_num_rows($tickets_query) > 0) {
                                            while ($ticket = mysqli_fetch_array($tickets_query)) {
                                                echo "<tr>";
                                                echo "<td><strong>{$ticket['ticket_id']}</strong></td>";
                                                echo "<td>{$ticket['titulo']}</td>";
                                                echo "<td><span class='badge-sp badge-sp-{$ticket['estado']}'>{$ticket['estado']}</span></td>";
                                                echo "<td><span class='badge-sp badge-sp-{$ticket['prioridad']}'>{$ticket['prioridad']}</span></td>";
                                                echo "<td>" . date('d/m/Y', strtotime($ticket['fecha_creacion'])) . "</td>";
                                                echo "<td>";
                                                echo "<button class='btn btn-sm btn-outline-primary me-1' title='Ver detalles'>";
                                                echo "<i data-feather='eye' style='width: 14px; height: 14px;'></i>";
                                                echo "</button>";
                                                echo "<button class='btn btn-sm btn-outline-secondary' title='Comentar'>";
                                                echo "<i data-feather='message-circle' style='width: 14px; height: 14px;'></i>";
                                                echo "</button>";
                                                echo "</td>";
                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='6' class='text-center py-4 text-muted'>No tienes tickets creados aún</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Acciones Rápidas -->
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="card-sp">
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
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="card-sp">
                                <div class="card-sp-header">
                                    <h5 class="mb-0">
                                        <i data-feather="info" class="me-2"></i>
                                        Información del Sistema
                                    </h5>
                                </div>
                                <div class="card-sp-body">
                                    <div class="mb-3">
                                        <small class="text-muted">Versión del Sistema</small>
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
    
    <!-- Inicializar Feather Icons -->
    <script>
        feather.replace();
        
        // Animaciones de entrada
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.sp-metric-card, .card-sp');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease-out';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>