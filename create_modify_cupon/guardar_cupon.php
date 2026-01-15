<?php
require_once '../security.php';
require_once '../connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: listar_cupon.php');
    exit;
}

$id = $_POST['id'] ?? null;
$codigo = strtoupper(trim($_POST['codigo']));
$nombre = trim($_POST['nombre']);
$tipo = $_POST['tipo'];
$valor = floatval($_POST['valor']);
$fecha_inicio = !empty($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : null;
$fecha_fin = !empty($_POST['fecha_fin']) ? $_POST['fecha_fin'] : null;
$uso_maximo = !empty($_POST['uso_maximo']) ? intval($_POST['uso_maximo']) : null;
$activo = intval($_POST['activo']);

// Validaciones
if (empty($codigo) || empty($nombre) || $valor <= 0) {
    header('Location: listar_cupon.php?error=Todos los campos obligatorios deben estar completos');
    exit;
}

// Validar que porcentaje no sea mayor a 100
if ($tipo === 'porcentaje' && $valor > 100) {
    header('Location: listar_cupon.php?error=El porcentaje no puede ser mayor a 100%');
    exit;
}

try {
    if ($id) {
        // Verificar que el código no esté duplicado (excluyendo el actual)
        $check = $conn->prepare("SELECT id FROM cupones WHERE codigo = ? AND id != ?");
        $check->bind_param("si", $codigo, $id);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            header('Location: listar_cupon.php?error=Ya existe un cupón con ese código');
            exit;
        }

        // Actualizar
        $stmt = $conn->prepare("UPDATE cupones SET codigo = ?, nombre = ?, tipo = ?, valor = ?, fecha_inicio = ?, fecha_fin = ?, uso_maximo = ?, activo = ? WHERE id = ?");
        $stmt->bind_param("sssdssiis", $codigo, $nombre, $tipo, $valor, $fecha_inicio, $fecha_fin, $uso_maximo, $activo, $id);
        $stmt->execute();
        $mensaje = 'Cupón actualizado correctamente';
    } else {
        // Verificar que el código no exista
        $check = $conn->prepare("SELECT id FROM cupones WHERE codigo = ?");
        $check->bind_param("s", $codigo);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            header('Location: listar_cupon.php?error=Ya existe un cupón con ese código');
            exit;
        }

        // Insertar
        $stmt = $conn->prepare("INSERT INTO cupones (codigo, nombre, tipo, valor, fecha_inicio, fecha_fin, uso_maximo, activo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdssii", $codigo, $nombre, $tipo, $valor, $fecha_inicio, $fecha_fin, $uso_maximo, $activo);
        $stmt->execute();
        $mensaje = 'Cupón creado correctamente';
    }

    header('Location: listar_cupon.php?success=' . urlencode($mensaje));
} catch (Exception $e) {
    header('Location: listar_cupon.php?error=' . urlencode($e->getMessage()));
}
?>
