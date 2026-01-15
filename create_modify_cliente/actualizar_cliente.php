<?php
require_once '../security.php';
include("../connect.php");

try {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    // La cédula NO se recibe ni actualiza - es inmutable
    $nombres = $_POST['nombres'] ?? '';
    $apellidos = $_POST['apellidos'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $correo = $_POST['correo'] ?? '';

    // Validación de campos obligatorios
    if ($id <= 0 || empty($nombres) || empty($apellidos)) {
        header("Location: editar_cliente.php?id=$id&error=" . urlencode("⚠️ Los campos Nombres y Apellidos son obligatorios"));
        exit;
    }

    // Validación de longitud máxima (50 caracteres)
    if (strlen($nombres) > 50) {
        header("Location: editar_cliente.php?id=$id&error=" . urlencode("⚠️ El campo Nombres no puede superar los 50 caracteres. Actualmente tiene " . strlen($nombres) . " caracteres."));
        exit;
    }
    if (strlen($apellidos) > 50) {
        header("Location: editar_cliente.php?id=$id&error=" . urlencode("⚠️ El campo Apellidos no puede superar los 50 caracteres. Actualmente tiene " . strlen($apellidos) . " caracteres."));
        exit;
    }

    // Validación de nombres y apellidos (solo letras)
    if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $nombres)) {
        header("Location: editar_cliente.php?id=$id&error=" . urlencode("⚠️ Los nombres solo deben contener letras y espacios"));
        exit;
    }
    if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $apellidos)) {
        header("Location: editar_cliente.php?id=$id&error=" . urlencode("⚠️ Los apellidos solo deben contener letras y espacios"));
        exit;
    }

    // Validación de correo electrónico
    if (!empty($correo) && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        header("Location: editar_cliente.php?id=$id&error=" . urlencode("⚠️ El correo electrónico no es válido"));
        exit;
    }

    // La cédula nunca se actualiza - Actualizar solo los demás campos
    $stmt = $conn->prepare("UPDATE clientes SET nombres=?, apellidos=?, direccion=?, telefono=?, correo=? WHERE id=?");
    $stmt->bind_param("sssssi", $nombres, $apellidos, $direccion, $telefono, $correo, $id);

    if ($stmt->execute()) {
        header("Location: listar_cliente.php?msg=" . urlencode("✅ Cliente actualizado exitosamente"));
    } else {
        throw new Exception("Error al ejecutar la consulta: " . $stmt->error);
    }

    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    error_log("Error en actualizar_cliente.php: " . $e->getMessage());
    header("Location: editar_cliente.php?id=$id&error=" . urlencode("❌ Error al actualizar el cliente. Por favor verifica que los datos sean correctos."));
    exit;
}
?>
