<?php
include("dbconnection.php");

echo "Campos en tabla usuarios:\n";
$result = mysqli_query($con, 'DESCRIBE usuarios');
while ($row = mysqli_fetch_array($result)) {
    echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
}
?>