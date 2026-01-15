<?php
require_once 'security.php';
require_once 'connect.php';

// Obtener productos con alertas de stock
$sql = "SELECT 
    v.id,
    v.sku,
    p.nombre as producto,
    v.precio,
    m.nombre as marca,
    vc.valor as color,
    vcap.valor as capacidad,
    vmod.valor as modelo,
    COALESCE((SELECT SUM(cantidad) FROM compras WHERE variante_id = v.id), 0) as total_compras,
    COALESCE((SELECT SUM(cantidad) FROM detalle_ventas WHERE variante_id = v.id), 0) as total_ventas,
    (COALESCE((SELECT SUM(cantidad) FROM compras WHERE variante_id = v.id), 0) - 
     COALESCE((SELECT SUM(cantidad) FROM detalle_ventas WHERE variante_id = v.id), 0)) as stock_actual,
    5 as stock_minimo
FROM variantes v
JOIN productos p ON v.producto_id = p.id
LEFT JOIN marcas m ON p.marca_id = m.id
LEFT JOIN valores_atributo vc ON v.color_id = vc.id
LEFT JOIN valores_atributo vcap ON v.capacidad_id = vcap.id
LEFT JOIN valores_atributo vmod ON v.modelo_id = vmod.id
HAVING stock_actual <= stock_minimo
ORDER BY stock_actual ASC, p.nombre ASC";

$alertas = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alertas de Stock | InventoryOS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4f46e5;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --bg-color: #f3f4f6;
        }
        body {
            background-color: var(--bg-color);
            font-family: 'Inter', sans-serif;
        }
        .page-header {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .alert-icon {
            color: var(--danger-color);
            font-size: 2.5rem;
            vertical-align: middle;
            margin-right: 0.5rem;
        }
        .table-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .table thead {
            background-color: #f9fafb;
        }
        .table th {
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            color: #6b7280;
            padding: 1rem;
            border: none;
        }
        .table td {
            padding: 1rem;
            vertical-align: middle;
            border-top: 1px solid #f3f4f6;
        }
        .badge-agotado {
            background-color: #fee2e2;
            color: var(--danger-color);
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.875rem;
        }
        .badge-bajo {
            background-color: #fef3c7;
            color: #d97706;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.875rem;
        }
        .stock-circle {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1rem;
        }
        .stock-circle.agotado {
            background-color: #fee2e2;
            color: var(--danger-color);
        }
        .stock-circle.bajo {
            background-color: #fef3c7;
            color: #d97706;
        }
        .btn-reponer {
            background-color: var(--danger-color);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            border: none;
            transition: all 0.3s;
        }
        .btn-reponer:hover {
            background-color: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(239, 68, 68, 0.3);
        }
        .sku-badge {
            background-color: #f3f4f6;
            color: #374151;
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }
        .empty-state i {
            font-size: 4rem;
            color: #d1d5db;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container-fluid py-4 px-4">
    <!-- Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-2">
                    <i class="bi bi-exclamation-triangle-fill alert-icon"></i>
                    Alertas de Stock
                </h1>
                <p class="text-muted mb-0">Productos con stock bajo o agotado que requieren atención</p>
            </div>
            <a href="create_modify_compra/agregar_compra.php" class="btn btn-reponer">
                <i class="bi bi-cart-plus me-2"></i>Reponer Stock
            </a>
        </div>
    </div>

    <!-- Tabla de Alertas -->
    <div class="table-card">
        <?php if ($alertas && $alertas->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>PRODUCTO</th>
                        <th>SKU</th>
                        <th>ATRIBUTOS</th>
                        <th class="text-center">STOCK MÍNIMO</th>
                        <th class="text-center">STOCK ACTUAL</th>
                        <th class="text-center">ESTADO</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $alertas->fetch_assoc()): 
                        $atributos = [];
                        if ($row['color']) $atributos[] = $row['color'];
                        if ($row['capacidad']) $atributos[] = $row['capacidad'];
                        if ($row['modelo']) $atributos[] = $row['modelo'];
                        $atributos_texto = implode(' / ', $atributos);
                        
                        $stock_actual = (int)$row['stock_actual'];
                        $stock_minimo = (int)$row['stock_minimo'];
                        $estado = $stock_actual === 0 ? 'agotado' : 'bajo';
                        $estado_texto = $stock_actual === 0 ? 'Agotado' : 'Bajo Stock';
                    ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($row['producto']); ?></strong>
                        </td>
                        <td>
                            <span class="sku-badge"><?php echo htmlspecialchars($row['sku']); ?></span>
                        </td>
                        <td class="text-muted">
                            <?php echo $atributos_texto ? htmlspecialchars($atributos_texto) : '-'; ?>
                        </td>
                        <td class="text-center">
                            <strong><?php echo $stock_minimo; ?></strong>
                        </td>
                        <td class="text-center">
                            <span class="stock-circle <?php echo $estado; ?>">
                                <?php echo $stock_actual; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge-<?php echo $estado; ?>">
                                <?php echo $estado_texto; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-check-circle"></i>
            <h4 class="mt-3">¡Todo en orden!</h4>
            <p class="text-muted">No hay productos con alertas de stock en este momento.</p>
            <a href="create_modify_variante/listar_variante.php" class="btn btn-primary mt-3">
                <i class="bi bi-box-seam me-2"></i>Ver Inventario Completo
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Botón Volver -->
    <div class="text-center mt-4">
        <a href="principal.php" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-2"></i>Volver al Panel Principal
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>
