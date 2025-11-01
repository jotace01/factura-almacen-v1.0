<?php
// Obtener parámetros de la URL
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';
$nombreCliente = isset($_GET['nombreCliente']) ? $_GET['nombreCliente'] : '';
$telefonoCliente = isset($_GET['telefonoCliente']) ? $_GET['telefonoCliente'] : '';
$correoElectronico = isset($_GET['correoElectronico']) ? $_GET['correoElectronico'] : '';
$nombreAlmacen = isset($_GET['nombreAlmacen']) ? $_GET['nombreAlmacen'] : '';
$nit = isset($_GET['nit']) ? $_GET['nit'] : '';
$direccionEstablecimiento = isset($_GET['direccionEstablecimiento']) ? $_GET['direccionEstablecimiento'] : '';
$productos = isset($_GET['productos']) ? json_decode($_GET['productos'], true) : [];

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Generando Factura</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/styles.css" />
</head>
<body>
  <div class="container mt-5">
    <div class="text-center mb-4">
      <h1>Feria Artesanal El Fondo Del Exito <br>Factura De Compra</h1>
    </div>

    <div class="table-responsive mb-4">
      <table class="table table-bordered mx-auto">
        <tbody>
          <tr>
            <th>Nombre Del Almacén:</th>
            <td id="nombreAlmacen"><?php echo htmlspecialchars($nombreAlmacen); ?></td>
          </tr>
          <tr>
            <th>NIT:</th>
            <td id="nit"><?php echo htmlspecialchars($nit); ?></td>
          </tr>
          <tr>
            <th>Dirección del Establecimiento:</th>
            <td id="direccionEstablecimiento"><?php echo htmlspecialchars($direccionEstablecimiento); ?></td>
          </tr>
          <tr>
            <th>Fecha:</th>
            <td id="fecha"><?php echo htmlspecialchars($fecha); ?></td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="table-responsive mb-4">
      <table class="table table-bordered mx-auto">
        <tbody>
          <tr>
            <th>Nombre Cliente:</th>
            <td id="nombreCliente"><?php echo htmlspecialchars($nombreCliente); ?></td>
          </tr>
          <tr>
            <th>Teléfono:</th>
            <td id="telefonoCliente"><?php echo htmlspecialchars($telefonoCliente); ?></td>
          </tr>
          <tr>
            <th>Correo Electrónico:</th>
            <td id="correoElectronico"><?php echo htmlspecialchars($correoElectronico); ?></td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="table-responsive mb-4">
      <table class="table table-bordered mx-auto">
        <thead class="table-dark">
          <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody id="productos">
          <?php
          $subtotal = 0;
          foreach ($productos as $index => $producto) {
              $subtotalProducto = $producto['precio'] * $producto['cantidad'];
              $subtotal += $subtotalProducto;
              echo "
                <tr>
                  <td>" . htmlspecialchars($producto['producto']) . "</td>
                  <td>" . number_format($producto['precio'], 2) . "</td>
                  <td>" . htmlspecialchars($producto['cantidad']) . "</td>
                  <td>" . number_format($subtotalProducto, 2) . "</td>
                  <td>
                    <button class='btn btn-warning btn-sm' onclick='editarProducto($index)'>Editar</button>
                    <button class='btn btn-danger btn-sm' onclick='eliminarProducto($index)'>Eliminar</button>
                  </td>
                </tr>
              ";
          }
          ?>
        </tbody>
      </table>
    </div>

    <div class="table-responsive mb-4">
      <table class="table table-bordered mx-auto">
        <tbody>
          <tr>
            <th>Subtotal:</th>
            <td id="subtotal"><?php echo number_format($subtotal, 2); ?></td>
          </tr>
          <tr>
            <th>IVA (19%):</th>
            <td id="iva"><?php echo number_format($subtotal * 0.19, 2); ?></td>
          </tr>
          <tr>
            <th>Total:</th>
            <td id="total"><?php echo number_format($subtotal * 1.19, 2); ?></td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="text-center mb-4">
      <a href="index.html" class="btn btn-secondary">Volver a la Página Principal</a>
      <button id="imprimirFactura" class="btn btn-primary">Imprimir Factura</button>
      <button id="enviarFactura" class="btn btn-success">Enviar Factura por Correo</button>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
  <script>
    const productos = <?php echo json_encode($productos); ?>;

    document.addEventListener('DOMContentLoaded', () => {
      // Botón de imprimir
      document.getElementById('imprimirFactura').addEventListener('click', () => {
        window.print();
      });

      // Botón de enviar por correo
      document.getElementById('enviarFactura').addEventListener('click', () => {
        enviarFacturaPorCorreo();
      });

      // Función para editar un producto
      window.editarProducto = function(index) {
        const producto = prompt("Ingrese el nombre del producto:", productos[index].producto);
        const precio = parseFloat(prompt("Ingrese el precio del producto:", productos[index].precio));
        const cantidad = parseInt(prompt("Ingrese la cantidad:", productos[index].cantidad));

        if (producto && !isNaN(precio) && !isNaN(cantidad)) {
          productos[index] = { producto, precio, cantidad };
          location.reload(); // Recargar para reflejar los cambios
        }
      }

      // Función para eliminar un producto
      window.eliminarProducto = function(index) {
        if (confirm("¿Está seguro de que desea eliminar este producto?")) {
          productos.splice(index, 1);
          location.reload(); // Recargar para reflejar los cambios
        }
      }

      // Función para enviar la factura por correo
      function enviarFacturaPorCorreo() {
        // Aquí debes implementar el envío por correo utilizando emailjs o tu método preferido.
        alert("Función de envío de correo no implementada.");
      }
    });
  </script>
</body>
</html>
