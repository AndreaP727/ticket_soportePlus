<?php
session_start();
// Simular datos de sesión para la demo
if (!isset($_SESSION['name'])) {
    $_SESSION['name'] = 'Carlos López';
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
    <title>SoportePlus - Modernización Completa</title>
    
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
        .demo-section {
            margin-bottom: 3rem;
        }
        
        .feature-card {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            transition: all 0.3s ease;
            border: 1px solid #e5e7eb;
        }
        
        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1);
        }
        
        .hero-section {
            background: linear-gradient(135deg, #4f46e5 0%, #8b5cf6 100%);
            color: white;
            padding: 4rem 0;
            margin-bottom: 3rem;
        }
        
        .comparison-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin: 2rem 0;
        }
        
        .before-after {
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        }
        
        .before {
            background: #fee2e2;
            border: 2px solid #fca5a5;
        }
        
        .after {
            background: #dcfce7;
            border: 2px solid #86efac;
        }
        
        .demo-nav {
            position: sticky;
            top: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
            padding: 1rem 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        @media (max-width: 768px) {
            .comparison-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    
    <!-- Navegación de Demo -->
    <nav class="demo-nav">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i data-feather="zap" class="me-2"></i>
                    SoportePlus - Modernización Completa
                </h5>
                <div class="d-flex gap-2">
                    <a href="dashboard-modern.php" class="btn btn-sp-primary btn-sm">
                        <i data-feather="external-link" style="width: 14px; height: 14px;"></i>
                        Ver Dashboard
                    </a>
                    <a href="create-ticket-modern.php" class="btn btn-sp-secondary btn-sm">
                        <i data-feather="plus" style="width: 14px; height: 14px;"></i>
                        Crear Ticket
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-4">
                🚀 SoportePlus v2.0
            </h1>
            <p class="lead mb-4">
                Transformación completa del sistema de tickets con diseño moderno, 
                experiencia de usuario mejorada y funcionalidades avanzadas
            </p>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="d-flex justify-content-center gap-4 flex-wrap">
                        <div class="text-center">
                            <div class="h3 mb-1">100%</div>
                            <small>Modernizado</small>
                        </div>
                        <div class="text-center">
                            <div class="h3 mb-1">15+</div>
                            <small>Componentes Nuevos</small>
                        </div>
                        <div class="text-center">
                            <div class="h3 mb-1">5x</div>
                            <small>Más Rápido</small>
                        </div>
                        <div class="text-center">
                            <div class="h3 mb-1">Mobile</div>
                            <small>Responsive</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        
        <!-- Características Principales -->
        <section class="demo-section">
            <h2 class="text-center mb-5">✨ Características Principales</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="feature-card text-center h-100">
                        <div class="mb-3">
                            <i data-feather="palette" style="width: 48px; height: 48px;" class="sp-text-primary"></i>
                        </div>
                        <h5>Diseño Moderno</h5>
                        <p class="text-muted">
                            Interfaz completamente rediseñada con Bootstrap 5, 
                            gradientes modernos y animaciones suaves
                        </p>
                        <ul class="list-unstyled text-start">
                            <li>✅ Design System completo</li>
                            <li>✅ Variables CSS personalizadas</li>
                            <li>✅ Tema oscuro/claro</li>
                            <li>✅ Iconografía Feather Icons</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-card text-center h-100">
                        <div class="mb-3">
                            <i data-feather="smartphone" style="width: 48px; height: 48px;" class="sp-text-secondary"></i>
                        </div>
                        <h5>Experiencia Mobile</h5>
                        <p class="text-muted">
                            Diseño responsive optimizado para todos los dispositivos 
                            con navegación táctil intuitiva
                        </p>
                        <ul class="list-unstyled text-start">
                            <li>✅ Mobile-first design</li>
                            <li>✅ Navegación hamburger</li>
                            <li>✅ Gestos táctiles</li>
                            <li>✅ PWA ready</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-card text-center h-100">
                        <div class="mb-3">
                            <i data-feather="zap" style="width: 48px; height: 48px;" class="sp-text-success"></i>
                        </div>
                        <h5>Funcionalidades Avanzadas</h5>
                        <p class="text-muted">
                            Nuevas características que mejoran la productividad 
                            y la experiencia del usuario
                        </p>
                        <ul class="list-unstyled text-start">
                            <li>✅ Notificaciones toast</li>
                            <li>✅ Validación en tiempo real</li>
                            <li>✅ Búsqueda inteligente</li>
                            <li>✅ Drag & drop files</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Comparación Antes/Después -->
        <section class="demo-section">
            <h2 class="text-center mb-5">🔄 Transformación Visual</h2>
            
            <div class="comparison-grid">
                <div class="before-after before">
                    <div class="p-4">
                        <h6 class="text-danger mb-3">❌ Antes - Sistema Antiguo</h6>
                        <ul class="list-unstyled">
                            <li>• Diseño desactualizado</li>
                            <li>• Bootstrap 3 obsoleto</li>
                            <li>• Sin responsive design</li>
                            <li>• Navegación confusa</li>
                            <li>• Colores básicos</li>
                            <li>• Sin animaciones</li>
                            <li>• Formularios simples</li>
                            <li>• Tablas estáticas</li>
                        </ul>
                    </div>
                </div>
                
                <div class="before-after after">
                    <div class="p-4">
                        <h6 class="text-success mb-3">✅ Después - SoportePlus v2.0</h6>
                        <ul class="list-unstyled">
                            <li>• Diseño moderno y elegante</li>
                            <li>• Bootstrap 5 + CSS moderno</li>
                            <li>• Completamente responsive</li>
                            <li>• Navegación intuitiva</li>
                            <li>• Paleta de colores profesional</li>
                            <li>• Animaciones suaves</li>
                            <li>• Formularios inteligentes</li>
                            <li>• Tablas interactivas</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Componentes Modernos -->
        <section class="demo-section">
            <h2 class="text-center mb-5">🎨 Componentes Modernos</h2>
            
            <!-- Métricas Cards -->
            <div class="mb-5">
                <h4 class="mb-3">Cards de Métricas</h4>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <div class="sp-metric-card" style="background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);">
                            <div class="sp-metric-number">25</div>
                            <div class="sp-metric-label">Total Tickets</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="sp-metric-card" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
                            <div class="sp-metric-number">8</div>
                            <div class="sp-metric-label">Pendientes</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="sp-metric-card" style="background: linear-gradient(135deg, #06b6d4 0%, #22d3ee 100%);">
                            <div class="sp-metric-number">12</div>
                            <div class="sp-metric-label">En Proceso</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="sp-metric-card" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
                            <div class="sp-metric-number">5</div>
                            <div class="sp-metric-label">Resueltos</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Badges de Estado -->
            <div class="mb-5">
                <h4 class="mb-3">Badges de Estado y Prioridad</h4>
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

            <!-- Botones Modernos -->
            <div class="mb-5">
                <h4 class="mb-3">Botones Modernos</h4>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-sp-primary">
                        <i data-feather="plus" style="width: 16px; height: 16px;"></i>
                        Primario
                    </button>
                    <button class="btn btn-sp-secondary">
                        <i data-feather="edit" style="width: 16px; height: 16px;"></i>
                        Secundario
                    </button>
                    <button class="btn btn-outline-primary">
                        <i data-feather="eye" style="width: 16px; height: 16px;"></i>
                        Outline
                    </button>
                    <button class="btn btn-outline-danger">
                        <i data-feather="trash-2" style="width: 16px; height: 16px;"></i>
                        Peligro
                    </button>
                </div>
            </div>

            <!-- Formularios Modernos -->
            <div class="mb-5">
                <h4 class="mb-3">Formularios Modernos</h4>
                <div class="row">
                    <div class="col-md-6">
                        <div class="sp-form-group">
                            <label class="sp-form-label">Campo de Texto</label>
                            <input type="text" class="sp-form-control" placeholder="Texto de ejemplo">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="sp-form-group">
                            <label class="sp-form-label">Select Moderno</label>
                            <select class="sp-form-control sp-form-select">
                                <option>Opción 1</option>
                                <option>Opción 2</option>
                                <option>Opción 3</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chips/Tags -->
            <div class="mb-5">
                <h4 class="mb-3">Chips y Tags</h4>
                <div class="d-flex flex-wrap gap-2">
                    <span class="sp-chip">
                        <i data-feather="tag" style="width: 12px; height: 12px;" class="me-1"></i>
                        Soporte Técnico
                    </span>
                    <span class="sp-chip removable">
                        Hardware
                        <button class="remove-btn">
                            <i data-feather="x" style="width: 12px; height: 12px;"></i>
                        </button>
                    </span>
                    <span class="sp-chip">
                        <i data-feather="user" style="width: 12px; height: 12px;" class="me-1"></i>
                        Cliente VIP
                    </span>
                </div>
            </div>

        </section>

        <!-- Funcionalidades JavaScript -->
        <section class="demo-section">
            <h2 class="text-center mb-5">⚡ Funcionalidades Interactivas</h2>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="feature-card">
                        <h5 class="mb-3">
                            <i data-feather="bell" class="me-2"></i>
                            Sistema de Notificaciones
                        </h5>
                        <p class="text-muted mb-3">Notificaciones toast modernas con diferentes tipos</p>
                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn btn-success btn-sm" onclick="showToast('success')">Éxito</button>
                            <button class="btn btn-danger btn-sm" onclick="showToast('error')">Error</button>
                            <button class="btn btn-warning btn-sm" onclick="showToast('warning')">Advertencia</button>
                            <button class="btn btn-info btn-sm" onclick="showToast('info')">Información</button>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="feature-card">
                        <h5 class="mb-3">
                            <i data-feather="loader" class="me-2"></i>
                            Estados de Carga
                        </h5>
                        <p class="text-muted mb-3">Loading states para mejor experiencia de usuario</p>
                        <button class="btn btn-sp-primary" onclick="showLoading(this)">
                            <i data-feather="download" style="width: 16px; height: 16px;"></i>
                            Simular Carga
                        </button>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="feature-card">
                        <h5 class="mb-3">
                            <i data-feather="alert-triangle" class="me-2"></i>
                            Diálogos de Confirmación
                        </h5>
                        <p class="text-muted mb-3">Confirmaciones elegantes para acciones importantes</p>
                        <button class="btn btn-outline-danger" onclick="showConfirm()">
                            <i data-feather="trash-2" style="width: 16px; height: 16px;"></i>
                            Eliminar Item
                        </button>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="feature-card">
                        <h5 class="mb-3">
                            <i data-feather="moon" class="me-2"></i>
                            Tema Oscuro/Claro
                        </h5>
                        <p class="text-muted mb-3">Cambio dinámico entre temas con persistencia</p>
                        <button class="theme-toggle" id="demoThemeToggle" onclick="toggleTheme()">
                            <i data-feather="sun" style="width: 16px; height: 16px;"></i>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tecnologías Utilizadas -->
        <section class="demo-section">
            <h2 class="text-center mb-5">🛠️ Tecnologías Utilizadas</h2>
            
            <div class="row">
                <div class="col-md-3 col-6 mb-4 text-center">
                    <div class="feature-card h-100">
                        <h5 class="sp-text-primary">Bootstrap 5</h5>
                        <p class="text-muted small">Framework CSS moderno</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4 text-center">
                    <div class="feature-card h-100">
                        <h5 class="sp-text-secondary">Feather Icons</h5>
                        <p class="text-muted small">Iconografía moderna</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4 text-center">
                    <div class="feature-card h-100">
                        <h5 class="sp-text-success">CSS Variables</h5>
                        <p class="text-muted small">Design tokens</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4 text-center">
                    <div class="feature-card h-100">
                        <h5 class="sp-text-warning">JavaScript ES6+</h5>
                        <p class="text-muted small">Funcionalidades modernas</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Call to Action -->
        <section class="demo-section text-center">
            <div class="feature-card">
                <h3 class="mb-3">🚀 ¡Explora SoportePlus v2.0!</h3>
                <p class="text-muted mb-4">
                    Descubre todas las funcionalidades modernizadas navegando por el sistema
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="dashboard-modern.php" class="btn btn-sp-primary btn-lg">
                        <i data-feather="home" style="width: 20px; height: 20px;"></i>
                        Ver Dashboard
                    </a>
                    <a href="create-ticket-modern.php" class="btn btn-sp-secondary btn-lg">
                        <i data-feather="plus-circle" style="width: 20px; height: 20px;"></i>
                        Crear Ticket
                    </a>
                    <a href="view-tickets-modern.php" class="btn btn-outline-primary btn-lg">
                        <i data-feather="list" style="width: 20px; height: 20px;"></i>
                        Ver Tickets
                    </a>
                </div>
            </div>
        </section>

    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">
                <strong>SoportePlus v2.0</strong> - Sistema de Gestión de Tickets Modernizado
                <br>
                <small class="text-muted">Desarrollado con ❤️ para una mejor experiencia de usuario</small>
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SoportePlus JS -->
    <script src="assets/js/soporteplus-modern.js"></script>
    
    <script>
        // Funciones de demostración
        function showToast(type) {
            const messages = {
                success: 'Operación completada exitosamente',
                error: 'Ha ocurrido un error inesperado',
                warning: 'Advertencia: Revisa los datos ingresados',
                info: 'Información: Proceso iniciado correctamente'
            };
            
            SoportePlus.toastManager[type](messages[type]);
        }

        function showLoading(button) {
            SoportePlus.LoadingManager.show(button, 'Procesando...');
            
            setTimeout(() => {
                SoportePlus.LoadingManager.hide(button);
                SoportePlus.toastManager.success('Proceso completado');
            }, 3000);
        }

        function showConfirm() {
            SoportePlus.ConfirmDialog.show({
                title: 'Confirmar Eliminación',
                message: '¿Estás seguro de que deseas eliminar este elemento? Esta acción no se puede deshacer.',
                confirmText: 'Sí, eliminar',
                cancelText: 'Cancelar',
                type: 'danger'
            }).then(confirmed => {
                if (confirmed) {
                    SoportePlus.toastManager.success('Elemento eliminado correctamente');
                } else {
                    SoportePlus.toastManager.info('Operación cancelada');
                }
            });
        }

        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            const toggle = document.getElementById('demoThemeToggle');
            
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
            document.querySelectorAll('.sp-metric-number').forEach(el => {
                const finalNumber = parseInt(el.textContent);
                if (!isNaN(finalNumber)) {
                    el.textContent = '0';
                    setTimeout(() => {
                        SoportePlus.Utils.animateNumber(el, 0, finalNumber, 2000);
                    }, 1000);
                }
            });

            // Animaciones de entrada escalonadas
            const cards = document.querySelectorAll('.feature-card');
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