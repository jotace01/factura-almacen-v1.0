<?php
session_start();
include_once("conexion_oracle.php");

// Procesar registro de cliente
$alerta = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registroCliente'])) {
  $nombre = $_POST['nombreCliente'] ?? '';
  $telefono = $_POST['telefonoCliente'] ?? '';
  $correo = $_POST['correoElectronico'] ?? '';
  $fecha = $_POST['fecha'] ?? '';
  $nit = $_POST['nit'] ?? '';

  if (!empty($nombre) && !empty($telefono) && !empty($correo) && !empty($fecha)) {
    if (!$conn) {
      $e = oci_error();
      die("Error en conexión Oracle: " . $e['message']);
    }

    // Insertar cliente y obtener número de factura
    $sql = "INSERT INTO datos_del_cliente (id_cliente, nombre_cliente, telefono, correo_electronico, fecha, numero_factura)
                VALUES (SEQ_CLIENTES.NEXTVAL, :nombre, :telefono, :correo, TO_DATE(:fecha, 'YYYY-MM-DD'), SEQ_NUMERO_FACTURA.NEXTVAL)
                RETURNING numero_factura INTO :num_factura";

    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ":nombre", $nombre);
    oci_bind_by_name($stmt, ":telefono", $telefono);
    oci_bind_by_name($stmt, ":correo", $correo);
    oci_bind_by_name($stmt, ":fecha", $fecha);

    $numeroFactura = 0; // variable para devolver el valor
    oci_bind_by_name($stmt, ":num_factura", $numeroFactura, 10);

    $resultado = oci_execute($stmt, OCI_COMMIT_ON_SUCCESS);

    if ($resultado) {
      // Guardar en sesión para factura.php
      $_SESSION['fecha'] = $fecha;
      $_SESSION['nombreCliente'] = $nombre;
      $_SESSION['telefonoCliente'] = $telefono;
      $_SESSION['correoElectronico'] = $correo;
      $_SESSION['nombreAlmacen'] = 'El Fondo Del Éxito local 51';
      $_SESSION['nit'] = $nit;
      $_SESSION['direccionEstablecimiento'] = 'Calle 162a 8-15';
      $_SESSION['numeroFactura'] = str_pad($numeroFactura, 4, '0', STR_PAD_LEFT);

      // Preparar alerta SweetAlert
      $alerta = "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Cliente registrado',
                        text: 'El cliente se ha agregado correctamente a la base de datos',
                        confirmButtonText: 'Continuar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href='factura.php';
                        }
                    });
                </script>";
    } else {
      $e = oci_error($stmt);
      $alerta = "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Error al registrar cliente',
                        text: '" . addslashes($e['message']) . "'
                    });
                </script>";
    }

    oci_free_statement($stmt);
  } else {
    $alerta = "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'warning',
                    title: 'Campos incompletos',
                    text: 'Debe completar todos los campos antes de continuar.'
                });
            </script>";
  }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>El Fondo Del Éxito</title>
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="css/styles.css" />
</head>

<body>
  <div class="container mt-5">
    <div class="text-center mb-4">
      <h1>Feria Artesanal El Fondo Del Exito <br>Factura De Compra</h1>
    </div>

    <div class="table-container mb-4">
      <table class="table table-bordered mx-auto">
        <tbody>
          <tr>
            <th>Nombre Del Almacén:</th>
            <td>El Fondo Del Éxito local 51</td>
          </tr>
          <tr>
            <th>NIT:</th>
            <td><input type="text" class="form-control" id="nit" name="nit" placeholder="Ingrese el NIT" required /></td>
          </tr>
          <tr>
            <th>Dirección del Establecimiento:</th>
            <td>Calle 162a 8-15</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header text-center">
            <h3>Datos del Cliente</h3>
          </div>
          <div class="card-body">
            <form id="clienteForm" method="post">
              <input type="hidden" name="registroCliente" value="1" />

              <!-- Fecha dentro del formulario -->
              <div class="form-inline d-flex justify-content-end mb-3">
                <label for="fecha" class="mr-2">Fecha:</label>
                <input type="date" class="form-control" id="fecha" name="fecha" required value="<?= date('Y-m-d') ?>" />
              </div>

              <div class="form-group">
                <label for="nombreCliente">Nombre Cliente</label>
                <input type="text" class="form-control" id="nombreCliente" name="nombreCliente" required />
              </div>
              <div class="form-group">
                <label for="telefonoCliente">Teléfono</label>
                <input type="text" class="form-control" id="telefonoCliente" name="telefonoCliente" required />
              </div>
              <div class="form-group">
                <label for="correoElectronico">Correo Electrónico</label>
                <input type="text" class="form-control" id="correoElectronico" name="correoElectronico" required autocomplete="off" />
              </div>

              <div class="form-group text-center mt-3">
                <button type="submit" class="btn btn-success">Registrar Cliente y Generar Factura</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

  <?php
  // Mostrar alerta SweetAlert si existe
  if ($alerta) echo $alerta;
  ?>
</body>

</html>