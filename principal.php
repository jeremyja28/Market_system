<?php
require_once 'security.php';
require_once 'connect.php';

// Helper function to get count
function getCount($conn, $table, $condition = null) {
    $sql = "SELECT COUNT(*) as total FROM $table";
    if ($condition) {
        $sql .= " WHERE $condition";
    }
    $res = $conn->query($sql);
    if ($res && $row = $res->fetch_assoc()) {
        return $row['total'];
    }
    return 0;
}

$count_productos = getCount($conn, 'productos');
$count_marcas = getCount($conn, 'marcas');
$count_variantes = getCount($conn, 'variantes');
$count_proveedores = getCount($conn, 'proveedores');
$count_compras = getCount($conn, 'compras');
$count_usuarios = getCount($conn, 'usuarios', "estado = 'activo'");
$count_roles = getCount($conn, 'cod_rol');
$count_clientes = getCount($conn, 'clientes');
$count_ventas = getCount($conn, 'ventas');
$count_cupones = getCount($conn, 'cupones', "activo = 1");

// Obtener alertas de stock (productos con stock bajo o agotado)
$sql_alertas = "SELECT 
    v.id,
    v.sku,
    p.nombre as producto,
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
LEFT JOIN valores_atributo vc ON v.color_id = vc.id
LEFT JOIN valores_atributo vcap ON v.capacidad_id = vcap.id
LEFT JOIN valores_atributo vmod ON v.modelo_id = vmod.id
HAVING stock_actual <= stock_minimo
ORDER BY stock_actual ASC, p.nombre ASC
LIMIT 5";

$alertas_stock = $conn->query($sql_alertas);

