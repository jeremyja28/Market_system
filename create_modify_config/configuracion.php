<?php
require_once '../security.php';
require_once '../connect.php';

$mensaje = "";
$tipo_mensaje = "";

// Verificar si el usuario es administrador (opcional, pero recomendado)
// if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
//     header("Location: ../index.php");
//     exit();
// }

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usar_whatsapp = $_POST['usar_whatsapp'];
    
    // Validar entrada (0 o 1)
    if ($usar_whatsapp === '0' || $usar_whatsapp === '1') {
        $stmt = $conn->prepare("UPDATE configuracion SET valor = ? WHERE clave = 'usar_whatsapp'");
        $stmt->bind_param("s", $usar_whatsapp);
        
        if ($stmt->execute()) {
            $mensaje = "Configuración actualizada correctamente.";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "Error al actualizar: " . $conn->error;
            $tipo_mensaje = "danger";
        }
        $stmt->close();
    }
}

// Obtener configuración actual
$sql = "SELECT valor FROM configuracion WHERE clave = 'usar_whatsapp'";
$result = $conn->query($sql);
$config_actual = '0'; // Valor por defecto

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $config_actual = $row['valor'];
} else {
    // Si no existe, insertar por defecto
    $conn->query("INSERT INTO configuracion (clave, valor) VALUES ('usar_whatsapp', '0')");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración del Sistema | InventoryOS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --secondary-color: #64748b;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --bg-color: #f3f4f6;
            --card-bg: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-primary);
        }

        /* Navbar Correction Overrides */
        .navbar {
            background-color: var(--card-bg) !important;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            padding: 0.75rem 1rem;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.25rem;
        }

        .nav-link {
            color: var(--text-secondary) !important;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary-color) !important;
        }

        .dropdown-menu {
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        /* Card Styles */
        .main-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .card-header {
            background-color: transparent;
            border-bottom: 1px solid var(--border-color);
            padding: 1.5rem;
        }

        .card-title {
            color: var(--text-primary);
            font-weight: 700;
            margin: 0;
            font-size: 1.25rem;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }
    </style>
</head>
<body>
    <?php include '../navbar.php'; ?>
    <div class="main-container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-center">
                        <h4 class="card-title mb-0"><i class="bi bi-gear-fill"></i> Configuración de WhatsApp</h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if ($mensaje): ?>
                            <div class="alert alert-<?php echo $tipo_mensaje; ?> alert-dismissible fade show" role="alert">
                                <?php echo $mensaje; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Uso de API de WhatsApp para Registro</label>
                                <div class="card p-3 bg-light">
                                    <div class="form-check form-switch">
                                        <input type="hidden" name="usar_whatsapp" value="0">
                                        <input class="form-check-input" type="checkbox" role="switch" name="usar_whatsapp" id="whatsapp_toggle" value="1" <?php echo ($config_actual === '1') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="whatsapp_toggle">
                                            <?php echo ($config_actual === '1') ? '<i class="bi bi-whatsapp text-success"></i> Activado' : '<i class="bi bi-slash-circle text-muted"></i> Desactivado'; ?>
                                        </label>
                                    </div>
                                    <small class="text-muted d-block mt-2">
                                        Si está activado, el sistema enviará códigos OTP por WhatsApp al registrar usuarios.
                                    </small>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Guardar Cambios
                                </button>
                                <a href="../principal.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Volver al Inicio
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
