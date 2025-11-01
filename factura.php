<?php
// factura.php
session_start();
include_once("conexion_oracle.php");

// --- Gestión de productos en sesión (add / edit / delete) ---
if (!isset($_SESSION['productos']) || !is_array($_SESSION['productos'])) {
  $_SESSION['productos'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
  $action = $_POST['action'];

  if ($action === 'add') {
    $nuevo = [
      'producto' => trim($_POST['producto'] ?? ''),
      'precio' => floatval($_POST['precio'] ?? 0),
      'cantidad' => intval($_POST['cantidad'] ?? 0)
    ];

    // Validación mínima antes de agregar
    if ($nuevo['producto'] !== '' && $nuevo['precio'] > 0 && $nuevo['cantidad'] > 0) {
      $_SESSION['productos'][] = $nuevo;
    }
  } elseif ($action === 'edit' && isset($_POST['index'])) {
    $i = intval($_POST['index']);
    if (isset($_SESSION['productos'][$i])) {
      $editado = [
        'producto' => trim($_POST['producto'] ?? ''),
        'precio' => floatval($_POST['precio'] ?? 0),
        'cantidad' => intval($_POST['cantidad'] ?? 0)
      ];
      if ($editado['producto'] !== '' && $editado['precio'] > 0 && $editado['cantidad'] > 0) {
        $_SESSION['productos'][$i] = $editado;
      }
    }
  } elseif ($action === 'delete' && isset($_POST['index'])) {
    $i = intval($_POST['index']);
    if (isset($_SESSION['productos'][$i])) {
      unset($_SESSION['productos'][$i]);
      // Reindex array para evitar índices faltantes
      $_SESSION['productos'] = array_values($_SESSION['productos']);
    }
  }

  // Evitar reenvío del formulario al actualizar la página
  header("Location: factura.php");
  exit();
}

// Recuperar productos y cliente para mostrar
$productos = $_SESSION['productos'] ?? [];
$fecha = $_SESSION['fecha'] ?? date("d/m/Y");
$nombreCliente = $_SESSION['nombreCliente'] ?? "Cliente Ejemplo";
$telefonoCliente = $_SESSION['telefonoCliente'] ?? "0000000000";
$correoElectronico = $_SESSION['correoElectronico'] ?? "correo@ejemplo.com";
$nombreAlmacen = $_SESSION['nombreAlmacen'] ?? "El Fondo Del Éxito local 51";
$nit = $_SESSION['nit'] ?? "123456789";
$direccionEstablecimiento = $_SESSION['direccionEstablecimiento'] ?? "Calle 162a 8-15";

// Obtener número de factura real desde Oracle
$numeroFactura = $_SESSION['numeroFactura'] ?? '0001';

?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Factura de Compra</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
  <div class="container mt-4 position-relative">
    <div style="position:absolute; top:0; right:0; font-weight:bold; font-size:1.2rem;">
      Número de Factura: <?= htmlspecialchars($numeroFactura) ?>
    </div>

    <h1 class="text-center">Factura de Compra</h1>

    <div class="row mt-4">
      <div class="col-md-6">
        <p><strong>Fecha:</strong> <?= htmlspecialchars($fecha) ?></p>
        <p><strong>Cliente:</strong> <?= htmlspecialchars($nombreCliente) ?></p>
        <p><strong>Teléfono:</strong> <?= htmlspecialchars($telefonoCliente) ?></p>
        <p><strong>Correo:</strong> <?= htmlspecialchars($correoElectronico) ?></p>
      </div>
      <div class="col-md-6">
        <p><strong>Almacén:</strong> <?= htmlspecialchars($nombreAlmacen) ?></p>
        <p><strong>NIT:</strong> <?= htmlspecialchars($nit) ?></p>
        <p><strong>Dirección:</strong> <?= htmlspecialchars($direccionEstablecimiento) ?></p>
        <p><strong>Vendedor:</strong> <span id="nombreVendedor">No asignado</span></p>
      </div>
    </div>

    <div class="table-responsive mt-4">
      <table class="table table-bordered">
        <thead class="table-dark">
          <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
            <th>
              Acciones
              <button type="button" class="btn btn-sm btn-success ms-2" onclick="abrirAgregarProducto()">Agregar</button>
            </th>
          </tr>
        </thead>
        <tbody>
          <?php
          $subtotal = 0;
          if (!empty($productos)) {
            foreach ($productos as $i => $p) {
              $sub = $p['precio'] * $p['cantidad'];
              $subtotal += $sub;
          ?>
              <tr>
                <td><?= htmlspecialchars($p['producto']) ?></td>
                <td><?= number_format($p['precio'], 2) ?></td>
                <td><?= htmlspecialchars($p['cantidad']) ?></td>
                <td><?= number_format($sub, 2) ?></td>
                <td>
                  <button class="btn btn-sm btn-warning"
                    onclick='editarProducto(<?= $i ?>, "<?= htmlspecialchars($p['producto'], ENT_QUOTES) ?>", <?= $p['precio'] ?>, <?= $p['cantidad'] ?>)'>
                    Editar
                  </button>
                  <form method="post" style="display:inline-block" onsubmit="return confirm('¿Eliminar este producto?');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="index" value="<?= $i ?>">
                    <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                  </form>
                </td>
              </tr>
          <?php
            }
          } else {
            echo "<tr><td colspan='5' class='text-center'>No hay productos agregados</td></tr>";
          }
          ?>
        </tbody>
      </table>
    </div>

    <?php
    $iva = $subtotal * 0.19;
    $total = $subtotal + $iva;
    ?>
    <div class="mt-3">
      <p><strong>Subtotal:</strong> $<?= number_format($subtotal, 2) ?></p>
      <p><strong>IVA (19%):</strong> $<?= number_format($iva, 2) ?></p>
      <p><strong>Total:</strong> $<?= number_format($total, 2) ?></p>
    </div>

    <div class="mt-4 text-center">
      <button class="btn btn-secondary" onclick="volverAlInicio()">Volver al Inicio</button>
      <button class="btn btn-warning" onclick="asignarVendedor()">Asignar Vendedor</button>
      <button class="btn btn-success" onclick="window.print()">Imprimir Factura</button>
    </div>
  </div>

  <!-- Modal para productos -->
  <div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form method="post" class="modal-content" id="productModalForm">
        <div class="modal-header">
          <h5 class="modal-title" id="productModalTitle">Agregar Producto</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="action" id="modalAction" value="add">
          <input type="hidden" name="index" id="modalIndex" value="">
          <div class="mb-3">
            <label class="form-label">Producto</label>
            <input type="text" name="producto" id="modalProducto" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Precio</label>
            <input type="number" step="0.01" name="precio" id="modalPrecio" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Cantidad</label>
            <input type="number" name="cantidad" id="modalCantidad" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-success" id="modalSaveBtn">Guardar</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    function asignarVendedor() {
      Swal.fire({
        title: 'Ingrese el nombre del vendedor',
        input: 'text',
        inputPlaceholder: 'Nombre del vendedor',
        showCancelButton: true,
        confirmButtonText: 'Guardar',
        cancelButtonText: 'Cancelar',
        inputValidator: (value) => {
          if (!value) return 'Debes ingresar un nombre';
        }
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById('nombreVendedor').textContent = result.value;
          Swal.fire({
            icon: 'success',
            title: 'Vendedor asignado',
            text: 'Se asignó correctamente el vendedor a la factura.'
          });
        }
      });
    }

    function abrirAgregarProducto() {
      document.getElementById('productModalTitle').textContent = 'Agregar Producto';
      document.getElementById('modalAction').value = 'add';
      document.getElementById('modalIndex').value = '';
      document.getElementById('modalProducto').value = '';
      document.getElementById('modalPrecio').value = '';
      document.getElementById('modalCantidad').value = '';
      new bootstrap.Modal(document.getElementById('productModal')).show();
    }

    function editarProducto(index, producto, precio, cantidad) {
      document.getElementById('productModalTitle').textContent = 'Editar Producto';
      document.getElementById('modalAction').value = 'edit';
      document.getElementById('modalIndex').value = index;
      document.getElementById('modalProducto').value = producto;
      document.getElementById('modalPrecio').value = precio;
      document.getElementById('modalCantidad').value = cantidad;
      new bootstrap.Modal(document.getElementById('productModal')).show();
    }

    function volverAlInicio() {
      Swal.fire({
        title: '¿Estás seguro?',
        text: "Se limpiará toda la venta actual",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, volver',
        cancelButtonText: 'Cancelar'
      }).then((result) => {
        if (result.isConfirmed) {
          fetch('clear_session.php', {
              method: 'POST',
              credentials: 'same-origin'
            })
            .then(() => {
              window.location.href = 'index.php?clean=' + Date.now();
            })
            .catch(() => {
              window.location.href = 'index.php?clean=' + Date.now();
            });
        }
      });
    }
  </script>
</body>

</html>