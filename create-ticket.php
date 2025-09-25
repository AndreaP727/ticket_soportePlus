<?php
session_start();
include("dbconnection.php");
include("checklogin.php");
check_login();

$msg = "";
$error = "";

// Procesar formulario
if (isset($_POST['send'])) {
    $titulo = mysqli_real_escape_string($con, $_POST['subject']);
    $descripcion = mysqli_real_escape_string($con, $_POST['description']);
    $categoria_id = intval($_POST['categoria']);
    $prioridad = mysqli_real_escape_string($con, $_POST['priority']);
    
    // Obtener ID del usuario
    $user_email = $_SESSION['login'];
    $user_query = mysqli_query($con, "SELECT id FROM usuarios WHERE email='$user_email'");
    $user_data = mysqli_fetch_array($user_query);
    $cliente_id = $user_data['id'];
    
    // Generar ID único del ticket
    $ticket_id = 'TK-' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);
    
    // Verificar que el ticket_id sea único
    $check_query = mysqli_query($con, "SELECT id FROM tickets WHERE ticket_id='$ticket_id'");
    while (mysqli_num_rows($check_query) > 0) {
        $ticket_id = 'TK-' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);
        $check_query = mysqli_query($con, "SELECT id FROM tickets WHERE ticket_id='$ticket_id'");
    }
    
    // Insertar ticket
    $query = mysqli_query($con, "INSERT INTO tickets (ticket_id, titulo, descripcion, categoria_id, prioridad, cliente_id, estado, fecha_creacion) 
                                VALUES ('$ticket_id', '$titulo', '$descripcion', '$categoria_id', '$prioridad', '$cliente_id', 'nuevo', NOW())");
    
    if ($query) {
        $msg = "Ticket creado exitosamente. ID: $ticket_id";
    } else {
        $error = "Error al crear el ticket. Inténtalo de nuevo.";
    }
}

