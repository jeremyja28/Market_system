<?php
require_once '../security.php';
include("../connect.php");

try {
    $cedula = $_POST['cedula'] ?? '';
    $nombres = $_POST['nombres'] ?? '';
    $apellidos = $_POST['apellidos'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $correo = $_POST['correo'] ?? '';

    // Validación de campos obligatorios
    if (empty($cedula) || empty($nombres) || empty($apellidos)) {
        header("Location: agregar_cliente.php?error=" . urlencode("⚠️ Los campos Cédula, Nombres y Apellidos son obligatorios"));
        exit;
    }

    // Validación de longitud máxima (50 caracteres)
    if (strlen($nombres) > 50) {
        header("Location: agregar_cliente.php?error=" . urlencode("⚠️ El campo Nombres no puede superar los 50 caracteres. Actualmente tiene " . strlen($nombres) . " caracteres."));
        exit;
    }
    if (strlen($apellidos) > 50) {
        header("Location: agregar_cliente.php?error=" . urlencode("⚠️ El campo Apellidos no puede superar los 50 caracteres. Actualmente tiene " . strlen($apellidos) . " caracteres."));
        exit;
    }

    // Validación de formato de cédula
    if (!preg_match('/^[0-9]{10}$/', $cedula)) {
        header("Location: agregar_cliente.php?error=" . urlencode("⚠️ La cédula debe tener exactamente 10 dígitos numéricos"));
        exit;
    }

    // Validación de nombres y apellidos (solo letras)
    if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $nombres)) {
        header("Location: agregar_cliente.php?error=" . urlencode("⚠️ Los nombres solo deben contener letras y espacios"));
        exit;
    }
    if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $apellidos)) {
        header("Location: agregar_cliente.php?error=" . urlencode("⚠️ Los apellidos solo deben contener letras y espacios"));
        exit;
    }

    // Validación de correo electrónico
    if (!empty($correo) && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        header("Location: agregar_cliente.php?error=" . urlencode("⚠️ El correo electrónico no es válido"));
        exit;
    }

    // Verificar si la cédula ya existe
    $check = $conn->prepare("SELECT id FROM clientes WHERE cedula = ?");
    $check->bind_param("s", $cedula);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        header("Location: agregar_cliente.php?error=" . urlencode("⚠️ La cédula ya está registrada en el sistema"));
        exit;
    }
    $check->close();

    // Insertar el cliente
    $stmt = $conn->prepare("INSERT INTO clientes (cedula, nombres, apellidos, direccion, telefono, correo) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $cedula, $nombres, $apellidos, $direccion, $telefono, $correo);

    if ($stmt->execute()) {
        header("Location: listar_cliente.php?msg=" . urlencode("✅ Cliente registrado exitosamente"));
    } else {
        throw new Exception("Error al ejecutar la consulta: " . $stmt->error);
    }

    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    error_log("Error en guardar_cliente.php: " . $e->getMessage());
    header("Location: agregar_cliente.php?error=" . urlencode("❌ Error al registrar el cliente. Por favor verifica que los datos sean correctos."));
    exit;
}
?>