// Contar total de alertas
$sql_count_alertas = "SELECT COUNT(*) as total FROM (
    SELECT v.id,
        (COALESCE((SELECT SUM(cantidad) FROM compras WHERE variante_id = v.id), 0) - 
         COALESCE((SELECT SUM(cantidad) FROM detalle_ventas WHERE variante_id = v.id), 0)) as stock_actual
    FROM variantes v
    HAVING stock_actual <= 5
) as alertas";
$res_count = $conn->query($sql_count_alertas);
$count_alertas = 0;
if ($res_count && $row_count = $res_count->fetch_assoc()) {
    $count_alertas = $row_count['total'];
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4f46e5; /* Indigo */
            --bg-color: #f3f4f6;
            --card-bg: #ffffff;
            --text-main: #111827;
            --text-muted: #6b7280;
        }
        body {
            background-color: var(--bg-color);
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
        }
        
        /* Navbar Minimalista */
        .navbar {
            background-color: var(--card-bg);
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            padding: 1rem 2rem;
        }
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.25rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Cards Elegantes */
        .stat-card {
            background-color: var(--card-bg);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.02);
            height: 100%;
            text-decoration: none;
            display: block;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            border-color: var(--primary-color);
        }

        .stat-card .content {
            position: relative;
            z-index: 2;
        }

        .card-label {
            color: var(--text-muted);
            font-size: 0.875rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }
        
        .card-value {
            color: var(--text-main);
            font-size: 2.25rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .card-link {
            font-size: 0.875rem;
            color: var(--primary-color);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Icono flotante con fondo suave */
        .icon-box {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            opacity: 0.9;
        }

        /* Variaciones de color suaves */
        .theme-blue .icon-box { background-color: #eff6ff; color: #3b82f6; }
        .theme-orange .icon-box { background-color: #fff7ed; color: #f97316; }
        .theme-purple .icon-box { background-color: #f5f3ff; color: #8b5cf6; }
        .theme-cyan .icon-box { background-color: #ecfeff; color: #06b6d4; }
        .theme-indigo .icon-box { background-color: #eef2ff; color: #6366f1; }
        .theme-pink .icon-box { background-color: #fdf2f8; color: #ec4899; }
        .theme-teal .icon-box { background-color: #f0fdfa; color: #14b8a6; }
        .theme-green .icon-box { background-color: #f0fdf4; color: #16a34a; }
        .theme-gray .icon-box { background-color: #f3f4f6; color: #4b5563; }

        .page-header {
            margin-bottom: 2rem;
            margin-top: 2rem;
        }
        .page-title {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--text-main);
        }
        .page-subtitle {
            color: var(--text-muted);
        }
        
        /* Widget de Alertas */
        .alert-widget {
            background-color: var(--card-bg);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0,0,0,0.02);
            margin-top: 2rem;
        }
        .alert-widget-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #f3f4f6;
        }
        .alert-widget-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .alert-badge {
            background-color: #fee2e2;
            color: #dc2626;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 700;
        }
        .alert-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem;
            margin-bottom: 0.5rem;
            border-radius: 8px;
            background-color: #f9fafb;
            transition: all 0.2s;
        }
        .alert-item:hover {
            background-color: #f3f4f6;
        }
        .alert-item-info {
            flex: 1;
        }
        .alert-item-name {
            font-weight: 600;
            color: var(--text-main);
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }
        .alert-item-sku {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-family: 'Courier New', monospace;
        }
        .alert-item-stock {
            text-align: right;
        }
        .stock-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.875rem;
        }
        .stock-badge.agotado {
            background-color: #fee2e2;
            color: #dc2626;
        }
        .stock-badge.bajo {
            background-color: #fef3c7;
            color: #d97706;
        }
        .alert-link {
            color: var(--primary-color);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }
        .alert-link:hover {
            text-decoration: underline;
        }
        .empty-alerts {
            text-align: center;
            padding: 2rem 1rem;
            color: var(--text-muted);
        }
        .empty-alerts i {
            font-size: 2rem;
            color: #d1d5db;
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container px-4">
    <div class="page-header">
        <h1 class="page-title">Resumen General</h1>
        <p class="page-subtitle">Bienvenido al panel de control de inventario.</p>
    </div>
    
    <div class="row g-4">
        
        <!-- Compras -->
        <div class="col-md-6 col-lg-3">
            <a href="create_modify_compra/listar_compra.php" class="stat-card theme-blue">
                <div class="content">
                    <div class="card-label">Transacciones</div>
                    <div class="card-value"><?php echo $count_compras; ?></div>
                    <div class="card-link">Ver Compras <i class="bi bi-arrow-right"></i></div>
                </div>
                <div class="icon-box">
                    <i class="bi bi-cart3"></i>
                </div>
            </a>
        </div>

        <!-- Proveedores -->
        <div class="col-md-6 col-lg-3">
            <a href="create_modify_proveedor/listar_proveedor.php" class="stat-card theme-orange">
                <div class="content">
                    <div class="card-label">Proveedores</div>
                    <div class="card-value"><?php echo $count_proveedores; ?></div>
                    <div class="card-link">Ver Proveedores <i class="bi bi-arrow-right"></i></div>
                </div>
                <div class="icon-box">
                    <i class="bi bi-truck"></i>
                </div>
            </a>
        </div>

        <!-- Clientes -->
        <div class="col-md-6 col-lg-3">
            <a href="create_modify_cliente/listar_cliente.php" class="stat-card theme-teal">
                <div class="content">
                    <div class="card-label">Clientes</div>
                    <div class="card-value"><?php echo $count_clientes; ?></div>
                    <div class="card-link">Ver Clientes <i class="bi bi-arrow-right"></i></div>
                </div>
                <div class="icon-box">
                    <i class="bi bi-people"></i>
                </div>
            </a>
        </div>

        <!-- Productos -->
        <div class="col-md-6 col-lg-3">
            <a href="create_modify_phone/listar_telefono.php" class="stat-card theme-purple">
                <div class="content">
                    <div class="card-label">Productos Totales</div>
                    <div class="card-value"><?php echo $count_productos; ?></div>
                    <div class="card-link">Ver Teléfonos <i class="bi bi-arrow-right"></i></div>
                </div>
                <div class="icon-box">
                    <i class="bi bi-phone"></i>
                </div>
            </a>
        </div>

        <!-- Variantes -->
        <div class="col-md-6 col-lg-3">
            <a href="create_modify_variante/listar_variante.php" class="stat-card theme-cyan">
                <div class="content">
                    <div class="card-label">Stock / SKUs</div>
                    <div class="card-value"><?php echo $count_variantes; ?></div>
                    <div class="card-link">Ver Variantes <i class="bi bi-arrow-right"></i></div>
                </div>
                <div class="icon-box">
                    <i class="bi bi-tags"></i>
                </div>
            </a>
        </div>

        <!-- Marcas -->
        <div class="col-md-6 col-lg-3">
            <a href="create_modify_marca/listar_marca.php" class="stat-card theme-indigo">
                <div class="content">
                    <div class="card-label">Marcas</div>
                    <div class="card-value"><?php echo $count_marcas; ?></div>
                    <div class="card-link">Ver Marcas <i class="bi bi-arrow-right"></i></div>
                </div>
                <div class="icon-box">
                    <i class="bi bi-award"></i>
                </div>
            </a>
        </div>

        <!-- Usuarios -->
        <div class="col-md-6 col-lg-3">
            <a href="create_modify_user/listar.php" class="stat-card theme-pink">
                <div class="content">
                    <div class="card-label">Usuarios Activos</div>
                    <div class="card-value"><?php echo $count_usuarios; ?></div>
                    <div class="card-link">Gestionar Usuarios <i class="bi bi-arrow-right"></i></div>
                </div>
                <div class="icon-box">
                    <i class="bi bi-people"></i>
                </div>
            </a>
        </div>

        <!-- Roles -->
        <div class="col-md-6 col-lg-3">
            <a href="create_modify_rol/listar_rol.php" class="stat-card theme-teal">
                <div class="content">
                    <div class="card-label">Permisos</div>
                    <div class="card-value"><?php echo $count_roles; ?></div>
                    <div class="card-link">Configurar Roles <i class="bi bi-arrow-right"></i></div>
                </div>
                <div class="icon-box">
                    <i class="bi bi-shield-lock"></i>
                </div>
            </a>
        </div>

        <!-- Configuración -->
        <div class="col-md-6 col-lg-3">
            <a href="create_modify_venta/nueva_venta.php" class="stat-card theme-green">
                <div class="content">
                    <div class="card-label">Venta</div>
                    <div class="card-value"><?php echo $count_ventas; ?></div>
                    <div class="card-link">Nueva Venta <i class="bi bi-arrow-right"></i></div>
                </div>
                <div class="icon-box">
                    <i class="bi bi-cash-coin"></i>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="reportes/panel_reportes.php" class="stat-card theme-indigo">
                <div class="content">
                    <div class="card-label">Reportes</div>
                    <div class="card-value"><i class="bi bi-bar-chart" style="font-size: 1.5rem;"></i></div>
                    <div class="card-link">Ver Reportes <i class="bi bi-arrow-right"></i></div>
                </div>
                <div class="icon-box">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="create_modify_config/configuracion.php" class="stat-card theme-gray">
                <div class="content">
                    <div class="card-label">Ajustes</div>
                    <div class="card-value"><i class="bi bi-gear" style="font-size: 1.5rem;"></i></div>
                    <div class="card-link">Configuración <i class="bi bi-arrow-right"></i></div>
                </div>
                <div class="icon-box">
                    <i class="bi bi-sliders"></i>
                </div>
            </a>
        </div>

        <!-- Cupones -->
        <div class="col-md-6 col-lg-3">
            <a href="create_modify_cupon/listar_cupon.php" class="stat-card theme-purple">
                <div class="content">
                    <div class="card-label">Cupones Activos</div>
                    <div class="card-value"><?php echo $count_cupones; ?></div>
                    <div class="card-link">Gestionar Cupones <i class="bi bi-arrow-right"></i></div>
                </div>
                <div class="icon-box">
                    <i class="bi bi-ticket-perforated"></i>
                </div>
            </a>
        </div>

    </div>
    
    <!-- Widget de Alertas de Stock -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="alert-widget">
                <div class="alert-widget-header">
                    <div class="alert-widget-title">
                        <i class="bi bi-exclamation-triangle-fill text-danger"></i>
                        Alertas de Stock
                        <?php if ($count_alertas > 0): ?>
                        <span class="alert-badge"><?php echo $count_alertas; ?></span>
                        <?php endif; ?>
                    </div>
                    <a href="alertas_stock.php" class="alert-link">
                        Ver todas las alertas <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                
                <?php if ($alertas_stock && $alertas_stock->num_rows > 0): ?>
                <div class="alerts-list">
                    <?php while ($alerta = $alertas_stock->fetch_assoc()): 
                        $atributos = [];
                        if ($alerta['color']) $atributos[] = $alerta['color'];
                        if ($alerta['capacidad']) $atributos[] = $alerta['capacidad'];
                        if ($alerta['modelo']) $atributos[] = $alerta['modelo'];
                        $atributos_texto = implode(' / ', $atributos);
                        
                        $stock_actual = (int)$alerta['stock_actual'];
                        $estado = $stock_actual === 0 ? 'agotado' : 'bajo';
                        $estado_texto = $stock_actual === 0 ? 'Agotado' : 'Bajo Stock';
                    ?>
                    <div class="alert-item">
                        <div class="alert-item-info">
                            <div class="alert-item-name"><?php echo htmlspecialchars($alerta['producto']); ?></div>
                            <div class="alert-item-sku">
                                SKU: <?php echo htmlspecialchars($alerta['sku']); ?>
                                <?php if ($atributos_texto): ?>
                                | <?php echo htmlspecialchars($atributos_texto); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="alert-item-stock">
                            <span class="stock-badge <?php echo $estado; ?>">
                                <?php echo $estado_texto; ?> (<?php echo $stock_actual; ?>)
                            </span>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php else: ?>
                <div class="empty-alerts">
                    <i class="bi bi-check-circle"></i>
                    <p class="mb-0">No hay alertas de stock en este momento</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Widget del Chatbot -->
<?php include 'chat_widget_simple.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>
