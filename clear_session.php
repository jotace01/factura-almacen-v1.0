<?php
// clear_session.php
session_start();

// Limpiar específicamente todas las variables de la venta actual
$variablesLimpiar = ['fecha', 'nombreCliente', 'telefonoCliente', 'correoElectronico', 
                     'nombreAlmacen', 'nit', 'direccionEstablecimiento', 'productos'];

foreach ($variablesLimpiar as $variable) {
    if (isset($_SESSION[$variable])) {
        unset($_SESSION[$variable]);
    }
}

// Inicializar array de productos vacío
$_SESSION['productos'] = [];

// Responder JSON
header('Content-Type: application/json');
echo json_encode([
    'status' => 'ok', 
    'message' => 'Sesión de venta limpiada correctamente',
    'productos_limpiados' => true
]);
exit;
?>