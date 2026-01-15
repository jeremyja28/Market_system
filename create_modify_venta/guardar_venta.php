<?php
session_start();
require_once '../connect.php';

header('Content-Type: application/json');

// Verificar sesión activa
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Obtener datos JSON
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
    exit;
}

$cliente_id = isset($input['cliente_id']) ? (int)$input['cliente_id'] : 0;
$cliente_nombres = trim($input['cliente_nombres'] ?? '');
$cliente_apellidos = trim($input['cliente_apellidos'] ?? '');
$cliente_correo = trim($input['cliente_correo'] ?? '');
$productos = $input['productos'] ?? []; // Array de {id, cantidad, precio}
$subtotal = isset($input['subtotal']) ? floatval($input['subtotal']) : 0;
$impuesto = isset($input['impuesto']) ? floatval($input['impuesto']) : 0;
$descuento_tipo = $input['descuento_tipo'] ?? '';
$descuento_valor = isset($input['descuento_valor']) ? floatval($input['descuento_valor']) : 0;
$cupon_id = isset($input['cupon_id']) ? (int)$input['cupon_id'] : null;
$cupon_codigo = isset($input['cupon_codigo']) ? trim($input['cupon_codigo']) : null;
$total = isset($input['total']) ? floatval($input['total']) : 0;

// Validaciones del lado del servidor
if ($cliente_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Debe seleccionar un cliente válido']);
    exit;
}

if (empty($productos) || !is_array($productos)) {
    echo json_encode(['success' => false, 'message' => 'Debe agregar al menos un producto']);
    exit;
}

// Validar datos del cliente
if (!empty($cliente_nombres) && !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $cliente_nombres)) {
    echo json_encode(['success' => false, 'message' => 'Los nombres del cliente solo deben contener letras']);
    exit;
}

if (!empty($cliente_apellidos) && !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $cliente_apellidos)) {
    echo json_encode(['success' => false, 'message' => 'Los apellidos del cliente solo deben contener letras']);
    exit;
}

if (!empty($cliente_correo) && !filter_var($cliente_correo, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'El correo electrónico no es válido']);
    exit;
}

// Validar que el total sea positivo
if ($total <= 0) {
    echo json_encode(['success' => false, 'message' => 'El total de la venta debe ser mayor a 0']);
    exit;
}

// Validar cada producto y verificar stock ANTES de iniciar la transacción
foreach ($productos as $prod) {
    if (!isset($prod['id']) || !isset($prod['cantidad']) || !isset($prod['precio'])) {
        echo json_encode(['success' => false, 'message' => 'Datos de producto incompletos']);
        exit;
    }
    if ((int)$prod['id'] <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID de producto inválido']);
        exit;
    }
    if ((int)$prod['cantidad'] <= 0) {
        echo json_encode(['success' => false, 'message' => 'La cantidad debe ser mayor a 0']);
        exit;
    }
    if (floatval($prod['precio']) < 0) {
        echo json_encode(['success' => false, 'message' => 'El precio no puede ser negativo']);
        exit;
    }
    
    // VALIDACIÓN CRÍTICA: Verificar stock real en servidor
    $variante_id = (int)$prod['id'];
    $cantidad_solicitada = (int)$prod['cantidad'];
    
    $sql_verificar_stock = "SELECT 
        v.sku,
        p.nombre,
        (COALESCE((SELECT SUM(cantidad) FROM compras WHERE variante_id = ?), 0) - 
         COALESCE((SELECT SUM(cantidad) FROM detalle_ventas WHERE variante_id = ?), 0)) as stock_disponible
        FROM variantes v
        JOIN productos p ON v.producto_id = p.id
        WHERE v.id = ?";
    
    $stmt_stock = $conn->prepare($sql_verificar_stock);
    $stmt_stock->bind_param("iii", $variante_id, $variante_id, $variante_id);
    $stmt_stock->execute();
    $resultado_stock = $stmt_stock->get_result()->fetch_assoc();
    
    if (!$resultado_stock) {
        echo json_encode(['success' => false, 'message' => "El producto con ID $variante_id no existe"]);
        exit;
    }
    
    $stock_disponible = (int)$resultado_stock['stock_disponible'];
    
    if ($stock_disponible < $cantidad_solicitada) {
        $producto_nombre = $resultado_stock['nombre'] . ' (' . $resultado_stock['sku'] . ')';
        echo json_encode([
            'success' => false, 
            'message' => "⚠️ Stock insuficiente para $producto_nombre. Disponible: $stock_disponible, Solicitado: $cantidad_solicitada"
        ]);
        exit;
    }
}

