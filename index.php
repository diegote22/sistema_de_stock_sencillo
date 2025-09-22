<?php
session_start();

if (!isset($_SESSION['productos'])) {
    $_SESSION['productos'] = [
        1 => [
            'nombre' => 'Coca Cola 500ml',
            'stock' => 25,
            'precio' => 2.50,
            'categoria' => 'Bebidas'
        ],
        2 => [
            'nombre' => 'Pepsi 500ml',
            'stock' => 18,
            'precio' => 2.30,
            'categoria' => 'Bebidas'
        ],
        3 => [
            'nombre' => 'Papas Lays',
            'stock' => 12,
            'precio' => 1.80,
            'categoria' => 'Snacks'
        ],
        4 => [
            'nombre' => 'Galletas Oreo',
            'stock' => 8,
            'precio' => 3.20,
            'categoria' => 'Dulces'
        ],
        5 => [
            'nombre' => 'Agua Mineral 1L',
            'stock' => 30,
            'precio' => 1.20,
            'categoria' => 'Bebidas'
        ],
        6 => [
            'nombre' => 'Chicles Trident',
            'stock' => 15,
            'precio' => 0.80,
            'categoria' => 'Dulces'
        ],
        7 => [
            'nombre' => 'Café Nescafé',
            'stock' => 6,
            'precio' => 4.50,
            'categoria' => 'Bebidas'
        ],
        8 => [
            'nombre' => 'Pan Tostado',
            'stock' => 0,
            'precio' => 2.80,
            'categoria' => 'Panadería'
        ]
    ];
}

$mensaje = '';
$tipo_mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
    $accion = $_POST['accion'] ?? '';
    $producto_id = (int)($_POST['producto_id'] ?? 0);
    $cantidad = (int)($_POST['cantidad'] ?? 0);

    if (isset($_SESSION['productos'][$producto_id]) && $cantidad > 0) {
        $producto_nombre = $_SESSION['productos'][$producto_id]['nombre'];
        $stock_anterior = $_SESSION['productos'][$producto_id]['stock'];

        if ($accion === 'agregar') {
            $_SESSION['productos'][$producto_id]['stock'] += $cantidad;
            $mensaje = "¡Perfecto! Se agregaron {$cantidad} unidades de {$producto_nombre}. Ahora tienes " . $_SESSION['productos'][$producto_id]['stock'] . " en stock.";
            $tipo_mensaje = "success";
        } elseif ($accion === 'quitar') {
            if ($_SESSION['productos'][$producto_id]['stock'] >= $cantidad) {
                $_SESSION['productos'][$producto_id]['stock'] -= $cantidad;
                $mensaje = "Se retiraron {$cantidad} unidades de {$producto_nombre}. Stock restante: " . $_SESSION['productos'][$producto_id]['stock'];
                $tipo_mensaje = "warning";
            } else {
                $mensaje = "Ups! No tienes suficiente stock de {$producto_nombre}. Solo hay {$stock_anterior} unidades disponibles.";
                $tipo_mensaje = "danger";
            }
        } elseif ($accion === 'vender') {
            if ($_SESSION['productos'][$producto_id]['stock'] >= $cantidad) {
                $_SESSION['productos'][$producto_id]['stock'] -= $cantidad;
                $total_venta = $cantidad * $_SESSION['productos'][$producto_id]['precio'];
                $mensaje = "¡Venta exitosa! {$cantidad} x {$producto_nombre} = $" . number_format($total_venta, 2) . ". Stock restante: " . $_SESSION['productos'][$producto_id]['stock'];
                $tipo_mensaje = "info";
            } else {
                $mensaje = "No se puede realizar la venta. Solo hay {$stock_anterior} unidades de {$producto_nombre} disponibles.";
                $tipo_mensaje = "danger";
            }
        }
    } else {
        $mensaje = "Algo salió mal. Por favor verifica los datos e intenta nuevamente.";
        $tipo_mensaje = "danger";
    }
}

function getEstadoStock($stock)
{
    if ($stock <= 0) {
        return ['clase' => 'table-danger', 'texto' => 'Sin Stock', 'icono' => '❌'];
    } elseif ($stock <= 5) {
        return ['clase' => 'table-warning', 'texto' => 'Stock Bajo', 'icono' => '⚠️'];
    } elseif ($stock <= 15) {
        return ['clase' => 'table-info', 'texto' => 'Stock Medio', 'icono' => '📊'];
    } else {
        return ['clase' => 'table-success', 'texto' => 'Stock Alto', 'icono' => '✅'];
    }
}

$total_productos = count($_SESSION['productos']);
$productos_sin_stock = 0;
$productos_stock_bajo = 0;
$valor_total_inventario = 0;

