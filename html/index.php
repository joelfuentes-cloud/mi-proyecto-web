<?php
$host = "servidor-db"; // Nombre del contenedor de la DB
$user = "root";
$pass = "pass123";
$db   = "mi_base_de_datos";

$conn = new mysqli($host, $user, $pass, $db);

echo "<h1>Estado de la Infraestructura</h1>";

if ($conn->connect_error) {
    echo "<p style='color:red;'>❌ Error: No se pudo conectar a MariaDB: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color:green;'>✅ ¡Conexión exitosa! PHP y MariaDB se están hablando perfectamente.</p>";
    echo "<p>Versión del servidor: " . $conn->server_info . "</p>";
}
?>