<?php
include("dbconnection.php");

echo "<h2>Creando datos de prueba...</h2>";

// Verificar si ya existen usuarios
$check_users = mysqli_query($con, "SELECT COUNT(*) as total FROM usuarios");
$users_count = mysqli_fetch_array($check_users)['total'];

if ($users_count <= 3) {
    echo "<p>Creando usuarios de prueba...</p>";
    
    // Crear usuarios uno por uno para mejor control de errores
    $users = [
        ['Admin', 'Sistema', 'admin@soporteplus.com', 'admin123', 'admin'],
        ['Juan', 'Pérez', 'tecnico1@soporteplus.com', 'tecnico123', 'tecnico'],
        ['María', 'González', 'tecnico2@soporteplus.com', 'tecnico123', 'tecnico'],
        ['Carlos', 'López', 'cliente1@empresa.com', 'cliente123', 'cliente'],
        ['Ana', 'Martínez', 'cliente2@empresa.com', 'cliente123', 'cliente']
    ];
    
    foreach ($users as $user) {
        $create_user = "INSERT IGNORE INTO usuarios (nombre, apellido, email, password, rol) VALUES 
                       ('{$user[0]}', '{$user[1]}', '{$user[2]}', '{$user[3]}', '{$user[4]}')";
        
        if (mysqli_query($con, $create_user)) {
            echo "<p style='color: green;'>Usuario {$user[2]} creado.</p>";
        } else {
            echo "<p style='color: orange;'>Usuario {$user[2]} ya existe o error: " . mysqli_error($con) . "</p>";
        }
    }
}

// Verificar si ya existen categorías
$check_categories = mysqli_query($con, "SELECT COUNT(*) as total FROM categorias");
$categories_count = mysqli_fetch_array($check_categories)['total'];

if ($categories_count == 0) {
    echo "<p>Creando categorías de prueba...</p>";
    
    $create_categories = "INSERT INTO categorias (nombre, descripcion) VALUES 
        ('Hardware', 'Problemas relacionados con equipos físicos'),
        ('Software', 'Problemas con aplicaciones y sistemas'),
        ('Red', 'Problemas de conectividad y red'),
        ('Seguridad', 'Incidentes de seguridad informática'),
        ('Consulta General', 'Consultas y preguntas generales')";
    
    if (mysqli_query($con, $create_categories)) {
        echo "<p style='color: green;'>Categorías creadas correctamente.</p>";
    } else {
        echo "<p style='color: red;'>Error creando categorías: " . mysqli_error($con) . "</p>";
    }
}

// Crear tickets de prueba
echo "<p>Creando tickets de prueba...</p>";

// Obtener IDs de usuarios para referencias
$cliente1_query = mysqli_query($con, "SELECT id FROM usuarios WHERE email = 'cliente1@empresa.com'");
$cliente2_query = mysqli_query($con, "SELECT id FROM usuarios WHERE email = 'cliente2@empresa.com'");
$tecnico1_query = mysqli_query($con, "SELECT id FROM usuarios WHERE email = 'tecnico1@soporteplus.com'");
$tecnico2_query = mysqli_query($con, "SELECT id FROM usuarios WHERE email = 'tecnico2@soporteplus.com'");

$cliente1_id = mysqli_fetch_array($cliente1_query)['id'] ?? 1;
$cliente2_id = mysqli_fetch_array($cliente2_query)['id'] ?? 1;
$tecnico1_id = mysqli_fetch_array($tecnico1_query)['id'] ?? NULL;
$tecnico2_id = mysqli_fetch_array($tecnico2_query)['id'] ?? NULL;

$tickets = [
    ['TK-000001', 'Problema con impresora', 'La impresora no responde y no imprime documentos', 1, 'media', 'nuevo', $cliente1_id, NULL],
    ['TK-000002', 'Error en aplicación contable', 'El sistema contable muestra error al generar reportes', 2, 'alta', 'asignado', $cliente2_id, $tecnico1_id],
    ['TK-000003', 'Sin acceso a internet', 'No puedo conectarme a internet desde mi computadora', 3, 'alta', 'en_proceso', $cliente1_id, $tecnico1_id],
    ['TK-000004', 'Consulta sobre licencias', 'Necesito información sobre renovación de licencias de software', 5, 'baja', 'nuevo', $cliente2_id, NULL],
    ['TK-000005', 'Computadora muy lenta', 'Mi computadora está funcionando muy lenta desde ayer', 1, 'media', 'resuelto', $cliente1_id, $tecnico2_id]
];

foreach ($tickets as $ticket) {
    $tecnico_part = $ticket[7] ? $ticket[7] : 'NULL';
    $create_ticket = "INSERT IGNORE INTO tickets (ticket_id, titulo, descripcion, categoria_id, prioridad, estado, cliente_id, tecnico_id, fecha_creacion) VALUES 
                     ('{$ticket[0]}', '{$ticket[1]}', '{$ticket[2]}', {$ticket[3]}, '{$ticket[4]}', '{$ticket[5]}', {$ticket[6]}, $tecnico_part, NOW())";
    
    if (mysqli_query($con, $create_ticket)) {
        echo "<p style='color: green;'>Ticket {$ticket[0]} creado.</p>";
    } else {
        echo "<p style='color: red;'>Error creando ticket {$ticket[0]}: " . mysqli_error($con) . "</p>";
    }
}

// Mostrar resumen
$final_users = mysqli_query($con, "SELECT COUNT(*) as total FROM usuarios");
$final_tickets = mysqli_query($con, "SELECT COUNT(*) as total FROM tickets");
$final_categories = mysqli_query($con, "SELECT COUNT(*) as total FROM categorias");

$users_total = mysqli_fetch_array($final_users)['total'];
$tickets_total = mysqli_fetch_array($final_tickets)['total'];
$categories_total = mysqli_fetch_array($final_categories)['total'];

echo "<h3>Resumen final:</h3>";
echo "<p>Usuarios: $users_total</p>";
echo "<p>Categorías: $categories_total</p>";
echo "<p>Tickets: $tickets_total</p>";

echo "<h3>Tickets creados:</h3>";
$sample_tickets = mysqli_query($con, "SELECT t.ticket_id, t.titulo, t.estado, u.nombre, u.email 
                                     FROM tickets t 
                                     LEFT JOIN usuarios u ON t.cliente_id = u.id 
                                     ORDER BY t.fecha_creacion DESC");
echo "<table border='1' style='border-collapse: collapse;'>";
echo "<tr><th>ID</th><th>Título</th><th>Estado</th><th>Cliente</th><th>Email</th></tr>";
while ($ticket = mysqli_fetch_array($sample_tickets)) {
    echo "<tr>";
    echo "<td>" . $ticket['ticket_id'] . "</td>";
    echo "<td>" . $ticket['titulo'] . "</td>";
    echo "<td>" . $ticket['estado'] . "</td>";
    echo "<td>" . $ticket['nombre'] . "</td>";
    echo "<td>" . $ticket['email'] . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<p><strong>Para probar el sistema:</strong></p>";
echo "<p>1. Inicia sesión con: cliente1@empresa.com / cliente123</p>";
echo "<p>2. O con: cliente2@empresa.com / cliente123</p>";
echo "<p>3. Ve a <a href='view-tickets.php'>Ver Tickets</a></p>";
echo "<p>4. Para administración: <a href='admin/manage-tickets.php'>Administrar Tickets</a></p>";
?>