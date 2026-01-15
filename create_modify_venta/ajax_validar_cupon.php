<?php
session_start();
require_once '../connect.php';

header('Content-Type: application/json');

// Verificar sesión activa
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$codigo = strtoupper(trim($_GET['codigo'] ?? ''));

if (empty($codigo)) {
    echo json_encode(['success' => false, 'message' => 'Código vacío']);
    exit;
}

// Buscar el cupón
$stmt = $conn->prepare("SELECT * FROM cupones WHERE codigo = ?");
$stmt->bind_param("s", $codigo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Cupón no encontrado']);
    exit;
}

$cupon = $result->fetch_assoc();

// Validar si está activo
if (!$cupon['activo']) {
    echo json_encode(['success' => false, 'message' => 'Este cupón está inactivo']);
    exit;
}

// Validar fechas
$hoy = date('Y-m-d');
if ($cupon['fecha_inicio'] && $hoy < $cupon['fecha_inicio']) {
    echo json_encode(['success' => false, 'message' => 'Este cupón aún no está vigente']);
    exit;
}
if ($cupon['fecha_fin'] && $hoy > $cupon['fecha_fin']) {
    echo json_encode(['success' => false, 'message' => 'Este cupón ha expirado']);
    exit;
}

// Validar usos
if ($cupon['uso_maximo'] !== null && $cupon['usos_actuales'] >= $cupon['uso_maximo']) {
    echo json_encode(['success' => false, 'message' => 'Este cupón ha alcanzado su límite de usos']);
    exit;
}

// Cupón válido
echo json_encode([
    'success' => true,
    'cupon' => [
        'id' => $cupon['id'],
        'codigo' => $cupon['codigo'],
        'nombre' => $cupon['nombre'],
        'tipo' => $cupon['tipo'],
        'valor' => floatval($cupon['valor'])
    ]
]);
?>
