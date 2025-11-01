<?php
session_start();

// Inicializar el array de productos en la sesión
if (!isset($_SESSION['productos'])) {
    $_SESSION['productos'] = [];
}

// Manejo del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener datos del formulario
    $fecha = $_POST['fecha'];
    $nombreCliente = $_POST['nombreCliente'];
    $telefonoCliente = $_POST['telefonoCliente'];
    $correoElectronico = $_POST['correoElectronico'];
    $nit = $_POST['nit'];
    $productos = isset($_POST['productos']) ? json_decode($_POST['productos'], true) : [];

    // Validación de campos obligatorios
    if (empty($fecha) || empty($nombreCliente) || empty($telefonoCliente) || empty($correoElectronico) || empty($nit)) {
        echo "<script>alert('Por favor, complete todos los campos obligatorios');</script>";
    } elseif (!filter_var($correoElectronico, FILTER_VALIDATE_EMAIL)) {
        // Validación de formato de correo electrónico
        echo "<script>alert('Por favor, ingrese un correo electrónico válido');</script>";
    } else {
        // Aquí podrías procesar la factura, por ejemplo, guardarla en la base de datos
        header("Location: factura.php?fecha=$fecha&nombreCliente=$nombreCliente&telefonoCliente=$telefonoCliente&correoElectronico=$correoElectronico&nit=$nit");
        exit();
    }
}

// Si se están agregando productos, almacenarlos en la sesión
if (isset($_POST['agregarProductos'])) {
    $producto = $_POST['producto'];
    $precio = $_POST['precio'];
    $cantidad = $_POST['cantidad'];
    
    if ($producto && is_numeric($precio) && is_numeric($cantidad)) {
        $_SESSION['productos'][] = ['producto' => $producto, 'precio' => $precio, 'cantidad' => $cantidad];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generar Factura</title>
    <style>
        .autocomplete-suggestion {
            cursor: pointer;
            background-color: #f0f0f0;
            padding: 5px;
            border: 1px solid #ccc;
        }
    </style>
</head>
<body>
    <h1>Generar Factura</h1>
    <form method="post" id="facturaForm">
        <label for="fecha">Fecha:</label>
        <input type="date" id="fecha" name="fecha" required><br>

        <label for="nombreCliente">Nombre del Cliente:</label>
        <input type="text" id="nombreCliente" name="nombreCliente" required><br>

        <label for="telefonoCliente">Teléfono del Cliente:</label>
        <input type="text" id="telefonoCliente" name="telefonoCliente" required><br>

        <label for="correoElectronico">Correo Electrónico:</label>
        <input type="text" id="correoElectronico" name="correoElectronico" required>
        <div id="emailSuggestions"></div><br>

        <label for="nit">NIT:</label>
        <input type="text" id="nit" name="nit" required><br>

        <button type="button" onclick="agregarProductos()">Agregar Productos</button>
        <button type="submit">Generar Factura</button>
    </form>

    <script>
        let productos = <?php echo json_encode($_SESSION['productos']); ?>;
        const emailDomains = ["gmail.com", "hotmail.com", "yahoo.com", "gmail.es", "hotmail.es", "yahoo.es"];

        document.addEventListener('DOMContentLoaded', () => {
            const correoInput = document.getElementById('correoElectronico');
            const emailSuggestions = document.getElementById('emailSuggestions');

            correoInput.addEventListener('input', () => {
                const inputValue = correoInput.value;
                emailSuggestions.innerHTML = '';

                if (inputValue.includes('@')) {
                    const domainPart = inputValue.split('@')[1];
                    const suggestions = emailDomains
                        .filter(domain => domain.startsWith(domainPart))
                        .map(domain => `${inputValue.split('@')[0]}@${domain}`);

                    suggestions.forEach(suggestion => {
                        const div = document.createElement('div');
                        div.classList.add('autocomplete-suggestion');
                        div.textContent = suggestion;
                        div.addEventListener('click', () => {
                            correoInput.value = suggestion;
                            emailSuggestions.innerHTML = '';
                        });
                        emailSuggestions.appendChild(div);
                    });
                }
            });

            document.addEventListener('click', (event) => {
                if (!correoInput.contains(event.target)) {
                    emailSuggestions.innerHTML = '';
                }
            });
        });

        function agregarProductos() {
            let continuar = true;

            while (continuar) {
                const producto = prompt("Ingrese el nombre del producto (o 'fin' para terminar):");
                if (producto.toLowerCase() === 'fin') {
                    continuar = false;
                } else {
                    const precio = parseFloat(prompt("Ingrese el precio del producto:"));
                    const cantidad = parseInt(prompt("Ingrese la cantidad:"));
                    if (producto && !isNaN(precio) && !isNaN(cantidad)) {
                        // Hacer una solicitud para agregar el producto
                        const formData = new FormData();
                        formData.append('agregarProductos', true);
                        formData.append('producto', producto);
                        formData.append('precio', precio);
                        formData.append('cantidad', cantidad);

                        fetch(window.location.href, {
                            method: 'POST',
                            body: formData
                        }).then(() => {
                            // Actualizar la lista de productos
                            productos.push({ producto, precio, cantidad });
                        });
                    }
                }
            }
        }
    </script>
</body>
</html>
