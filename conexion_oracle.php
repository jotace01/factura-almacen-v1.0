<?php
// conexion/conexion_oracle.php

// Datos de conexión: cámbialos según tu configuración
$usuario = "system";          // o el usuario que uses
$contrasena = "Stefy2020";  // contraseña de Oracle
$cadena_conexion = "localhost/XE"; // XE = nombre del servicio Oracle (puede variar)

$conn = oci_connect($usuario, $contrasena, $cadena_conexion);

if (!$conn) {
    $e = oci_error();
    die("Error al conectar con Oracle: " . $e['message']);
} else {
    // echo "Conexión exitosa con Oracle."; // puedes dejarlo comentado
}
