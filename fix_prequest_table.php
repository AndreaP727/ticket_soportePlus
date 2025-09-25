<?php
include("dbconnection.php");

echo "<h2>Arreglando tabla prequest faltante...</h2>";

// Crear tabla prequest para compatibilidad
$sql = "CREATE TABLE IF NOT EXISTS `prequest` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contactno` varchar(20) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `services` text DEFAULT NULL,
  `others` text DEFAULT NULL,
  `query` longtext DEFAULT NULL,
  `posting_date` date DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pendiente',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (mysqli_query($con, $sql)) {
    echo "<p style='color: green;'>✅ Tabla 'prequest' creada correctamente</p>";
} else {
    echo "<p style='color: red;'>❌ Error creando tabla 'prequest': " . mysqli_error($con) . "</p>";
}

// Verificar que la tabla existe
$check = mysqli_query($con, "SHOW TABLES LIKE 'prequest'");
if (mysqli_num_rows($check) > 0) {
    echo "<p style='color: green;'>✅ Tabla 'prequest' confirmada en base de datos</p>";
    
    // Agregar algunos datos de ejemplo para evitar errores
    $sample_data = "INSERT IGNORE INTO `prequest` (`name`, `email`, `contactno`, `company`, `services`, `query`, `posting_date`) VALUES 
        ('Cliente Ejemplo', 'cliente@ejemplo.com', '555-0123', 'Empresa Ejemplo', '[\"Soporte Técnico\"]', 'Consulta de ejemplo', CURDATE())";
    
    if (mysqli_query($con, $sample_data)) {
        echo "<p style='color: green;'>✅ Datos de ejemplo agregados</p>";
    }
} else {
    echo "<p style='color: red;'>❌ La tabla 'prequest' no se pudo crear</p>";
}

// Verificar también que las otras tablas necesarias existen
$tables_to_check = ['usuarios', 'tickets', 'categorias', 'comentarios', 'adjuntos', 'encuestas'];
echo "<h3>Verificando otras tablas necesarias:</h3>";

foreach ($tables_to_check as $table) {
    $check = mysqli_query($con, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($check) > 0) {
        echo "<p style='color: green;'>✅ Tabla '$table' existe</p>";
    } else {
        echo "<p style='color: red;'>❌ Tabla '$table' NO existe</p>";
    }
}

echo "<h3>Estado del sistema:</h3>";
echo "<p><a href='dashboard.php'>Probar Dashboard</a></p>";
echo "<p><a href='admin/manage-quotes.php'>Probar Gestión de Servicios</a></p>";
echo "<p><a href='view-tickets.php'>Probar Ver Tickets</a></p>";
?>