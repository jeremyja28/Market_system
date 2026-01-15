<?php
session_start();

// Definir rutas relativas basadas en la ubicación del script actual
if (file_exists('connect.php')) {
    // Estamos en la raíz
    $login_path = 'create_modify_user/login.php';
    require_once 'connect.php';
} else {
    // Estamos en una subcarpeta
    $login_path = '../create_modify_user/login.php';
    require_once '../connect.php';
}

// 1. Protección de Rutas (Middleware)
if (!isset($_SESSION['user_id'])) {
    header("Location: " . $login_path);
    exit();
}

// 2. Validar sesión única (anti-duplicados)
$session_id = session_id();
$user_id = $_SESSION['user_id'];

$stmt_check = $conn->prepare("SELECT id FROM sesiones_activas WHERE usuario_id = ? AND session_id = ?");
$stmt_check->bind_param("is", $user_id, $session_id);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows == 0) {
    // Sesión no válida o fue reemplazada por otro login
    session_unset();
    session_destroy();
    header("Location: " . $login_path . "?msg=sesion_duplicada");
    exit();
}

// 3. Control de Inactividad
$timeout_duration = 600; // 10 minutos en segundos

if (isset($_SESSION['last_activity'])) {
    $duration = time() - $_SESSION['last_activity'];
    if ($duration > $timeout_duration) {
        // Eliminar sesión de la tabla
        $stmt_del = $conn->prepare("DELETE FROM sesiones_activas WHERE usuario_id = ? AND session_id = ?");
        $stmt_del->bind_param("is", $user_id, $session_id);
        $stmt_del->execute();
        
        session_unset();
        session_destroy();
        header("Location: " . $login_path . "?msg=timeout");
        exit();
    }
}

// Actualizar timestamp de última actividad en BD y sesión
$_SESSION['last_activity'] = time();
$stmt_update = $conn->prepare("UPDATE sesiones_activas SET ultima_actividad = NOW() WHERE usuario_id = ? AND session_id = ?");
$stmt_update->bind_param("is", $user_id, $session_id);
$stmt_update->execute();
?>