// Obtener categorías
$categorias_query = mysqli_query($con, "SELECT * FROM categorias ORDER BY nombre");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Ticket - SoportePlus</title>
    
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
                <?php include("leftbar-modern.php"); ?>
            </div>
            
            <!-- Contenido Principal -->
            <div class="col-md-9 col-lg-10">
                <div class="sp-main-content">
                    
                    <!-- Encabezado de Página -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h1 class="h3 mb-1">Crear Nuevo Ticket</h1>
                            <p class="text-muted mb-0">Describe tu problema o solicitud de soporte</p>
                        </div>
                        <div>
                            <a href="view-tickets.php" class="btn btn-outline-secondary">
                                <i data-feather="list" style="width: 16px; height: 16px;"></i>
                                Ver Mis Tickets
                            </a>
                        </div>
                    </div>

                    <!-- Alertas -->
                    <?php if ($msg): ?>
                    <div class="alert alert-success alert-dismissible fade show sp-scale-in" role="alert">
                        <i data-feather="check-circle" class="me-2"></i>
                        <?php echo $msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show sp-scale-in" role="alert">
                        <i data-feather="x-circle" class="me-2"></i>
                        <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <div class="row">
                        <!-- Formulario Principal -->
                        <div class="col-lg-8">
                            <div class="card-sp sp-hover-lift">
                                <div class="card-sp-header">
                                    <h5 class="mb-0">
                                        <i data-feather="edit-3" class="me-2"></i>
                                        Información del Ticket
                                    </h5>
                                </div>
                                <div class="card-sp-body">
                                    <form method="post" id="ticketForm" novalidate>
                                        
                                        <!-- Título -->
                                        <div class="sp-form-group">
                                            <label class="sp-form-label" for="subject">
                                                <i data-feather="type" style="width: 16px; height: 16px;" class="me-2"></i>
                                                Título del Ticket *
                                            </label>
                                            <input type="text" 
                                                   class="sp-form-control" 
                                                   id="subject" 
                                                   name="subject" 
                                                   placeholder="Describe brevemente tu problema o solicitud"
                                                   required>
                                            <div class="form-text">
                                                <i data-feather="info" style="width: 14px; height: 14px;" class="me-1"></i>
                                                Sé específico y claro en el título
                                            </div>
                                        </div>

                                        <!-- Categoría y Prioridad -->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="sp-form-group">
                                                    <label class="sp-form-label" for="categoria">
                                                        <i data-feather="folder" style="width: 16px; height: 16px;" class="me-2"></i>
                                                        Categoría *
                                                    </label>
                                                    <select class="sp-form-control sp-form-select" id="categoria" name="categoria" required>
                                                        <option value="">Selecciona una categoría</option>
                                                        <?php while ($categoria = mysqli_fetch_array($categorias_query)): ?>
                                                        <option value="<?php echo $categoria['id']; ?>">
                                                            <?php echo htmlspecialchars($categoria['nombre']); ?>
                                                        </option>
                                                        <?php endwhile; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="sp-form-group">
                                                    <label class="sp-form-label" for="priority">
                                                        <i data-feather="flag" style="width: 16px; height: 16px;" class="me-2"></i>
                                                        Prioridad *
                                                    </label>
                                                    <select class="sp-form-control sp-form-select" id="priority" name="priority" required>
                                                        <option value="">Selecciona la prioridad</option>
                                                        <option value="baja">
                                                            🟢 Baja - No es urgente
                                                        </option>
                                                        <option value="media">
                                                            🟡 Media - Moderadamente importante
                                                        </option>
                                                        <option value="alta">
                                                            🟠 Alta - Requiere atención pronta
                                                        </option>
                                                        <option value="critica">
                                                            🔴 Crítica - Urgente, afecta operaciones
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Descripción -->
                                        <div class="sp-form-group">
                                            <label class="sp-form-label" for="description">
                                                <i data-feather="file-text" style="width: 16px; height: 16px;" class="me-2"></i>
                                                Descripción Detallada *
                                            </label>
                                            <textarea class="sp-form-control" 
                                                      id="description" 
                                                      name="description" 
                                                      rows="6" 
                                                      placeholder="Describe detalladamente tu problema, incluyendo:&#10;• Qué estabas haciendo cuando ocurrió&#10;• Pasos para reproducir el problema&#10;• Mensaje de error (si aplica)&#10;• Cualquier información adicional relevante"
                                                      required></textarea>
                                            <div class="form-text">
                                                <i data-feather="help-circle" style="width: 14px; height: 14px;" class="me-1"></i>
                                                Mientras más detalles proporciones, más rápido podremos ayudarte
                                            </div>
                                        </div>

                                        <!-- Botones -->
                                        <div class="d-flex justify-content-between align-items-center pt-3">
                                            <div>
                                                <button type="reset" class="btn btn-outline-secondary">
                                                    <i data-feather="refresh-cw" style="width: 16px; height: 16px;"></i>
                                                    Limpiar
                                                </button>
                                            </div>
                                            <div>
                                                <button type="submit" name="send" class="btn btn-sp-primary" id="submitBtn">
                                                    <i data-feather="send" style="width: 16px; height: 16px;"></i>
                                                    Crear Ticket
                                                </button>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Panel Lateral -->
                        <div class="col-lg-4">
                            
                            <!-- Guía de Ayuda -->
                            <div class="card-sp mb-4 sp-hover-lift">
                                <div class="card-sp-header">
                                    <h5 class="mb-0">
                                        <i data-feather="help-circle" class="me-2"></i>
                                        Guía de Ayuda
                                    </h5>
                                </div>
                                <div class="card-sp-body">
                                    <div class="mb-3">
                                        <h6>¿Cómo escribir un buen título?</h6>
                                        <ul class="list-unstyled mb-0">
                                            <li class="mb-2">✅ "Error al iniciar sesión en el sistema"</li>
                                            <li class="mb-2">✅ "Impresora no responde en oficina 2"</li>
                                            <li class="mb-2">❌ "No funciona"</li>
                                            <li class="mb-0">❌ "Ayuda urgente"</li>
                                        </ul>
                                    </div>
                                    
                                    <hr>
                                    
                                    <div class="mb-3">
                                        <h6>¿Qué prioridad elegir?</h6>
                                        <div class="mb-2">
                                            <span class="badge-sp badge-sp-baja me-2">Baja</span>
                                            Consultas generales, mejoras
                                        </div>
                                        <div class="mb-2">
                                            <span class="badge-sp badge-sp-media me-2">Media</span>
                                            Problemas que no bloquean trabajo
                                        </div>
                                        <div class="mb-2">
                                            <span class="badge-sp badge-sp-alta me-2">Alta</span>
                                            Problemas que afectan productividad
                                        </div>
                                        <div class="mb-0">
                                            <span class="badge-sp badge-sp-critica me-2">Crítica</span>
                                            Sistema caído, seguridad comprometida
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Contacto de Emergencia -->
                            <div class="card-sp sp-hover-lift">
                                <div class="card-sp-header">
                                    <h5 class="mb-0">
                                        <i data-feather="phone" class="me-2"></i>
                                        Contacto de Emergencia
                                    </h5>
                                </div>
                                <div class="card-sp-body">
                                    <p class="mb-3">Para problemas críticos que requieren atención inmediata:</p>
                                    
                                    <div class="d-grid gap-2">
                                        <a href="tel:+1234567890" class="btn btn-outline-danger">
                                            <i data-feather="phone" class="me-2"></i>
                                            Llamar: (123) 456-7890
                                        </a>
                                        <a href="mailto:emergencia@soporte.com" class="btn btn-outline-warning">
                                            <i data-feather="mail" class="me-2"></i>
                                            Email de Emergencia
                                        </a>
                                    </div>
                                    
                                    <div class="mt-3 p-3 bg-light rounded">
                                        <small class="text-muted">
                                            <i data-feather="clock" style="width: 14px; height: 14px;" class="me-1"></i>
                                            Horario: 24/7 para emergencias
                                        </small>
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
    
    <!-- SoportePlus JS -->
    <script src="assets/js/soporteplus-modern.js"></script>
    
    <script>
        // Inicializar validación del formulario
        const validator = new SoportePlus.FormValidator('#ticketForm')
            .addRule('subject', [
                { required: true, message: 'El título es obligatorio' },
                { minLength: 10, message: 'El título debe tener al menos 10 caracteres' }
            ])
            .addRule('categoria', [
                { required: true, message: 'Selecciona una categoría' }
            ])
            .addRule('priority', [
                { required: true, message: 'Selecciona una prioridad' }
            ])
            .addRule('description', [
                { required: true, message: 'La descripción es obligatoria' },
                { minLength: 20, message: 'La descripción debe tener al menos 20 caracteres' }
            ]);

        // Manejo del envío del formulario
        document.getElementById('ticketForm').addEventListener('submit', function(e) {
            if (this.checkValidity()) {
                SoportePlus.LoadingManager.show('#submitBtn', 'Creando...');
            }
        });

        // Inicialización
        document.addEventListener('DOMContentLoaded', function() {
            feather.replace();
        });
    </script>
</body>
</html>