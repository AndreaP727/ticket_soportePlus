<?php
include("dbconnection.php");

echo "<h2>Verificando estructura de base de datos...</h2>";

// Verificar si existe la tabla antigua 'ticket'
$check_old_table = mysqli_query($con, "SHOW TABLES LIKE 'ticket'");
$old_table_exists = mysqli_num_rows($check_old_table) > 0;

// Verificar si existe la tabla nueva 'tickets'
$check_new_table = mysqli_query($con, "SHOW TABLES LIKE 'tickets'");
$new_table_exists = mysqli_num_rows($check_new_table) > 0;

echo "<p>Tabla antigua 'ticket': " . ($old_table_exists ? "EXISTE" : "NO EXISTE") . "</p>";
echo "<p>Tabla nueva 'tickets': " . ($new_table_exists ? "EXISTE" : "NO EXISTE") . "</p>";

if (!$new_table_exists) {
    echo "<p style='color: red;'>ERROR: La tabla 'tickets' no existe. Ejecuta el archivo database_completa.sql primero.</p>";
    exit;
}

// Verificar si hay datos en la tabla tickets
$count_tickets = mysqli_query($con, "SELECT COUNT(*) as total FROM tickets");
$tickets_count = mysqli_fetch_array($count_tickets)['total'];
echo "<p>Tickets en tabla nueva: $tickets_count</p>";

if ($old_table_exists) {
    $count_old_tickets = mysqli_query($con, "SELECT COUNT(*) as total FROM ticket");
    $old_tickets_count = mysqli_fetch_array($count_old_tickets)['total'];
    echo "<p>Tickets en tabla antigua: $old_tickets_count</p>";
    
    if ($old_tickets_count > 0 && $tickets_count == 0) {
        echo "<h3>Migrando datos de tabla antigua...</h3>";
        
        // Migrar usuarios primero
        $migrate_users = "INSERT IGNORE INTO usuarios (nombre, email, password, rol)
                         SELECT 
                             SUBSTRING_INDEX(email_id, '@', 1) as nombre,
                             email_id,
                             'temp123' as password,
                             'cliente' as rol
                         FROM ticket 
                         WHERE email_id NOT IN (SELECT email FROM usuarios)
                         GROUP BY email_id";
        
        if (mysqli_query($con, $migrate_users)) {
            echo "<p style='color: green;'>Usuarios migrados correctamente.</p>";
        } else {
            echo "<p style='color: red;'>Error migrando usuarios: " . mysqli_error($con) . "</p>";
        }
        
        // Migrar tickets
        $migrate_tickets = "INSERT INTO tickets (
                               ticket_id, 
                               titulo, 
                               descripcion, 
                               estado, 
                               cliente_id, 
                               fecha_creacion,
                               admin_remark
                           )
                           SELECT 
                               CONCAT('TK-', LPAD(t.id, 6, '0')) as ticket_id,
                               COALESCE(t.subject, 'Sin título') as titulo,
                               COALESCE(t.ticket, 'Sin descripción') as descripcion,
                               CASE 
                                   WHEN t.status = 'Open' THEN 'nuevo'
                                   WHEN t.status = 'Closed' THEN 'cerrado'
                                   WHEN t.status = 'In Process' THEN 'en_proceso'
                                   ELSE 'nuevo'
                               END as estado,
                               u.id as cliente_id,
                               COALESCE(t.posting_date, NOW()) as fecha_creacion,
                               t.admin_remark
                           FROM ticket t
                           LEFT JOIN usuarios u ON u.email = t.email_id";
        
        if (mysqli_query($con, $migrate_tickets)) {
            echo "<p style='color: green;'>Tickets migrados correctamente.</p>";
        } else {
            echo "<p style='color: red;'>Error migrando tickets: " . mysqli_error($con) . "</p>";
        }
    }
}

// Verificar datos finales
$final_count = mysqli_query($con, "SELECT COUNT(*) as total FROM tickets");
$final_tickets_count = mysqli_fetch_array($final_count)['total'];
echo "<h3>Resultado final: $final_tickets_count tickets en la tabla 'tickets'</h3>";

// Mostrar algunos tickets de ejemplo
if ($final_tickets_count > 0) {
    echo "<h3>Tickets de ejemplo:</h3>";
    $sample_tickets = mysqli_query($con, "SELECT ticket_id, titulo, estado, fecha_creacion FROM tickets LIMIT 5");
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Título</th><th>Estado</th><th>Fecha</th></tr>";
    while ($ticket = mysqli_fetch_array($sample_tickets)) {
        echo "<tr>";
        echo "<td>" . $ticket['ticket_id'] . "</td>";
        echo "<td>" . $ticket['titulo'] . "</td>";
        echo "<td>" . $ticket['estado'] . "</td>";
        echo "<td>" . $ticket['fecha_creacion'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "<p><a href='view-tickets.php'>Ir a Ver Tickets</a></p>";
echo "<p><a href='admin/manage-tickets.php'>Ir a Administrar Tickets</a></p>";
?>