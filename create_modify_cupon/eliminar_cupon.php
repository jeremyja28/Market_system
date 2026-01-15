<?php
require_once '../security.php';
require_once '../connect.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: listar_cupon.php?error=ID no válido');
    exit;
}

try {
    $stmt = $conn->prepare("DELETE FROM cupones WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        header('Location: listar_cupon.php?success=Cupón eliminado correctamente');
    } else {
        header('Location: listar_cupon.php?error=No se encontró el cupón');
    }
} catch (Exception $e) {
    header('Location: listar_cupon.php?error=' . urlencode($e->getMessage()));
}
?>
