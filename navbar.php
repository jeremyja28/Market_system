<?php
// Determinar si estamos en raíz o subdirectorio
$en_raiz = file_exists('connect.php');
$p = $en_raiz ? '' : '../'; // Prefijo para rutas

// Rutas críticas
require_once ($en_raiz ? 'connect.php' : '../connect.php');
$home_link = $p . 'principal.php';
$logout_link = $p . 'create_modify_user/logout.php';
$alertas_link = $p . 'alertas_stock.php';

// Lógica de Alertas (Mantener original)
$sql_count_alertas = "SELECT COUNT(*) as total FROM (
    SELECT v.id,
        (COALESCE((SELECT SUM(cantidad) FROM compras WHERE variante_id = v.id), 0) - 
         COALESCE((SELECT SUM(cantidad) FROM detalle_ventas WHERE variante_id = v.id), 0)) as stock_actual
    FROM variantes v
    HAVING stock_actual <= 5
) as alertas";
$res_count = $conn->query($sql_count_alertas);
$num_alertas = 0;
if ($res_count && $row_alertas = $res_count->fetch_assoc()) {
    $num_alertas = $row_alertas['total'];
}

$sql_alertas_preview = "SELECT 
    v.id, v.sku, p.nombre as producto, vc.valor as color, vcap.valor as capacidad, vmod.valor as modelo,
    (COALESCE((SELECT SUM(cantidad) FROM compras WHERE variante_id = v.id), 0) - 
     COALESCE((SELECT SUM(cantidad) FROM detalle_ventas WHERE variante_id = v.id), 0)) as stock_actual
FROM variantes v
JOIN productos p ON v.producto_id = p.id
LEFT JOIN valores_atributo vc ON v.color_id = vc.id
LEFT JOIN valores_atributo vcap ON v.capacidad_id = vcap.id
LEFT JOIN valores_atributo vmod ON v.modelo_id = vmod.id
HAVING stock_actual <= 5
ORDER BY stock_actual ASC, p.nombre ASC
LIMIT 3";
$alertas_preview = $conn->query($sql_alertas_preview);
?>

<style>
/* --- ESTILOS DEL NUEVO LAYOUT (SIDEBAR + TOPBAR) --- */
:root {
    --sidebar-width: 260px;
    --topbar-height: 70px;
    --primary-color: #4f46e5;
    --sidebar-bg: #ffffff;
    --topbar-bg: #ffffff;
    --body-bg: #f3f4f6;
    --text-color: #1f2937;
    --text-muted: #6b7280;
    --border-color: #e5e7eb;
}

/* Ajuste Global del Body para dar espacio al Sidebar y Topbar */
body {
    padding-left: var(--sidebar-width);
    padding-top: var(--topbar-height);
    background-color: var(--body-bg);
    min-height: 100vh;
}

/* 1. SIDEBAR */
.layout-sidebar {
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    width: var(--sidebar-width);
    background-color: var(--sidebar-bg);
    border-right: 1px solid var(--border-color);
    z-index: 1040;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease-in-out;
}

.sidebar-header {
    height: var(--topbar-height);
    display: flex;
    align-items: center;
    padding: 0 1.5rem;
    border-bottom: 1px solid var(--border-color);
}

.sidebar-brand {
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--primary-color);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.sidebar-content {
    flex: 1;
    overflow-y: auto;
    padding: 1rem 0;
}

/* Grupos y Links del Sidebar */
.nav-group-label {
    padding: 1rem 1.5rem 0.5rem;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    color: var(--text-muted);
    letter-spacing: 0.05em;
}

.sidebar-nav-link {
    display: flex;
    align-items: center;
    padding: 0.75rem 1.5rem;
    color: var(--text-color);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s;
    border-left: 3px solid transparent;
}

.sidebar-nav-link:hover {
    background-color: #f9fafb;
    color: var(--primary-color);
}

.sidebar-nav-link.active {
    background-color: #eef2ff; /* Primary light variant */
    color: var(--primary-color);
    border-left-color: var(--primary-color);
}

.sidebar-nav-link i {
    width: 24px;
    font-size: 1.1rem;
    margin-right: 0.5rem;
    text-align: center;
}

/* 2. TOPBAR */
.layout-topbar {
    position: fixed;
    top: 0;
    left: var(--sidebar-width);
    right: 0;
    height: var(--topbar-height);
    background-color: var(--topbar-bg);
    border-bottom: 1px solid var(--border-color);
    z-index: 1030;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 2rem;
    transition: left 0.3s ease-in-out;
}

/* Botones de Acceso Rápido en Topbar */
.quick-action-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s;
    background-color: #f9fafb;
    color: var(--text-color);
    border: 1px solid var(--border-color);
}

.quick-action-btn:hover {
    background-color: #eef2ff;
    border-color: var(--primary-color);
    color: var(--primary-color);
}

