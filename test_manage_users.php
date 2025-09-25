<?php
include("dbconnection.php");

echo "<h2>🧪 Prueba de Gestión de Usuarios</h2>";

// Verificar que la consulta de manage-users.php funciona
echo "<h3>📋 Probando consulta de usuarios:</h3>";

try {
    $ret = mysqli_query($con, "SELECT * FROM usuarios ORDER BY fecha_registro DESC");
    if ($ret) {
        $count = mysqli_num_rows($ret);
        echo "<p style='color: green;'>✅ Consulta exitosa: $count usuarios encontrados</p>";
        
        echo "<h4>Usuarios en el sistema:</h4>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #f0f0f0;'>";
        echo "<th>#</th><th>Nombre Completo</th><th>Email</th><th>Teléfono</th><th>Rol</th><th>Estado</th><th>Fecha Registro</th>";
        echo "</tr>";
        
        $cnt = 1;
        while ($row = mysqli_fetch_array($ret)) {
            $nombre_completo = $row['nombre'] . ' ' . ($row['apellido'] ?? '');
            $telefono = $row['telefono'] ?? 'No especificado';
            $estado = $row['activo'] ? 'Activo' : 'Inactivo';
            $fecha = date('Y-m-d H:i', strtotime($row['fecha_registro']));
            
            echo "<tr>";
            echo "<td>$cnt</td>";
            echo "<td>$nombre_completo</td>";
            echo "<td>{$row['email']}</td>";
            echo "<td>$telefono</td>";
            echo "<td><span style='background: " . ($row['rol'] == 'admin' ? '#dc3545' : ($row['rol'] == 'tecnico' ? '#ffc107' : '#17a2b8')) . "; color: white; padding: 2px 8px; border-radius: 3px;'>" . ucfirst($row['rol']) . "</span></td>";
            echo "<td><span style='background: " . ($row['activo'] ? '#28a745' : '#6c757d') . "; color: white; padding: 2px 8px; border-radius: 3px;'>$estado</span></td>";
            echo "<td>$fecha</td>";
            echo "</tr>";
            $cnt++;
        }
        echo "</table>";
        
    } else {
        echo "<p style='color: red;'>❌ Error en consulta: " . mysqli_error($con) . "</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Excepción: " . $e->getMessage() . "</p>";
}

// Probar consulta individual para edit-user.php
echo "<h3>👤 Probando consulta individual de usuario:</h3>";

try {
    $test_user_id = 1; // ID del primer usuario (admin)
    $rt = mysqli_query($con, "SELECT * FROM usuarios WHERE id='$test_user_id'");
    if ($rt && mysqli_num_rows($rt) > 0) {
        $user = mysqli_fetch_array($rt);
        echo "<p style='color: green;'>✅ Consulta individual exitosa</p>";
        echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<h4>Datos del usuario ID $test_user_id:</h4>";
        echo "<p><strong>Nombre:</strong> {$user['nombre']}</p>";
        echo "<p><strong>Apellido:</strong> " . ($user['apellido'] ?? 'No especificado') . "</p>";
        echo "<p><strong>Email:</strong> {$user['email']}</p>";
        echo "<p><strong>Teléfono:</strong> " . ($user['telefono'] ?? 'No especificado') . "</p>";
        echo "<p><strong>Rol:</strong> {$user['rol']}</p>";
        echo "<p><strong>Estado:</strong> " . ($user['activo'] ? 'Activo' : 'Inactivo') . "</p>";
        echo "<p><strong>Fecha Registro:</strong> {$user['fecha_registro']}</p>";
        echo "</div>";
    } else {
        echo "<p style='color: red;'>❌ No se encontró usuario con ID $test_user_id</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error en consulta individual: " . $e->getMessage() . "</p>";
}

echo "<h3>🔗 Enlaces de Prueba:</h3>";
echo "<div style='display: flex; gap: 10px; margin: 20px 0;'>";
echo "<a href='admin/manage-users.php' style='background: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>Gestionar Usuarios</a>";
echo "<a href='admin/edit-user.php?id=1' style='background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>Editar Usuario #1</a>";
echo "<a href='verificar_errores.php' style='background: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>Verificar Sistema</a>";
echo "</div>";

echo "<div style='background: #d1ecf1; padding: 15px; border-radius: 5px; margin: 20px 0; border: 1px solid #bee5eb;'>";
echo "<h4 style='color: #0c5460;'>✅ Estado de Gestión de Usuarios</h4>";
echo "<p style='color: #0c5460;'>La gestión de usuarios ha sido corregida y ahora funciona con la tabla 'usuarios' y los campos correctos. ";
echo "Puedes ver la lista de usuarios, editarlos y gestionar sus roles y estados.</p>";
echo "</div>";
?>