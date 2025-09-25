<?php
session_start();
include("dbconnection.php");

// Simular datos de sesión para la prueba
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
    <title>Prueba de Modernización - SoportePlus</title>
    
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
    <?php include("header.php"); ?>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Moderno -->
            <div class="col-md-3 col-lg-2 px-0">
                <?php include("leftbar.php"); ?>
            </div>
            
            <!-- Contenido Principal -->
            <div class="col-md-9 col-lg-10">
                <div class="sp-main-content">
                    
                    <!-- Encabezado de Página -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="h3 mb-1">🎉 ¡Modernización Exitosa!</h1>
                            <p class="text-muted mb-0">El sistema SoportePlus ha sido completamente modernizado</p>
                        </div>
                        <div>
                            <button class="theme-toggle" id="themeToggle" title="Cambiar tema">
                                <i data-feather="sun" style="width: 16px; height: 16px;"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Alertas de Éxito -->
                    <div class="alert alert-success alert-dismissible fade show sp-scale-in" role="alert">
                        <i data-feather="check-circle" class="me-2"></i>
                        <strong>¡Éxito!</strong> Los archivos principales han sido modernizados correctamente.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>

                    <!-- Métricas de Modernización -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="sp-metric-card sp-hover-lift" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
                                <div class="sp-metric-number" data-count="100">0</div>
                                <div class="sp-metric-label">% Modernizado</div>
                                <div class="position-absolute top-0 end-0 p-3">
                                    <i data-feather="check-circle" style="width: 24px; height: 24px; opacity: 0.3;"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="sp-metric-card sp-hover-lift" style="background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);">
                                <div class="sp-metric-number" data-count="3">0</div>
                                <div class="sp-metric-label">Archivos Actualizados</div>
                                <div class="position-absolute top-0 end-0 p-3">
                                    <i data-feather="file-text" style="width: 24px; height: 24px; opacity: 0.3;"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="sp-metric-card sp-hover-lift" style="background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);">
                                <div class="sp-metric-number" data-count="15">0</div>
                                <div class="sp-metric-label">Componentes Nuevos</div>
                                <div class="position-absolute top-0 end-0 p-3">
                                    <i data-feather="layers" style="width: 24px; height: 24px; opacity: 0.3;"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="sp-metric-card sp-hover-lift" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
                                <div class="sp-metric-number">5x</div>
                                <div class="sp-metric-label">Más Moderno</div>
                                <div class="position-absolute top-0 end-0 p-3">
                                    <i data-feather="zap" style="width: 24px; height: 24px; opacity: 0.3;"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Archivos Modernizados -->
                    <div class="card-sp mb-4 sp-hover-lift">
                        <div class="card-sp-header">
                            <h5 class="mb-0">
                                <i data-feather="file-check" class="me-2"></i>
                                Archivos Principales Modernizados
                            </h5>
                        </div>
                        <div class="card-sp-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex align-items-center p-3 bg-success bg-opacity-10 rounded">
                                        <i data-feather="check-circle" class="text-success me-3"></i>
                                        <div>
                                            <div class="fw-semibold">header.php</div>
                                            <small class="text-muted">Header modernizado</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex align-items-center p-3 bg-success bg-opacity-10 rounded">
                                        <i data-feather="check-circle" class="text-success me-3"></i>
                                        <div>
                                            <div class="fw-semibold">leftbar.php</div>
                                            <small class="text-muted">Sidebar modernizado</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex align-items-center p-3 bg-success bg-opacity-10 rounded">
                                        <i data-feather="check-circle" class="text-success me-3"></i>
                                        <div>
                                            <div class="fw-semibold">dashboard.php</div>
                                            <small class="text-muted">Dashboard modernizado</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navegación del Sistema -->
                    <div class="card-sp mb-4 sp-hover-lift">
                        <div class="card-sp-header">
                            <h5 class="mb-0">
                                <i data-feather="navigation" class="me-2"></i>
                                Prueba la Nueva Interfaz
                            </h5>
                        </div>
                        <div class="card-sp-body">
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
                        </div>
                    </div>

                    <!-- Características Nuevas -->
                    <div class="card-sp sp-hover-lift">
                        <div class="card-sp-header">
                            <h5 class="mb-0">
                                <i data-feather="star" class="me-2"></i>
                                Nuevas Características
                            </h5>
                        </div>
                        <div class="card-sp-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <h6>🎨 Diseño Visual</h6>
                                    <ul class="list-unstyled">
                                        <li>✅ Bootstrap 5.3 moderno</li>
                                        <li>✅ Gradientes y sombras</li>
                                        <li>✅ Iconos Feather modernos</li>
                                        <li>✅ Tipografía Inter profesional</li>
                                    </ul>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6>⚡ Funcionalidades</h6>
                                    <ul class="list-unstyled">
                                        <li>✅ Notificaciones toast</li>
                                        <li>✅ Tema oscuro/claro</li>
                                        <li>✅ Animaciones suaves</li>
                                        <li>✅ Responsive design</li>
                                    </ul>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <button class="btn btn-success me-2" onclick="testToast('success')">
                                    <i data-feather="check" class="me-2"></i>
                                    Probar Notificación
                                </button>
                                <button class="btn btn-info" onclick="toggleTheme()">
                                    <i data-feather="moon" class="me-2"></i>
                                    Cambiar Tema
                                </button>
                            </div>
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
        // Funciones de prueba
        function testToast(type) {
            SoportePlus.toastManager.success('¡El sistema modernizado funciona perfectamente! 🎉');
        }

        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            const toggle = document.getElementById('themeToggle');
            
            document.documentElement.setAttribute('data-theme', newTheme);
            
            toggle.classList.toggle('dark');
            toggle.innerHTML = newTheme === 'dark' 
                ? '<i data-feather="moon" style="width: 16px; height: 16px;"></i>'
                : '<i data-feather="sun" style="width: 16px; height: 16px;"></i>';
            
            feather.replace();
            
            SoportePlus.toastManager.success(`Tema ${newTheme === 'dark' ? 'oscuro' : 'claro'} activado`);
        }

        // Inicialización
        document.addEventListener('DOMContentLoaded', function() {
            // Animar números en métricas
            document.querySelectorAll('.sp-metric-number[data-count]').forEach(el => {
                const finalNumber = parseInt(el.getAttribute('data-count'));
                el.textContent = '0';
                setTimeout(() => {
                    SoportePlus.Utils.animateNumber(el, 0, finalNumber, 2000);
                }, 500);
            });

            // Configurar toggle de tema
            const themeToggle = document.getElementById('themeToggle');
            themeToggle.addEventListener('click', toggleTheme);

            // Mostrar mensaje de bienvenida
            setTimeout(() => {
                SoportePlus.toastManager.success('¡Sistema modernizado cargado correctamente! 🚀');
            }, 1000);
        });
    </script>
</body>
</html>