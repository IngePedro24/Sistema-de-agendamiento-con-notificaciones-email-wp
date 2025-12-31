<?php
$host = "sh00008.hostgator.co";
$usuario = "carlo805_agendamiento";
$clave = ",X-Xz.){uO_@";
$base_de_datos = "carlo805_agendamiento";
$puerto = 3306; 

try {
    $conexion = new PDO(
        "mysql:host=$host;port=$puerto;dbname=$base_de_datos;charset=utf8mb4",
        $usuario,
        $clave,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Error de conexión a la base de datos.");
}
?>
