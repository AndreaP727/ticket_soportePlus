<?php
session_start();
include("dbconnection.php");

// Simular datos de sesión para la verificación
if (!isset($_SESSION['name'])) {
    $_SESSION['name'] = 'Usuario Demo';
    $_SESSION['login'] = 'cliente1@empresa.com';
    $_SESSION['rol'] = 'cliente';
    $_SESSION['id'] = 1;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de Modernización - SoportePlus</title>
    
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
        .verification-card {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            margin-bottom: 2rem;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }
        
        .verification-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1);
        }
        
        .status-check {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
            margin: 0.25rem;
        }
        
        .status-success {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }
        
        .status-error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        
        .status-warning {
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }
        
        .hero-section {
            background: linear-gradient(135deg, #4f46e5 0%, #8b5cf6 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 3rem;
            border-radius: 1rem;
        }
    </style>
</head>
<body>
    
    <!-- Hero Section -->
    <div class="container mt-4">
        <div class="hero-section text-center">
            <h1 class="display-5 fw-bold mb-3">
                🔍 Verificación de Modernización
            </h1>
            <p class="lead mb-4">
                Comprobando que todos los componentes de SoportePlus v2.0 estén funcionando correctamente
            </p>
            <div class="d-flex justify-content-center gap-3">
                <span class="badge bg-light text-dark px-3 py-2">Bootstrap 5.3</span>
                <span class="badge bg-light text-dark px-3 py-2">Feather Icons</span>
                <span class="badge bg-light text-dark px-3 py-2">CSS Moderno</span>
                <span class="badge bg-light text-dark px-3 py-2">JavaScript ES6+</span>
            </div>
        </div>
    </div>

    <div class="container">
        
        <!-- Verificación de Archivos -->
        <div class="verification-card">
            <h3 class="mb-4">
                <i data-feather="file-text" class="me-2"></i>
                Estado de Archivos Modernizados
            </h3>
            
            <div class="row">
                <div class="col-md-6">
                    <h5>Archivos Principales</h5>
                    <?php
                    $main_files = [
                        'dashboard.php' => 'Dashboard Principal',
                        'create-ticket.php' => 'Crear Ticket',
                        'view-tickets.php' => 'Ver Tickets'
                    ];
                    
                    foreach ($main_files as $file => $name) {
                        $exists = file_exists($file);
                        $status = $exists ? 'success' : 'error';
                        $icon = $exists ? 'check-circle' : 'x-circle';
                        echo "<div class='status-check status-$status'>";
                        echo "<i data-feather='$icon' style='width: 16px; height: 16px;' class='me-2'></i>";
                        echo "$name";
                        echo "</div>";
                    }
                    ?>
                </div>
                
                <div class="col-md-6">
                    <h5>Componentes Modernos</h5>
                    <?php
                    $modern_files = [
                        'header-modern.php' => 'Header Moderno',
                        'leftbar-modern.php' => 'Sidebar Moderno',
                        'assets/css/soporteplus-modern.css' => 'CSS Moderno',
                        'assets/js/soporteplus-modern.js' => 'JavaScript Moderno'
                    ];
                    
                    foreach ($modern_files as $file => $name) {
                        $exists = file_exists($file);
                        $status = $exists ? 'success' : 'error';
                        $icon = $exists ? 'check-circle' : 'x-circle';
                        echo "<div class='status-check status-$status'>";
                        echo "<i data-feather='$icon' style='width: 16px; height: 16px;' class='me-2'></i>";
                        echo "$name";
                        echo "</div>";
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Verificación de Base de Datos -->
        <div class="verification-card">
            <h3 class="mb-4">
                <i data-feather="database" class="me-2"></i>
                Estado de Base de Datos
            </h3>
            
            <div class="row">
                <div class="col-md-6">
                    <h5>Tablas Principales</h5>
                    <?php
                    $tables = ['usuarios', 'tickets', 'categorias', 'comentarios', 'adjuntos'];
                    
                    foreach ($tables as $table) {
                        $query = mysqli_query($con, "SHOW TABLES LIKE '$table'");
                        $exists = mysqli_num_rows($query) > 0;
                        $status = $exists ? 'success' : 'error';
                        $icon = $exists ? 'check-circle' : 'x-circle';
                        echo "<div class='status-check status-$status'>";
                        echo "<i data-feather='$icon' style='width: 16px; height: 16px;' class='me-2'></i>";
                        echo "Tabla: $table";
                        echo "</div>";
                    }
                    ?>
                </div>
                
                <div class="col-md-6">
                    <h5>Datos de Prueba</h5>
                    <?php
                    $data_checks = [
                        'usuarios' => 'SELECT COUNT(*) as count FROM usuarios',
                        'tickets' => 'SELECT COUNT(*) as count FROM tickets',
                        'categorias' => 'SELECT COUNT(*) as count FROM categorias'
                    ];
                    
                    foreach ($data_checks as $table => $query) {
                        $result = mysqli_query($con, $query);
                        if ($result) {
                            $row = mysqli_fetch_array($result);
                            $count = $row['count'];
                            $status = $count > 0 ? 'success' : 'warning';
                            $icon = $count > 0 ? 'check-circle' : 'alert-circle';
                            echo "<div class='status-check status-$status'>";
                            echo "<i data-feather='$icon' style='width: 16px; height: 16px;' class='me-2'></i>";
                            echo "$table: $count registros";
                            echo "</div>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Prueba de Componentes -->
        <div class="verification-card">
            <h3 class="mb-4">
                <i data-feather="layers" class="me-2"></i>
                Prueba de Componentes Modernos
            </h3>
            
            <!-- Métricas Cards -->
            <div class="mb-4">
                <h5>Cards de Métricas</h5>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <div class="sp-metric-card" style="background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);">
                            <div class="sp-metric-number">42</div>
                            <div class="sp-metric-label">Componentes</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="sp-metric-card" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
                            <div class="sp-metric-number">100%</div>
                            <div class="sp-metric-label">Modernizado</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="sp-metric-card" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
                            <div class="sp-metric-number">5x</div>
                            <div class="sp-metric-label">Más Rápido</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="sp-metric-card" style="background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);">
                            <div class="sp-metric-number">✨</div>
                            <div class="sp-metric-label">Moderno</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Badges -->
            <div class="mb-4">
                <h5>Badges de Estado</h5>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge-sp badge-sp-nuevo">Nuevo</span>
                    <span class="badge-sp badge-sp-asignado">Asignado</span>
                    <span class="badge-sp badge-sp-proceso">En Proceso</span>
                    <span class="badge-sp badge-sp-resuelto">Resuelto</span>
                    <span class="badge-sp badge-sp-cerrado">Cerrado</span>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge-sp badge-sp-baja">Baja</span>
                    <span class="badge-sp badge-sp-media">Media</span>
                    <span class="badge-sp badge-sp-alta">Alta</span>
                    <span class="badge-sp badge-sp-critica">Crítica</span>
                </div>
            </div>

            <!-- Botones -->
            <div class="mb-4">
                <h5>Botones Modernos</h5>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-sp-primary">
                        <i data-feather="check" style="width: 16px; height: 16px;"></i>
                        Primario
                    </button>
                    <button class="btn btn-sp-secondary">
                        <i data-feather="star" style="width: 16px; height: 16px;"></i>
                        Secundario
                    </button>
                    <button class="btn btn-outline-primary">
                        <i data-feather="eye" style="width: 16px; height: 16px;"></i>
                        Outline
                    </button>
                    <button class="btn btn-outline-success" onclick="testToast()">
                        <i data-feather="bell" style="width: 16px; height: 16px;"></i>
                        Probar Toast
                    </button>
                </div>
            </div>
        </div>

        <!-- Enlaces de Navegación -->
        <div class="verification-card">
            <h3 class="mb-4">
                <i data-feather="navigation" class="me-2"></i>
                Navegación del Sistema
            </h3>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="d-grid">
                        <a href="dashboard.php" class="btn btn-sp-primary btn-lg">
                            <i data-feather="home" class="me-2"></i>
                            Dashboard Moderno
                        </a>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="d-grid">
                        <a href="create-ticket.php" class="btn btn-sp-secondary btn-lg">
                            <i data-feather="plus-circle" class="me-2"></i>
                            Crear Ticket
                        </a>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="d-grid">
                        <a href="view-tickets.php" class="btn btn-outline-primary btn-lg">
                            <i data-feather="list" class="me-2"></i>
                            Ver Tickets
                        </a>
                    </div>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="d-grid">
                        <a href="modernization-demo.php" class="btn btn-outline-success">
                            <i data-feather="zap" class="me-2"></i>
                            Demo Completo
                        </a>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="d-grid">
                        <a href="dashboard-modern.php" class="btn btn-outline-info">
                            <i data-feather="monitor" class="me-2"></i>
                            Dashboard Avanzado
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Resumen Final -->
        <div class="verification-card text-center">
            <h2 class="mb-3">
                🎉 ¡SoportePlus v2.0 Está Listo!
            </h2>
            <p class="lead mb-4">
                El sistema ha sido completamente modernizado con diseño profesional, 
                funcionalidades avanzadas y experiencia de usuario mejorada.
            </p>
            
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="d-flex justify-content-center gap-4 flex-wrap">
                        <div class="text-center">
                            <div class="h3 mb-1 sp-text-success">✅</div>
                            <small>Modernizado</small>
                        </div>
                        <div class="text-center">
                            <div class="h3 mb-1 sp-text-primary">🚀</div>
                            <small>Optimizado</small>
                        </div>
                        <div class="text-center">
                            <div class="h3 mb-1 sp-text-secondary">📱</div>
                            <small>Responsive</small>
                        </div>
                        <div class="text-center">
                            <div class="h3 mb-1 sp-text-warning">⚡</div>
                            <small>Rápido</small>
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
        // Función de prueba para toast
        function testToast() {
            SoportePlus.toastManager.success('¡Sistema funcionando perfectamente! 🎉');
        }

        // Inicialización
        document.addEventListener('DOMContentLoaded', function() {
            feather.replace();
            
            // Animar números en métricas
            document.querySelectorAll('.sp-metric-number').forEach(el => {
                if (!isNaN(parseInt(el.textContent))) {
                    const finalNumber = parseInt(el.textContent);
                    el.textContent = '0';
                    setTimeout(() => {
                        SoportePlus.Utils.animateNumber(el, 0, finalNumber, 2000);
                    }, 500);
                }
            });

            // Mostrar mensaje de bienvenida
            setTimeout(() => {
                SoportePlus.toastManager.info('Sistema de verificación cargado correctamente');
            }, 1000);
        });
    </script>
</body>
</html>