/* Notificaciones (Ajuste de estilos existentes) */
.notification-bell {
    position: relative;
    cursor: pointer;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%; /* Circle */
    transition: background-color 0.2s;
}
.notification-bell:hover {
    background-color: #f3f4f6;
}
/* Reutilizamos estilos previos de dropdown de alertas */
.notification-badge {
    position: absolute;
    top: 5px;
    right: 5px;
    background-color: #ef4444;
    color: white;
    font-size: 0.65rem;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.alertas-dropdown {
    position: absolute;
    top: 50px;
    right: 0;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    width: 320px;
    z-index: 1050;
    display: none;
    border: 1px solid var(--border-color);
}
.alertas-dropdown.show { display: block; }
.alertas-dropdown-header { padding: 1rem; font-weight: 700; border-bottom: 1px solid #f3f4f6; }
.alertas-dropdown-body { max-height: 300px; overflow-y: auto; }
.alerta-item-dropdown { padding: 0.75rem 1rem; border-bottom: 1px solid #f9fafb; }
.alerta-item-dropdown:hover { background-color: #f9fafb; }
.ver-todas-btn { display: block; padding: 1rem; text-align: center; color: var(--primary-color); text-decoration: none; font-weight: 600; font-size: 0.9rem; }
.empty-alertas-dropdown { padding: 2rem; text-align: center; color: var(--text-muted); }

/* Responsive adjustments */
.mobile-toggle-btn { display: none; background: none; border: none; font-size: 1.5rem; color: var(--text-color); cursor: pointer; }

@media (max-width: 991px) {
    :root { --sidebar-width: 260px; }
    body { padding-left: 0; }
    .layout-sidebar { transform: translateX(-100%); width: 260px; box-shadow: 4px 0 24px rgba(0,0,0,0.1); }
    .layout-sidebar.show { transform: translateX(0); }
    .layout-topbar { left: 0; padding: 0 1rem; }
    .mobile-toggle-btn { display: block; margin-right: 1rem; }
    /* Overlay para cerrar sidebar en móvil */
    .sidebar-overlay {
        position: fixed; top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.4); z-index: 1035;
        display: none; opacity: 0; transition: opacity 0.3s;
    }
    .sidebar-overlay.show { display: block; opacity: 1; }
    .quick-actions-container { display: none; } /* Ocultar acciones rápidas en muy pequeño si es necesario */
}
</style>

<!-- Overlay para móvil -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<aside class="layout-sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="<?php echo $home_link; ?>" class="sidebar-brand">
            <i class="bi bi-grid-1x2-fill"></i> InventoryOS
        </a>
    </div>
    
    <div class="sidebar-content">
        <div class="nav-group-label">Principal</div>
        <a href="<?php echo $home_link; ?>" class="sidebar-nav-link">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="<?php echo $p; ?>create_modify_venta/nueva_venta.php" class="sidebar-nav-link">
            <i class="bi bi-cart-plus"></i> Venta
        </a>

        <div class="nav-group-label">Gestión</div>
        <a href="<?php echo $p; ?>create_modify_phone/listar_telefono.php" class="sidebar-nav-link">
            <i class="bi bi-phone"></i> Productos
        </a>
        <a href="<?php echo $p; ?>create_modify_variante/listar_variante.php" class="sidebar-nav-link">
            <i class="bi bi-tags"></i> Stock & SKUs
        </a>
        <a href="<?php echo $p; ?>create_modify_compra/listar_compra.php" class="sidebar-nav-link">
            <i class="bi bi-receipt"></i> Transacciones
        </a>
        <a href="<?php echo $p; ?>create_modify_cupon/listar_cupon.php" class="sidebar-nav-link">
            <i class="bi bi-ticket-perforated"></i> Cupones
        </a>

        <div class="nav-group-label">Personas</div>
        <a href="<?php echo $p; ?>create_modify_cliente/listar_cliente.php" class="sidebar-nav-link">
            <i class="bi bi-people"></i> Clientes
        </a>
        <a href="<?php echo $p; ?>create_modify_proveedor/listar_proveedor.php" class="sidebar-nav-link">
            <i class="bi bi-truck"></i> Proveedores
        </a>
        <a href="<?php echo $p; ?>create_modify_marca/listar_marca.php" class="sidebar-nav-link">
            <i class="bi bi-award"></i> Marcas
        </a>

        <div class="nav-group-label">Admin</div>
        <a href="<?php echo $p; ?>create_modify_user/listar.php" class="sidebar-nav-link">
            <i class="bi bi-person-badge"></i> Usuarios
        </a>
        <a href="<?php echo $p; ?>create_modify_rol/listar_rol.php" class="sidebar-nav-link">
            <i class="bi bi-shield-lock"></i> Permisos
        </a>
        <a href="<?php echo $p; ?>reportes/panel_reportes.php" class="sidebar-nav-link">
            <i class="bi bi-bar-chart"></i> Reportes
        </a>
        <a href="<?php echo $p; ?>create_modify_config/configuracion.php" class="sidebar-nav-link">
            <i class="bi bi-gear"></i> Ajustes
        </a>
    </div>
</aside>

<!-- TOPBAR -->
<nav class="layout-topbar">
    <div class="d-flex align-items-center">
        <button class="mobile-toggle-btn" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>
        
        <!-- Accesos directos (Solo desktop/tablet) -->
        <div class="quick-actions-container d-none d-md-flex align-items-center gap-2 ms-3">
            <a href="<?php echo $p; ?>create_modify_venta/nueva_venta.php" class="quick-action-btn">
                <i class="bi bi-plus-circle-fill text-primary"></i> Venta
            </a>
            <a href="<?php echo $p; ?>create_modify_phone/agregar_telefono.php" class="quick-action-btn">
                <i class="bi bi-box-seam text-primary"></i> Producto
            </a>
        </div>
    </div>

    <!-- Right Side -->
    <div class="d-flex align-items-center gap-3">
        <!-- Bell Notification -->
        <div class="notification-bell" id="alertasBell">
            <i class="bi bi-bell <?php echo $num_alertas > 0 ? 'text-danger' : 'text-muted'; ?>" style="font-size: 1.25rem;"></i>
            <?php if ($num_alertas > 0): ?>
                <span class="notification-badge"><?php echo $num_alertas; ?></span>
            <?php endif; ?>
            
            <!-- Dropdown Alertas -->
            <div class="alertas-dropdown" id="alertasDropdown">
                <div class="alertas-dropdown-header">
                    Alertas de Stock
                </div>
                <!-- Body with scroll -->
                <div class="alertas-dropdown-body">
                    <?php if ($alertas_preview && $alertas_preview->num_rows > 0): ?>
                        <?php while ($alerta = $alertas_preview->fetch_assoc()): 
                            $attrs = array_filter([$alerta['color'], $alerta['capacidad'], $alerta['modelo']]);
                            $stock_actual = (int)$alerta['stock_actual'];
                        ?>
                        <div class="alerta-item-dropdown">
                            <div style="font-weight: 600; font-size: 0.9rem;"><?php echo htmlspecialchars($alerta['producto']); ?></div>
                            <div class="text-muted small">
                                SKU: <?php echo htmlspecialchars($alerta['sku']); ?>
                                <?php if ($attrs): ?>| <?php echo htmlspecialchars(implode('/', $attrs)); ?><?php endif; ?>
                            </div>
                            <span class="badge <?php echo $stock_actual === 0 ? 'bg-danger' : 'bg-warning text-dark'; ?> mt-1">
                                <?php echo $stock_actual === 0 ? 'Agotado' : 'Bajo Stock: '.$stock_actual; ?>
                            </span>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-alertas-dropdown">
                            <i class="bi bi-check-circle fs-3 mb-2 d-block"></i>
                            Todo en orden
                        </div>
                    <?php endif; ?>
                </div>
                <?php if ($num_alertas > 0): ?>
                <div class="alertas-dropdown-footer">
                    <a href="<?php echo $alertas_link; ?>" class="ver-todas-btn">
                        Ver todas las alertas <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- User Profile -->
        <div class="d-flex align-items-center gap-3 border-start ps-3 border-gray-200">
            <div class="text-end d-none d-sm-block">
                <div style="font-weight: 600; font-size: 0.9rem; margin-bottom: -3px;"><?php echo htmlspecialchars($_SESSION['nombre'] ?? 'Usuario'); ?></div>
                <small class="text-muted" style="font-size: 0.75rem;">En línea</small>
            </div>
            <a href="<?php echo $logout_link; ?>" class="btn btn-light btn-sm text-danger border" title="Cerrar Sesión">
                <i class="bi bi-power"></i>
            </a>
        </div>
    </div>
</nav>

<script>
    // Toggle Sidebar Mobile
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }

    // Logic Dropdown
    document.addEventListener('DOMContentLoaded', function() {
        // Dropdown Alertas
        const bell = document.getElementById('alertasBell');
        const dropdown = document.getElementById('alertasDropdown');
        
        if (bell && dropdown) {
            bell.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdown.classList.toggle('show');
            });
            document.addEventListener('click', function(e) {
                if (!bell.contains(e.target) && !dropdown.contains(e.target)) {
                    dropdown.classList.remove('show');
                }
            });
        }

        // Highlight Active Link
        const currentPath = window.location.pathname.split('/').pop();
        const links = document.querySelectorAll('.sidebar-nav-link');
        links.forEach(link => {
            const href = link.getAttribute('href').split('/').pop();
            // Simple match for now
            if (href === currentPath) {
                link.classList.add('active');
            }
        });
    });
</script>