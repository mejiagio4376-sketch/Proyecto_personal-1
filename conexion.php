<?php
function obtenerConexion() {
    $host = "localhost";
    $usuario = "root";
    $pass = "";
    $nombre_bd = "productos_electronicos";

    $conexion = new mysqli($host, $usuario, $pass, $nombre_bd);

    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    $conexion->set_charset("utf8mb4");

    return $conexion;
}
?>