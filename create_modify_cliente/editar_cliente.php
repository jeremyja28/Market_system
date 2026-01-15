<?php
require_once '../security.php';
include("../connect.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$cliente = null;
$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM clientes WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 1) {
        $cliente = $res->fetch_assoc();
    }
    $stmt->close();
}

if (!$cliente) {
    header("Location: listar_cliente.php?error=Cliente no encontrado");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente | InventoryOS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4f46e5;
            --bg-color: #f3f4f6;
            --card-bg: #ffffff;
            --text-main: #111827;
            --text-muted: #6b7280;
        }
        body {
            background-color: var(--bg-color);
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
        }
        .navbar {
            background-color: var(--card-bg);
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            padding: 1rem 2rem;
        }
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.25rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .container { max-width: 800px; margin-top: 2rem; }
        .card { 
            border: none;
            border-radius: 16px; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); 
            background: var(--card-bg);
        }
        .card-header { 
            background: transparent; 
            border-bottom: 1px solid #f3f4f6;
            padding: 1.5rem;
            font-weight: 700;
            font-size: 1.25rem;
            color: var(--text-main);
        }
    </style>
</head>
<body>
<?php include '../navbar.php'; ?>

<div class="container">
    <div class="card">
        <div class="card-header text-center">
            <h3>Editar Cliente</h3>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <form action="actualizar_cliente.php" method="post" class="needs-validation" novalidate>
                <input type="hidden" name="id" value="<?php echo $cliente['id']; ?>">
                
                <div class="mb-3">
                    <label for="cedula" class="form-label">Cédula</label>
                    <input type="text" class="form-control bg-light" id="cedula" value="<?php echo htmlspecialchars($cliente['cedula']); ?>" readonly disabled>
                    <small class="text-muted"><i class="bi bi-lock"></i> La cédula no puede ser modificada.</small>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nombres" class="form-label">Nombres <small class="text-muted">(máx. 50 caracteres)</small></label>
                        <input type="text" class="form-control" id="nombres" name="nombres" value="<?php echo htmlspecialchars($cliente['nombres']); ?>" required maxlength="50" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, ''); validarLongitud(this, 50)">
                        <div class="invalid-feedback">Por favor ingrese los nombres (solo letras, máx. 50 caracteres).</div>
                        <small class="text-muted"><span id="countNombres">0</span>/50 caracteres</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="apellidos" class="form-label">Apellidos <small class="text-muted">(máx. 50 caracteres)</small></label>
                        <input type="text" class="form-control" id="apellidos" name="apellidos" value="<?php echo htmlspecialchars($cliente['apellidos']); ?>" required maxlength="50" oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, ''); validarLongitud(this, 50)">
                        <div class="invalid-feedback">Por favor ingrese los apellidos (solo letras, máx. 50 caracteres).</div>
                        <small class="text-muted"><span id="countApellidos">0</span>/50 caracteres</small>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="direccion" name="direccion" value="<?php echo htmlspecialchars($cliente['direccion']); ?>" maxlength="200">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="correo" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="correo" name="correo" value="<?php echo htmlspecialchars($cliente['correo']); ?>" maxlength="100">
                        <div class="invalid-feedback">Por favor ingrese un correo válido.</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="telefono" name="telefono" value="<?php echo htmlspecialchars($cliente['telefono']); ?>" maxlength="20" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="listar_cliente.php" class="btn btn-secondary me-md-2">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar Cliente</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Validar longitud y mostrar contador
    function validarLongitud(input, maxLen) {
        const counterId = 'count' + input.id.charAt(0).toUpperCase() + input.id.slice(1);
        const counter = document.getElementById(counterId);
        if (counter) {
            counter.textContent = input.value.length;
        }
        
        if (input.value.length > maxLen) {
            input.value = input.value.substring(0, maxLen);
            input.classList.add('is-invalid');
            setTimeout(() => input.classList.remove('is-invalid'), 2000);
        }
    }
    
    // Actualizar contadores al cargar
    document.addEventListener('DOMContentLoaded', function() {
        const nombres = document.getElementById('nombres');
        const apellidos = document.getElementById('apellidos');
        
        // Inicializar contadores con valores actuales
        document.getElementById('countNombres').textContent = nombres.value.length;
        document.getElementById('countApellidos').textContent = apellidos.value.length;
        
        nombres.addEventListener('input', () => validarLongitud(nombres, 50));
        apellidos.addEventListener('input', () => validarLongitud(apellidos, 50));
    });
    
    // Bootstrap validation script
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    // Validación adicional de longitud antes de enviar
                    const nombres = document.getElementById('nombres');
                    const apellidos = document.getElementById('apellidos');
                    
                    if (nombres.value.length > 50 || apellidos.value.length > 50) {
                        event.preventDefault();
                        event.stopPropagation();
                        alert('⚠️ Los campos Nombres y Apellidos no pueden superar los 50 caracteres. Por favor corrige tu entrada.');
                        return false;
                    }
                    
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
    })()
</script>
</body>
</html>
