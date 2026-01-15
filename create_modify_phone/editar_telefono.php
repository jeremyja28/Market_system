<?php
require_once '../security.php';
include("../connect.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$telefono = null;

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $r = $stmt->get_result();
    if ($r && $r->num_rows === 1) {
        $telefono = $r->fetch_assoc();
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Teléfono | InventoryOS</title>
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
            <h3>Editar Teléfono</h3>
        </div>
        <div class="card-body">
            <?php if ($telefono): ?>
            <form action="actualizar_telefono.php" method="post" class="needs-validation" novalidate>
                <input type="hidden" name="id" value="<?php echo $telefono['id']; ?>">
                
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre / Modelo:</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($telefono['nombre']); ?>" required maxlength="150">
                    <div class="invalid-feedback">Por favor ingrese el nombre.</div>
                </div>

                <div class="mb-3">
                    <label for="marca_id" class="form-label">Marca:</label>
                    <select class="form-select" id="marca_id" name="marca_id" required>
                        <?php
                        $marcas = $conn->query("SELECT id, nombre FROM marcas ORDER BY nombre");
                        while ($m = $marcas->fetch_assoc()) {
                            $sel = $m['id'] == $telefono['marca_id'] ? 'selected' : '';
                            echo '<option value="'.$m['id'].'" '.$sel.'>'.htmlspecialchars($m['nombre']).'</option>';
                        }
                        ?>
                    </select>
                    <div class="invalid-feedback">Por favor seleccione una marca.</div>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción:</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3" maxlength="1000"><?php echo htmlspecialchars($telefono['descripcion']); ?></textarea>
                    <div class="form-text">Máximo 1000 caracteres.</div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="listar_telefono.php" class="btn btn-secondary me-md-2">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>
            </form>
            <?php else: ?>
                <div class="alert alert-danger">No se encontró el teléfono.</div>
                <a href="listar_telefono.php" class="btn btn-primary">Volver a la lista</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="text-center mt-3">
        <a href="../principal.php" class="text-decoration-none">Volver al índice</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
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
<?php $conn->close(); ?>