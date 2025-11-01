<?php
session_start();

// Guardar datos del cliente
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['nombreCliente'] = $_POST['nombreCliente'] ?? '';
    $_SESSION['telefonoCliente'] = $_POST['telefonoCliente'] ?? '';
    $_SESSION['correoElectronico'] = $_POST['correoElectronico'] ?? '';
    $_SESSION['nit'] = $_POST['nit'] ?? '';
    $_SESSION['fecha'] = $_POST['fecha'] ?? date("d/m/Y");

    // Datos fijos del almacén
    $_SESSION['nombreAlmacen'] = "El Fondo Del Éxito local 51";
    $_SESSION['direccionEstablecimiento'] = "Calle 162a 8-15";
}

// Redirigir a productos
header("Location: productos.php");
exit;
