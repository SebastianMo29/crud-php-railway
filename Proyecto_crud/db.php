<?php
// Lee las variables de entorno definidas en docker-compose.yml
$servidor = getenv('MYSQL_HOST') ?: "localhost"; 
$usuario = getenv('MYSQL_USER') ?: "root";       
$clave = getenv('MYSQL_PASSWORD') ?: "";         
$base_de_datos = getenv('MYSQL_DATABASE') ?: "crud_db"; 

// Crea la conexión
$mysqli = new mysqli($servidor, $usuario, $clave, $base_de_datos);

// Verifica la conexión
if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}
// ... resto de tu db.php
?>