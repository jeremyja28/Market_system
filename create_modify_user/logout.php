<?php
session_start();
require_once '../connect.php';

// Eliminar sesión de la tabla al hacer logout
if (isset($_SESSION['user_id'])) {
    $session_id = session_id();
    $user_id = $_SESSION['user_id'];
    
    $stmt = $conn->prepare("DELETE FROM sesiones_activas WHERE usuario_id = ? AND session_id = ?");
    $stmt->bind_param("is", $user_id, $session_id);
    $stmt->execute();
}

session_destroy();
header("Location: login.php");
exit();
?>
