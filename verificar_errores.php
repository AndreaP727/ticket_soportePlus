<?php
include("dbconnection.php");

echo "<h2>🔍 Verificación de Errores del Sistema</h2>";

// Verificar todas las tablas necesarias
$tablas_requeridas = [
    'usuarios' => 'Tabla principal de usuarios',
    'tickets' => 'Tabla principal de tickets',
    'categorias' => 'Categorías de tickets',
    'comentarios' => 'Comentarios de tickets',
    'adjuntos' => 'Archivos adjuntos',
    'encuestas' => 'Encuestas de satisfacción',
    'prequest' => 'Solicitudes de servicios (compatibilidad)',
    'usercheck' => 'Registro de accesos de usuarios',
    'historial_acciones' => 'Auditoría de acciones',
    'sla_config' => 'Configuración de SLA',
    'notificaciones' => 'Sistema de notificaciones'
];

echo "<h3>📋 Estado de Tablas:</h3>";
$tablas_ok = 0;
foreach ($tablas_requeridas as $tabla => $descripcion) {
    $check = mysqli_query($con, "SHOW TABLES LIKE '$tabla'");
    if (mysqli_num_rows($check) > 0) {
        echo "<p style='color: green;'>✅ <strong>$tabla</strong>: $descripcion</p>";
        $tablas_ok++;
    } else {
        echo "<p style='color: red;'>❌ <strong>$tabla</strong>: $descripcion - NO EXISTE</p>";
    }
}

echo "<p><strong>Tablas OK: $tablas_ok/" . count($tablas_requeridas) . "</strong></p>";

// Verificar datos de ejemplo
echo "<h3>📊 Datos de Ejemplo:</h3>";

$usuarios_count = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as total FROM usuarios"))['total'];
$tickets_count = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as total FROM tickets"))['total'];
$categorias_count = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as total FROM categorias"))['total'];
$prequest_count = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as total FROM prequest"))['total'];
$usercheck_count = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as total FROM usercheck"))['total'];

echo "<p>👥 Usuarios: <strong>$usuarios_count</strong></p>";
echo "<p>🎫 Tickets: <strong>$tickets_count</strong></p>";
echo "<p>📂 Categorías: <strong>$categorias_count</strong></p>";
echo "<p>📋 Solicitudes de Servicio: <strong>$prequest_count</strong></p>";
echo "<p>📊 Registros de Acceso: <strong>$usercheck_count</strong></p>";

// Probar consultas críticas
echo "<h3>🧪 Pruebas de Consultas Críticas:</h3>";

// Prueba 1: Login de usuario
try {
    $test_login = mysqli_query($con, "SELECT * FROM usuarios WHERE email = 'cliente1@empresa.com' AND password = 'cliente123'");
    if ($test_login && mysqli_num_rows($test_login) > 0) {
        echo "<p style='color: green;'>✅ Consulta de login: OK</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ Consulta de login: Usuario de prueba no encontrado</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Consulta de login: ERROR - " . $e->getMessage() . "</p>";
}

// Prueba 2: Tickets por usuario
try {
    $test_tickets = mysqli_query($con, "SELECT t.* FROM tickets t 
                                      LEFT JOIN usuarios u ON t.cliente_id = u.id 
                                      WHERE u.email = 'cliente1@empresa.com'");
    if ($test_tickets) {
        $count = mysqli_num_rows($test_tickets);
        echo "<p style='color: green;'>✅ Consulta de tickets por usuario: OK ($count tickets)</p>";
    } else {
        echo "<p style='color: red;'>❌ Consulta de tickets por usuario: ERROR</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Consulta de tickets por usuario: ERROR - " . $e->getMessage() . "</p>";
}

// Prueba 3: Solicitudes de servicio
try {
    $test_prequest = mysqli_query($con, "SELECT * FROM prequest ORDER BY id DESC LIMIT 5");
    if ($test_prequest) {
        $count = mysqli_num_rows($test_prequest);
        echo "<p style='color: green;'>✅ Consulta de solicitudes de servicio: OK ($count registros)</p>";
    } else {
        echo "<p style='color: red;'>❌ Consulta de solicitudes de servicio: ERROR</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Consulta de solicitudes de servicio: ERROR - " . $e->getMessage() . "</p>";
}

// Verificar estructura de campos críticos
echo "<h3>🔧 Verificación de Campos Críticos:</h3>";

$campos_usuarios = mysqli_query($con, "DESCRIBE usuarios");
$campos_encontrados = [];
while ($campo = mysqli_fetch_array($campos_usuarios)) {
    $campos_encontrados[] = $campo['Field'];
}

$campos_requeridos = ['id', 'nombre', 'email', 'password', 'rol'];
foreach ($campos_requeridos as $campo) {
    if (in_array($campo, $campos_encontrados)) {
        echo "<p style='color: green;'>✅ Campo usuarios.$campo: Existe</p>";
    } else {
        echo "<p style='color: red;'>❌ Campo usuarios.$campo: NO EXISTE</p>";
    }
}

// Resumen final
echo "<h3>📈 Resumen del Estado:</h3>";
if ($tablas_ok == count($tablas_requeridas) && $usuarios_count > 0 && $tickets_count > 0) {
    echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; border: 1px solid #c3e6cb;'>";
    echo "<h4 style='color: #155724;'>🎉 ¡Sistema Listo!</h4>";
    echo "<p style='color: #155724;'>Todas las tablas existen y hay datos de prueba disponibles.</p>";
    echo "<p><strong>Próximos pasos:</strong></p>";
    echo "<ul>";
    echo "<li><a href='login.php'>Probar Login</a> (cliente1@empresa.com / cliente123)</li>";
    echo "<li><a href='dashboard.php'>Probar Dashboard</a></li>";
    echo "<li><a href='view-tickets.php'>Ver Tickets</a></li>";
    echo "<li><a href='admin/manage-tickets.php'>Administrar Tickets</a></li>";
    echo "</ul>";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; border: 1px solid #f5c6cb;'>";
    echo "<h4 style='color: #721c24;'>⚠️ Sistema Incompleto</h4>";
    echo "<p style='color: #721c24;'>Hay problemas que necesitan resolverse antes de usar el sistema.</p>";
    echo "</div>";
}

echo "<h3>🔗 Enlaces de Prueba:</h3>";
echo "<p><a href='sistema_listo.php'>Ver Estado Completo del Sistema</a></p>";
echo "<p><a href='create_test_data.php'>Recrear Datos de Prueba</a></p>";
?>