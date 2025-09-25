<?php
include("dbconnection.php");

echo "<h2>Prueba de Login</h2>";

// Verificar usuarios disponibles
echo "<h3>Usuarios disponibles para prueba:</h3>";
$users_query = mysqli_query($con, "SELECT id, nombre, email, rol FROM usuarios");
echo "<table border='1' style='border-collapse: collapse;'>";
echo "<tr><th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Acción</th></tr>";
while ($user = mysqli_fetch_array($users_query)) {
    echo "<tr>";
    echo "<td>" . $user['id'] . "</td>";
    echo "<td>" . $user['nombre'] . "</td>";
    echo "<td>" . $user['email'] . "</td>";
    echo "<td>" . $user['rol'] . "</td>";
    echo "<td><a href='test_login.php?test_user=" . $user['email'] . "'>Probar Login</a></td>";
    echo "</tr>";
}
echo "</table>";

// Si se solicita probar un usuario
if (isset($_GET['test_user'])) {
    $test_email = $_GET['test_user'];
    echo "<h3>Probando login para: $test_email</h3>";
    
    // Simular login
    $ret = mysqli_query($con, "SELECT * FROM usuarios WHERE email='$test_email'");
    $num = mysqli_fetch_array($ret);
    
    if ($num) {
        echo "<p style='color: green;'>✓ Usuario encontrado en base de datos</p>";
        echo "<p>ID: " . $num['id'] . "</p>";
        echo "<p>Nombre: " . $num['nombre'] . "</p>";
        echo "<p>Email: " . $num['email'] . "</p>";
        echo "<p>Rol: " . $num['rol'] . "</p>";
        
        // Verificar tickets para este usuario
        if ($num['rol'] == 'cliente') {
            $tickets_query = mysqli_query($con, "SELECT COUNT(*) as total FROM tickets t 
                                                LEFT JOIN usuarios u ON t.cliente_id = u.id 
                                                WHERE u.email = '$test_email'");
            $tickets_count = mysqli_fetch_array($tickets_query)['total'];
            echo "<p>Tickets del cliente: $tickets_count</p>";
            
            if ($tickets_count > 0) {
                echo "<p style='color: green;'>✓ El usuario tiene tickets para mostrar</p>";
                echo "<p><a href='login.php'>Ir al Login Real</a> (usar contraseña: cliente123)</p>";
            } else {
                echo "<p style='color: orange;'>⚠ El usuario no tiene tickets</p>";
            }
        }
    } else {
        echo "<p style='color: red;'>✗ Usuario no encontrado</p>";
    }
}

echo "<h3>Enlaces útiles:</h3>";
echo "<p><a href='login.php'>Página de Login</a></p>";
echo "<p><a href='view-tickets.php'>Ver Tickets (requiere login)</a></p>";
echo "<p><a href='admin/manage-tickets.php'>Administrar Tickets</a></p>";
?>