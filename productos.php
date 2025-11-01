<?php
session_start();

// Inicializar array de productos en la sesión
if (!isset($_SESSION['productos'])) {
    $_SESSION['productos'] = [];
}

// Opción para limpiar productos desde el fetch - CORREGIDO
if (isset($_GET['limpiar']) && $_GET['limpiar'] == '1') {
    $_SESSION['productos'] = [];
    header('Content-Type: application/json');
    echo json_encode(['status' => 'success', 'message' => 'Productos limpiados']);
    exit;
}

// Manejo del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar si es el formulario de agregar producto
    if (isset($_POST['producto']) && isset($_POST['precio']) && isset($_POST['cantidad'])) {
        $producto = trim($_POST['producto'] ?? '');
        $precio = $_POST['precio'] ?? 0;
        $cantidad = $_POST['cantidad'] ?? 0;

        if (!empty($producto) && is_numeric($precio) && is_numeric($cantidad) && $precio > 0 && $cantidad > 0) {
            $_SESSION['productos'][] = [
                'producto' => $producto,
                'precio' => (float)$precio,
                'cantidad' => (int)$cantidad
            ];

            // Redirigir para evitar reenvío del formulario
            header('Location: producto.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Gestión de Productos</h1>

        <!-- Botones principales -->
        <div class="text-center mb-3">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalProducto">
                Agregar Producto
            </button>
            <a href="factura.php" class="btn btn-primary">Ir a Factura</a>
            <button class="btn btn-secondary" onclick="irAPaginaPrincipal()">Página Principal</button>
            <button class="btn btn-danger" id="btnLimpiar">Limpiar Productos</button>
        </div>

        <!-- Tabla de productos agregados -->
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody id="tablaProductos">
                    <?php
                    $total = 0;
                    if (!empty($_SESSION['productos'])) {
                        foreach ($_SESSION['productos'] as $prod) {
                            $subtotal = $prod['precio'] * $prod['cantidad'];
                            $total += $subtotal;
                            echo "<tr>
                                    <td>" . htmlspecialchars($prod['producto']) . "</td>
                                    <td>$" . number_format($prod['precio'], 2) . "</td>
                                    <td>" . htmlspecialchars($prod['cantidad']) . "</td>
                                    <td>$" . number_format($subtotal, 2) . "</td>
                                  </tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>

            <?php if (!empty($_SESSION['productos'])): ?>
                <div class="alert alert-success">
                    <strong>Total productos: <?= count($_SESSION['productos']) ?></strong> |
                    <strong>Total venta: $<?= number_format($total, 2) ?></strong>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    No hay productos agregados. Haz clic en "Agregar Producto" para comenzar.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal para agregar producto -->
    <div class="modal fade" id="modalProducto" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="producto.php" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Agregar Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="producto" class="form-label">Nombre del Producto *</label>
                        <input type="text" class="form-control" id="producto" name="producto" required
                            placeholder="Ej: Camiseta, Pantalón, Zapatos">
                    </div>
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio *</label>
                        <input type="number" step="0.01" min="0.01" class="form-control" id="precio" name="precio" required
                            placeholder="Ej: 25.99">
                    </div>
                    <div class="mb-3">
                        <label for="cantidad" class="form-label">Cantidad *</label>
                        <input type="number" min="1" class="form-control" id="cantidad" name="cantidad" required
                            placeholder="Ej: 2">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Agregar Producto</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Vaciar campos al abrir modal
        document.getElementById('modalProducto').addEventListener('show.bs.modal', function() {
            document.getElementById('producto').value = '';
            document.getElementById('precio').value = '';
            document.getElementById('cantidad').value = '';
        });

        // Botón limpiar productos - CORREGIDO
        document.getElementById("btnLimpiar").addEventListener("click", function(e) {
            e.preventDefault();

            if (!confirm("¿Estás seguro de limpiar todos los productos? Esta acción no se puede deshacer.")) {
                return;
            }

            const btn = this;
            const originalText = btn.innerHTML;
            btn.innerHTML = 'Limpiando...';
            btn.disabled = true;

            // Limpiar mediante AJAX - RUTA CORREGIDA
            fetch("producto.php?limpiar=1")
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error en la respuesta del servidor');
                    }
                    return response.json();
                })
                .then(data => {
                    console.log("Productos limpiados:", data);
                    // Recargar la página para reflejar cambios
                    location.reload();
                })
                .catch(error => {
                    console.error("Error:", error);
                    alert("Error al limpiar productos. Recargando página...");
                    location.reload();
                })
                .finally(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                });
        });

        // Función para ir a página principal
        function irAPaginaPrincipal() {
            if (!confirm('¿Volver a la página principal? Se limpiará la venta actual.')) return;

            fetch('clear_session.php', {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    window.location.href = 'index.php';
                })
                .catch(error => {
                    window.location.href = 'index.php';
                });
        }

        // Mostrar mensaje si hay productos recién agregados
        <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['producto'])): ?>
            setTimeout(function() {
                alert('Producto agregado correctamente');
            }, 500);
        <?php endif; ?>
    </script>
</body>

</html>