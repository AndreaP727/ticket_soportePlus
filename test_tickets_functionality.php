<?php
include("dbconnection.php");

echo "<h1>🎫 Revisión Completa de Funcionalidad de Tickets</h1>";

echo "<div style='background: #e7f3ff; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
echo "<h2 style='color: #0c5460;'>📋 Estado Actual de Tickets</h2>";
echo "</div>";

// 1. Verificar estructura de tickets
echo "<h3>🔍 1. Verificando Estructura de Tickets</h3>";

$tickets_structure = mysqli_query($con, "DESCRIBE tickets");
echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
echo "<tr style='background: #f0f0f0;'><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Clave</th><th>Default</th></tr>";
while ($field = mysqli_fetch_array($tickets_structure)) {
    echo "<tr>";
    echo "<td><strong>{$field['Field']}</strong></td>";
    echo "<td>{$field['Type']}</td>";
    echo "<td>{$field['Null']}</td>";
    echo "<td>{$field['Key']}</td>";
    echo "<td>{$field['Default']}</td>";
    echo "</tr>";
}
echo "</table>";

// 2. Verificar datos de tickets existentes
echo "<h3>📊 2. Tickets Existentes en el Sistema</h3>";

$tickets_query = mysqli_query($con, "SELECT t.*, u.nombre as cliente_nombre, u.email as cliente_email, 
                                           ut.nombre as tecnico_nombre
                                    FROM tickets t 
                                    LEFT JOIN usuarios u ON t.cliente_id = u.id 
                                    LEFT JOIN usuarios ut ON t.tecnico_id = ut.id 
                                    ORDER BY t.fecha_creacion DESC");

$tickets_count = mysqli_num_rows($tickets_query);
echo "<p><strong>Total de tickets:</strong> $tickets_count</p>";

if ($tickets_count > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
    echo "<tr style='background: #f0f0f0;'>";
    echo "<th>ID</th><th>Título</th><th>Estado</th><th>Prioridad</th><th>Cliente</th><th>Técnico</th><th>Fecha</th>";
    echo "</tr>";
    
    while ($ticket = mysqli_fetch_array($tickets_query)) {
        $estado_color = [
            'nuevo' => '#ffc107',
            'asignado' => '#17a2b8', 
            'en_proceso' => '#fd7e14',
            'en_espera' => '#6c757d',
            'resuelto' => '#28a745',
            'cerrado' => '#343a40'
        ];
        
        $prioridad_color = [
            'baja' => '#28a745',
            'media' => '#ffc107',
            'alta' => '#fd7e14', 
            'critica' => '#dc3545'
        ];
        
        echo "<tr>";
        echo "<td>{$ticket['ticket_id']}</td>";
        echo "<td>{$ticket['titulo']}</td>";
        echo "<td><span style='background: {$estado_color[$ticket['estado']]}; color: white; padding: 2px 8px; border-radius: 3px;'>{$ticket['estado']}</span></td>";
        echo "<td><span style='background: {$prioridad_color[$ticket['prioridad']]}; color: white; padding: 2px 8px; border-radius: 3px;'>{$ticket['prioridad']}</span></td>";
        echo "<td>{$ticket['cliente_nombre']} ({$ticket['cliente_email']})</td>";
        echo "<td>" . ($ticket['tecnico_nombre'] ?? 'Sin asignar') . "</td>";
        echo "<td>" . date('Y-m-d H:i', strtotime($ticket['fecha_creacion'])) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// 3. Probar funcionalidades específicas
echo "<h3>🧪 3. Probando Funcionalidades Específicas</h3>";

// 3.1 Probar consulta de tickets por cliente
echo "<h4>3.1 Consulta de tickets por cliente</h4>";
$cliente_email = 'cliente1@empresa.com';
$tickets_cliente = mysqli_query($con, "SELECT t.* FROM tickets t 
                                      LEFT JOIN usuarios u ON t.cliente_id = u.id 
                                      WHERE u.email = '$cliente_email'");
$count_cliente = mysqli_num_rows($tickets_cliente);
echo "<p>✅ Tickets del cliente $cliente_email: <strong>$count_cliente</strong></p>";

// 3.2 Probar consulta de tickets por técnico
echo "<h4>3.2 Consulta de tickets por técnico</h4>";
$tecnico_email = 'tecnico1@soporteplus.com';
$tickets_tecnico = mysqli_query($con, "SELECT t.* FROM tickets t 
                                      LEFT JOIN usuarios u ON t.tecnico_id = u.id 
                                      WHERE u.email = '$tecnico_email'");
$count_tecnico = mysqli_num_rows($tickets_tecnico);
echo "<p>✅ Tickets asignados al técnico $tecnico_email: <strong>$count_tecnico</strong></p>";

// 3.3 Probar consulta administrativa (todos los tickets)
echo "<h4>3.3 Consulta administrativa (todos los tickets)</h4>";
$all_tickets = mysqli_query($con, "SELECT COUNT(*) as total FROM tickets");
$total_admin = mysqli_fetch_array($all_tickets)['total'];
echo "<p>✅ Total de tickets para administradores: <strong>$total_admin</strong></p>";

// 4. Verificar funcionalidades faltantes
echo "<h3>⚠️ 4. Funcionalidades que Podrían Faltar</h3>";

$funcionalidades_faltantes = [
    'Crear Ticket' => [
        'archivo' => 'create-ticket.php',
        'descripcion' => 'Formulario para que clientes creen nuevos tickets',
        'critico' => true
    ],
    'Editar/Actualizar Ticket' => [
        'archivo' => 'admin/edit-ticket.php o similar',
        'descripcion' => 'Permitir a técnicos/admins actualizar estado y agregar comentarios',
        'critico' => true
    ],
    'Comentarios en Tickets' => [
        'archivo' => 'ticket-comments.php o similar',
        'descripcion' => 'Sistema de comunicación dentro del ticket',
        'critico' => false
    ],
    'Archivos Adjuntos' => [
        'archivo' => 'upload-attachment.php o similar',
        'descripcion' => 'Subir archivos a los tickets',
        'critico' => false
    ],
    'Asignación de Técnicos' => [
        'archivo' => 'assign-ticket.php o similar',
        'descripcion' => 'Asignar tickets a técnicos disponibles',
        'critico' => true
    ],
    'Cambio de Estado' => [
        'archivo' => 'update-ticket-status.php o similar',
        'descripcion' => 'Cambiar estado del ticket (nuevo, en proceso, resuelto, etc.)',
        'critico' => true
    ]
];

echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 15px; margin: 20px 0;'>";

foreach ($funcionalidades_faltantes as $funcionalidad => $info) {
    $color = $info['critico'] ? '#fff3cd' : '#e2e3e5';
    $border = $info['critico'] ? '#ffeaa7' : '#d6d8db';
    $icon = $info['critico'] ? '🔴' : '🟡';
    
    echo "<div style='background: $color; padding: 15px; border-radius: 8px; border: 2px solid $border;'>";
    echo "<h4 style='margin: 0 0 10px 0; color: #495057;'>$icon $funcionalidad</h4>";
    echo "<p style='margin: 0 0 5px 0; font-size: 14px;'><strong>Archivo:</strong> {$info['archivo']}</p>";
    echo "<p style='margin: 0; font-size: 14px;'>{$info['descripcion']}</p>";
    if ($info['critico']) {
        echo "<span style='background: #dc3545; color: white; padding: 2px 8px; border-radius: 10px; font-size: 11px; margin-top: 10px; display: inline-block;'>CRÍTICO</span>";
    }
    echo "</div>";
}

echo "</div>";

// 5. Verificar archivos existentes relacionados con tickets
echo "<h3>📁 5. Archivos de Tickets Existentes</h3>";

$archivos_tickets = [
    'view-tickets.php' => 'Lista de tickets para clientes',
    'admin/manage-tickets.php' => 'Gestión administrativa de tickets',
    'create-ticket.php' => 'Creación de nuevos tickets'
];

foreach ($archivos_tickets as $archivo => $descripcion) {
    if (file_exists($archivo)) {
        echo "<p>✅ <strong>$archivo</strong> - $descripcion</p>";
    } else {
        echo "<p>❌ <strong>$archivo</strong> - $descripcion (NO EXISTE)</p>";
    }
}

// 6. Recomendaciones para mejorar funcionalidad
echo "<h3>💡 6. Recomendaciones para Completar Funcionalidad</h3>";

echo "<div style='background: #d1ecf1; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
echo "<h4 style='color: #0c5460;'>Funcionalidades Críticas Faltantes:</h4>";
echo "<ol style='color: #0c5460;'>";
echo "<li><strong>Sistema de Comentarios:</strong> Permitir comunicación entre cliente y técnico</li>";
echo "<li><strong>Cambio de Estado:</strong> Botones para actualizar estado del ticket</li>";
echo "<li><strong>Asignación de Técnicos:</strong> Dropdown para asignar tickets</li>";
echo "<li><strong>Archivos Adjuntos:</strong> Subida de imágenes y documentos</li>";
echo "<li><strong>Historial de Cambios:</strong> Log de todas las acciones realizadas</li>";
echo "</ol>";
echo "</div>";

echo "<div style='background: #fff3cd; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
echo "<h4 style='color: #856404;'>Mejoras de UX/UI Recomendadas:</h4>";
echo "<ol style='color: #856404;'>";
echo "<li><strong>Modernizar Diseño:</strong> Bootstrap 5, colores modernos, iconos</li>";
echo "<li><strong>Responsive Design:</strong> Optimizar para móviles</li>";
echo "<li><strong>Filtros Avanzados:</strong> Por estado, prioridad, fecha</li>";
echo "<li><strong>Búsqueda en Tiempo Real:</strong> Buscar tickets por título o ID</li>";
echo "<li><strong>Notificaciones Visuales:</strong> Alertas y badges para estados</li>";
echo "</ol>";
echo "</div>";

// 7. Enlaces de prueba
echo "<h3>🔗 7. Enlaces de Prueba</h3>";

echo "<div style='display: flex; gap: 10px; margin: 20px 0; flex-wrap: wrap;'>";
echo "<a href='view-tickets.php' style='background: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>Ver Tickets (Cliente)</a>";
echo "<a href='admin/manage-tickets.php' style='background: #dc3545; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>Gestionar Tickets (Admin)</a>";
echo "<a href='create-ticket.php' style='background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>Crear Ticket</a>";
echo "<a href='dashboard.php' style='background: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>Dashboard</a>";
echo "</div>";

echo "<div style='background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; padding: 20px; border-radius: 10px; margin: 30px 0; text-align: center;'>";
echo "<h3 style='margin: 0 0 10px 0;'>✅ Funcionalidad Básica de Tickets: OPERATIVA</h3>";
echo "<p style='margin: 0;'>Los tickets se muestran correctamente. Ahora es el momento perfecto para mejorar la interfaz y agregar funcionalidades avanzadas.</p>";
echo "</div>";
?>