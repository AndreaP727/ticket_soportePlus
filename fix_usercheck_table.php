<?php
include("dbconnection.php");

echo "<h2>🔧 Arreglando tabla usercheck faltante...</h2>";

// Crear tabla usercheck para el registro de accesos
$sql = "CREATE TABLE IF NOT EXISTS `usercheck` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `logindate` date NOT NULL,
  `logintime` time NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `mac` varchar(17) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE,
  INDEX `idx_user_id` (`user_id`),
  INDEX `idx_logindate` (`logindate`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($con, $sql)) {
    echo "<p style='color: green;'>✅ Tabla 'usercheck' creada correctamente</p>";
} else {
    echo "<p style='color: red;'>❌ Error creando tabla 'usercheck': " . mysqli_error($con) . "</p>";
}

// Verificar que la tabla existe
$check = mysqli_query($con, "SHOW TABLES LIKE 'usercheck'");
if (mysqli_num_rows($check) > 0) {
    echo "<p style='color: green;'>✅ Tabla 'usercheck' confirmada en base de datos</p>";
    
    // Agregar algunos datos de ejemplo basados en usuarios existentes
    $sample_data = "INSERT IGNORE INTO `usercheck` (`logindate`, `logintime`, `user_id`, `username`, `email`, `ip`, `city`, `country`) 
                   SELECT 
                       CURDATE() as logindate,
                       CURTIME() as logintime,
                       u.id as user_id,
                       u.nombre as username,
                       u.email,
                       '192.168.1.100' as ip,
                       'Ciudad Ejemplo' as city,
                       'País Ejemplo' as country
                   FROM usuarios u 
                   WHERE u.rol IN ('cliente', 'tecnico', 'admin')
                   LIMIT 5";
    
    if (mysqli_query($con, $sample_data)) {
        echo "<p style='color: green;'>✅ Datos de ejemplo de accesos agregados</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ No se pudieron agregar datos de ejemplo: " . mysqli_error($con) . "</p>";
    }
} else {
    echo "<p style='color: red;'>❌ La tabla 'usercheck' no se pudo crear</p>";
}

// Verificar datos en la tabla
$count_check = mysqli_query($con, "SELECT COUNT(*) as total FROM usercheck");
if ($count_check) {
    $count = mysqli_fetch_array($count_check)['total'];
    echo "<p style='color: blue;'>📊 Registros de acceso en tabla: <strong>$count</strong></p>";
    
    if ($count > 0) {
        echo "<h3>📋 Últimos accesos registrados:</h3>";
        $recent_access = mysqli_query($con, "SELECT username, email, logindate, logintime, ip FROM usercheck ORDER BY id DESC LIMIT 3");
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #f0f0f0;'><th>Usuario</th><th>Email</th><th>Fecha</th><th>Hora</th><th>IP</th></tr>";
        while ($access = mysqli_fetch_array($recent_access)) {
            echo "<tr>";
            echo "<td>" . $access['username'] . "</td>";
            echo "<td>" . $access['email'] . "</td>";
            echo "<td>" . $access['logindate'] . "</td>";
            echo "<td>" . $access['logintime'] . "</td>";
            echo "<td>" . $access['ip'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
}

echo "<h3>🔗 Probar funcionalidad:</h3>";
echo "<p><a href='admin/user-access-log.php'>Probar Registro de Accesos</a></p>";
echo "<p><a href='login.php'>Probar Login (generará nuevo registro)</a></p>";
echo "<p><a href='verificar_errores.php'>Verificar Estado General</a></p>";

echo "<h3>💡 Próximos pasos:</h3>";
echo "<p>1. La tabla usercheck ahora existe y tiene datos de ejemplo</p>";
echo "<p>2. El sistema de registro de accesos debería funcionar</p>";
echo "<p>3. Considera actualizar login.php para registrar accesos automáticamente</p>";
?>