// Verificar que el cliente exista
$stmt_cliente = $conn->prepare("SELECT cedula FROM clientes WHERE id = ?");
$stmt_cliente->bind_param("i", $cliente_id);
$stmt_cliente->execute();
$res_cliente = $stmt_cliente->get_result()->fetch_assoc();

if (!$res_cliente) {
    echo json_encode(['success' => false, 'message' => 'El cliente seleccionado no existe']);
    exit;
}

$cliente_cedula = $res_cliente['cedula'] ?? '';

// Validar cupón si se proporcionó
if ($cupon_id && $cupon_id > 0) {
    $stmt_cupon_check = $conn->prepare("SELECT * FROM cupones WHERE id = ?");
    $stmt_cupon_check->bind_param("i", $cupon_id);
    $stmt_cupon_check->execute();
    $cupon_data = $stmt_cupon_check->get_result()->fetch_assoc();
    
    if (!$cupon_data) {
        echo json_encode(['success' => false, 'message' => 'El cupón no existe']);
        exit;
    }
    
    if (!$cupon_data['activo']) {
        echo json_encode(['success' => false, 'message' => 'El cupón está inactivo']);
        exit;
    }
    
    $hoy = date('Y-m-d');
    if ($cupon_data['fecha_inicio'] && $hoy < $cupon_data['fecha_inicio']) {
        echo json_encode(['success' => false, 'message' => 'El cupón aún no está vigente']);
        exit;
    }
    if ($cupon_data['fecha_fin'] && $hoy > $cupon_data['fecha_fin']) {
        echo json_encode(['success' => false, 'message' => 'El cupón ha expirado']);
        exit;
    }
    if ($cupon_data['uso_maximo'] !== null && $cupon_data['usos_actuales'] >= $cupon_data['uso_maximo']) {
        echo json_encode(['success' => false, 'message' => 'El cupón ha alcanzado su límite de usos']);
        exit;
    }
}

// Actualizar datos del cliente si fueron modificados
if (!empty($cliente_nombres) && !empty($cliente_apellidos)) {
    $stmt_update = $conn->prepare("UPDATE clientes SET nombres = ?, apellidos = ?, correo = ? WHERE id = ?");
    $stmt_update->bind_param("sssi", $cliente_nombres, $cliente_apellidos, $cliente_correo, $cliente_id);
    $stmt_update->execute();
}

$conn->begin_transaction();

try {
    // 1. Insertar Venta (incluyendo datos del cliente y cupón para historial)
    $stmt = $conn->prepare("INSERT INTO ventas (cliente_id, cliente_cedula, cliente_nombres, cliente_apellidos, cliente_correo, subtotal, impuesto_15, descuento_tipo, descuento_valor, total, codigo_cupon) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssddsdds", $cliente_id, $cliente_cedula, $cliente_nombres, $cliente_apellidos, $cliente_correo, $subtotal, $impuesto, $descuento_tipo, $descuento_valor, $total, $cupon_codigo);
    
    if (!$stmt->execute()) {
        throw new Exception("Error al crear venta: " . $stmt->error);
    }
    
    // 2. Incrementar uso del cupón si se usó
    if ($cupon_id) {
        $stmt_cupon = $conn->prepare("UPDATE cupones SET usos_actuales = usos_actuales + 1 WHERE id = ?");
        $stmt_cupon->bind_param("i", $cupon_id);
        $stmt_cupon->execute();
    }
    
    $venta_id = $stmt->insert_id;
    
    // 2. Insertar Detalles (stock ya fue validado antes de la transacción)
    $stmt_detalle = $conn->prepare("INSERT INTO detalle_ventas (venta_id, variante_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
    
    foreach ($productos as $prod) {
        $stmt_detalle->bind_param("iiid", $venta_id, $prod['id'], $prod['cantidad'], $prod['precio']);
        if (!$stmt_detalle->execute()) {
            throw new Exception("Error al guardar detalle: " . $stmt_detalle->error);
        }
    }
    
    $conn->commit();
    echo json_encode(['success' => true, 'venta_id' => $venta_id, 'message' => 'Venta registrada correctamente']);
    
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>