foreach ($_SESSION['productos'] as $producto) {
    if ($producto['stock'] <= 0) {
        $productos_sin_stock++;
    } elseif ($producto['stock'] <= 5) {
        $productos_stock_bajo++;
    }
    $valor_total_inventario += $producto['stock'] * $producto['precio'];
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Stock - Kiosco</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-store me-2"></i>
                Sistema de Stock - Kiosco
            </a>
        </div>
    </nav>

    <div class="container">
        <?php if (!empty($mensaje)): ?>
            <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?= $mensaje ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Panel de Estadísticas -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Total Productos</h6>
                                <h4><?= $total_productos ?></h4>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-boxes fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Sin Stock</h6>
                                <h4><?= $productos_sin_stock ?></h4>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Stock Bajo</h6>
                                <h4><?= $productos_stock_bajo ?></h4>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-chart-line fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="card-title">Valor Inventario</h6>
                                <h4>$<?= number_format($valor_total_inventario, 2) ?></h4>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-dollar-sign fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-2"></i>
                    Control de Stock de Productos
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['productos'] as $id => $producto): ?>
                                <?php $estado = getEstadoStock($producto['stock']); ?>
                                <tr class="<?= $estado['clase'] ?>">
                                    <td><strong>#<?= $id ?></strong></td>
                                    <td>
                                        <i class="fas fa-box me-2"></i>
                                        <?= htmlspecialchars($producto['nombre']) ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($producto['categoria']) ?></span>
                                    </td>
                                    <td><strong>$<?= number_format($producto['precio'], 2) ?></strong></td>
                                    <td>
                                        <span class="badge bg-dark fs-6"><?= $producto['stock'] ?> unidades</span>
                                    </td>
                                    <td>
                                        <?= $estado['icono'] ?>
                                        <strong><?= $estado['texto'] ?></strong>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalAgregar" data-producto-id="<?= $id ?>" data-producto-nombre="<?= htmlspecialchars($producto['nombre']) ?>">
                                                <i class="fas fa-plus"></i> Agregar
                                            </button>
                                            <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalQuitar" data-producto-id="<?= $id ?>" data-producto-nombre="<?= htmlspecialchars($producto['nombre']) ?>" <?= $producto['stock'] <= 0 ? 'disabled' : '' ?>>
                                                <i class="fas fa-minus"></i> Quitar
                                            </button>
                                            <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modalVender" data-producto-id="<?= $id ?>" data-producto-nombre="<?= htmlspecialchars($producto['nombre']) ?>" data-producto-precio="<?= $producto['precio'] ?>" <?= $producto['stock'] <= 0 ? 'disabled' : '' ?>>
                                                <i class="fas fa-shopping-cart"></i> Vender
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalAgregar" tabindex="-1" aria-labelledby="modalAgregarLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="modalAgregarLabel">
                        <i class="fas fa-plus me-2"></i>Agregar Stock
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="accion" value="agregar">
                        <input type="hidden" name="producto_id" id="agregar_producto_id">
                        <div class="mb-3">
                            <label for="agregar_producto_nombre" class="form-label">Producto:</label>
                            <input type="text" class="form-control" id="agregar_producto_nombre" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="agregar_cantidad" class="form-label">Cantidad a agregar:</label>
                            <input type="number" class="form-control" name="cantidad" id="agregar_cantidad" min="1" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-plus me-2"></i>Agregar Stock
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Quitar Stock -->
    <div class="modal fade" id="modalQuitar" tabindex="-1" aria-labelledby="modalQuitarLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="modalQuitarLabel">
                        <i class="fas fa-minus me-2"></i>Quitar Stock
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="accion" value="quitar">
                        <input type="hidden" name="producto_id" id="quitar_producto_id">
                        <div class="mb-3">
                            <label for="quitar_producto_nombre" class="form-label">Producto:</label>
                            <input type="text" class="form-control" id="quitar_producto_nombre" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="quitar_cantidad" class="form-label">Cantidad a quitar:</label>
                            <input type="number" class="form-control" name="cantidad" id="quitar_cantidad" min="1" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-minus me-2"></i>Quitar Stock
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalVender" tabindex="-1" aria-labelledby="modalVenderLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="modalVenderLabel">
                        <i class="fas fa-shopping-cart me-2"></i>Vender Producto
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="accion" value="vender">
                        <input type="hidden" name="producto_id" id="vender_producto_id">
                        <div class="mb-3">
                            <label for="vender_producto_nombre" class="form-label">Producto:</label>
                            <input type="text" class="form-control" id="vender_producto_nombre" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="vender_precio" class="form-label">Precio unitario:</label>
                            <input type="text" class="form-control" id="vender_precio" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="vender_cantidad" class="form-label">Cantidad a vender:</label>
                            <input type="number" class="form-control" name="cantidad" id="vender_cantidad" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="vender_total" class="form-label">Total estimado:</label>
                            <input type="text" class="form-control" id="vender_total" readonly>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-shopping-cart me-2"></i>Realizar Venta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-code me-2"></i>Sistema de Stock para Kiosco</h6>
                    <p class="mb-0">Gestión eficiente de inventario</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">
                        <i class="fas fa-user-tie me-2"></i>
                        Realizado por <strong>DiegoTe22</strong>
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-globe me-2"></i>
                        <strong>(WebDeb.innovando)</strong>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/script.js"></script>


</body>

</html>