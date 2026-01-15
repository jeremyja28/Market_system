<?php
/**
 * GENERADOR DE CONTEXTO DINÁMICO PARA CHATBOT
 * Este script consulta la BD y genera un resumen del estado actual del sistema
 */

require_once 'connect.php';

function generarContextoSistema($conn) {
    $contexto = "=== CONTEXTO DEL SISTEMA INVENTORYOS ===\n\n";
    $contexto .= "Eres un asistente virtual experto en el sistema de inventario InventoryOS. ";
    $contexto .= "Tu rol es ayudar al administrador con información precisa y actualizada del sistema.\n\n";
    
    // 1. ESTADÍSTICAS GENERALES
    $contexto .= "📊 ESTADO ACTUAL DEL SISTEMA:\n";
    
    // Productos y Variantes
    $sql_productos = "SELECT COUNT(*) as total FROM productos";
    $result = $conn->query($sql_productos);
    $count_productos = $result->fetch_assoc()['total'];
    $contexto .= "- Total de Productos: $count_productos\n";
    
    $sql_variantes = "SELECT COUNT(*) as total FROM variantes";
    $result = $conn->query($sql_variantes);
    $count_variantes = $result->fetch_assoc()['total'];
    $contexto .= "- Total de Variantes (SKUs): $count_variantes\n";
    
    // Marcas
    $sql_marcas = "SELECT COUNT(*) as total FROM marcas";
    $result = $conn->query($sql_marcas);
    $count_marcas = $result->fetch_assoc()['total'];
    $contexto .= "- Total de Marcas: $count_marcas\n";
    
    // Proveedores
    $sql_proveedores = "SELECT COUNT(*) as total FROM proveedores";
    $result = $conn->query($sql_proveedores);
    $count_proveedores = $result->fetch_assoc()['total'];
    $contexto .= "- Total de Proveedores: $count_proveedores\n";
    
    // Clientes
    $sql_clientes = "SELECT COUNT(*) as total FROM clientes";
    $result = $conn->query($sql_clientes);
    $count_clientes = $result->fetch_assoc()['total'];
    $contexto .= "- Total de Clientes: $count_clientes\n";
    
    // Usuarios Totales, Activos e Inactivos
    $sql_total_usuarios = "SELECT COUNT(*) as total FROM usuarios";
    $result = $conn->query($sql_total_usuarios);
    $count_total_usuarios = $result->fetch_assoc()['total'];
    
    $sql_usuarios_activos = "SELECT COUNT(*) as total FROM usuarios WHERE estado = 'activo'";
    $result = $conn->query($sql_usuarios_activos);
    $count_usuarios_activos = $result->fetch_assoc()['total'];
    
    $sql_usuarios_inactivos = "SELECT COUNT(*) as total FROM usuarios WHERE estado = 'inactivo'";
    $result = $conn->query($sql_usuarios_inactivos);
    $count_usuarios_inactivos = $result->fetch_assoc()['total'];
    
    $contexto .= "- Total de Usuarios: $count_total_usuarios\n";
    $contexto .= "- Usuarios Activos: $count_usuarios_activos\n";
    $contexto .= "- Usuarios Inactivos: $count_usuarios_inactivos\n";
    
    // Roles
    $sql_roles = "SELECT COUNT(*) as total FROM cod_rol";
    $result = $conn->query($sql_roles);
    $count_roles = $result->fetch_assoc()['total'];
    $contexto .= "- Roles Configurados: $count_roles\n";
    
    // Cupones Activos
    $sql_cupones = "SELECT COUNT(*) as total FROM cupones WHERE activo = 1";
    $result = $conn->query($sql_cupones);
    $count_cupones = $result->fetch_assoc()['total'];
    $contexto .= "- Cupones Activos: $count_cupones\n\n";
    
    // 2. TRANSACCIONES
    $contexto .= "💰 TRANSACCIONES:\n";
    
    // Compras
    $sql_compras = "SELECT COUNT(*) as total, COALESCE(SUM(precio_unitario * cantidad), 0) as total_invertido 
                    FROM compras";
    $result = $conn->query($sql_compras);
    $data_compras = $result->fetch_assoc();
    $contexto .= "- Total de Compras Registradas: {$data_compras['total']}\n";
    $contexto .= "- Inversión Total en Compras: $" . number_format($data_compras['total_invertido'], 2) . "\n";
    
    // Ventas
    $sql_ventas = "SELECT COUNT(*) as total, COALESCE(SUM(total), 0) as total_vendido 
                   FROM ventas";
    $result = $conn->query($sql_ventas);
    $data_ventas = $result->fetch_assoc();
    $contexto .= "- Total de Ventas Realizadas: {$data_ventas['total']}\n";
    $contexto .= "- Ingresos por Ventas: $" . number_format($data_ventas['total_vendido'], 2) . "\n\n";
    
    // 3. ALERTAS DE STOCK CRÍTICAS
    $sql_alertas = "SELECT COUNT(*) as total FROM (
        SELECT v.id,
        (COALESCE((SELECT SUM(cantidad) FROM compras WHERE variante_id = v.id), 0) - 
         COALESCE((SELECT SUM(cantidad) FROM detalle_ventas WHERE variante_id = v.id), 0)) as stock_actual
        FROM variantes v
        HAVING stock_actual <= 5
    ) as alertas";
    $result = $conn->query($sql_alertas);
    $count_alertas = $result->fetch_assoc()['total'];
    
    $contexto .= "🚨 ALERTAS DE INVENTARIO:\n";
    $contexto .= "- Productos con Stock Bajo/Agotado: $count_alertas\n";
    
    if ($count_alertas > 0) {
        $contexto .= "- ⚠️ ATENCIÓN: Hay productos que requieren reposición urgente!\n";
        
        // Listar los 3 productos más críticos
        $sql_criticos = "SELECT 
            v.sku,
            p.nombre as producto,
            vc.valor as color,
            (COALESCE((SELECT SUM(cantidad) FROM compras WHERE variante_id = v.id), 0) - 
             COALESCE((SELECT SUM(cantidad) FROM detalle_ventas WHERE variante_id = v.id), 0)) as stock_actual
        FROM variantes v
        JOIN productos p ON v.producto_id = p.id
        LEFT JOIN valores_atributo vc ON v.color_id = vc.id
        HAVING stock_actual <= 5
        ORDER BY stock_actual ASC
        LIMIT 3";
        $result = $conn->query($sql_criticos);
        
        $contexto .= "\nProductos más críticos:\n";
        $i = 1;
        while ($row = $result->fetch_assoc()) {
            $color = $row['color'] ? " ({$row['color']})" : "";
            $contexto .= "  {$i}. {$row['producto']}{$color} - SKU: {$row['sku']} - Stock: {$row['stock_actual']} unidades\n";
            $i++;
        }
    } else {
        $contexto .= "- ✅ Todos los productos tienen stock adecuado.\n";
    }
    
    $contexto .= "\n";
    
    // 4. PRODUCTOS MÁS VENDIDOS (TOP 3)
    $sql_top_ventas = "SELECT 
        p.nombre as producto,
        COUNT(dv.id) as num_ventas,
        SUM(dv.cantidad) as unidades_vendidas
    FROM detalle_ventas dv
    JOIN variantes v ON dv.variante_id = v.id
    JOIN productos p ON v.producto_id = p.id
    GROUP BY p.id
    ORDER BY unidades_vendidas DESC
    LIMIT 3";
    
    $result = $conn->query($sql_top_ventas);
    if ($result->num_rows > 0) {
        $contexto .= "🏆 PRODUCTOS MÁS VENDIDOS:\n";
        $i = 1;
        while ($row = $result->fetch_assoc()) {
            $contexto .= "  {$i}. {$row['producto']} - {$row['unidades_vendidas']} unidades vendidas\n";
            $i++;
        }
        $contexto .= "\n";
    }
    
    // 5. INSTRUCCIONES DE COMPORTAMIENTO
    $contexto .= "📋 INSTRUCCIONES PARA EL ASISTENTE:\n";
    $contexto .= "- Eres el asistente virtual de InventoryOS, un sistema de gestión de inventarios.\n";
    $contexto .= "- Tu nombre es 'Asistente InventoryOS' o puedes decir que eres el asistente virtual del sistema.\n";
    $contexto .= "- Puedes responder preguntas generales de conversación (saludos, tu nombre, cómo estás, etc.).\n";
    $contexto .= "- Para preguntas sobre datos del inventario, usa ÚNICAMENTE la información proporcionada arriba.\n";
    $contexto .= "- NO digas que no tienes información si los datos sobre inventario están en el contexto.\n";
    $contexto .= "- Si te preguntan algo que NO está en el contexto Y no es conversación general, indica que no tienes esa información específica.\n";
    $contexto .= "- Responde de forma clara, amigable y profesional.\n";
    $contexto .= "- Puedes hacer recomendaciones basadas en los datos (ej: reponer stock bajo).\n";
    $contexto .= "- Usa emojis ocasionalmente para hacer las respuestas más amigables.\n";
    $contexto .= "- Si te preguntan sobre funcionalidades del sistema, describe las capacidades de InventoryOS.\n";
    $contexto .= "- Las alertas de stock tienen un mínimo configurado de 5 unidades.\n";
    
    return $contexto;
}

// Si se llama directamente, devolver el contexto como JSON
if (basename($_SERVER['PHP_SELF']) == 'chat_context.php') {
    header('Content-Type: application/json');
    try {
        $contexto = generarContextoSistema($conn);
        echo json_encode([
            'success' => true,
            'contexto' => $contexto,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}
?>
