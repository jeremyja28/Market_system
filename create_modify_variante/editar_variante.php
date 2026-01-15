<?php
require_once '../security.php';
include("../connect.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
$v = null;

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM variantes WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $r = $stmt->get_result();
    if ($r && $r->num_rows === 1) { $v = $r->fetch_assoc(); }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Variante | InventoryOS</title>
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
            <h3>Editar Variante</h3>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <?php if($v): ?>
            <form action="actualizar_variante.php" method="post" class="needs-validation" novalidate>
                <input type="hidden" name="id" value="<?php echo $v['id']; ?>">

                <div class="mb-3">
                    <label for="producto_id" class="form-label">Producto:</label>
                    <select class="form-select" id="producto_id" name="producto_id" required>
                        <option value="">-- Seleccione --</option>
                        <?php $prod=$conn->query("SELECT id,nombre FROM productos ORDER BY nombre"); while($p=$prod->fetch_assoc()){ $sel=($p['id']==$v['producto_id'])?'selected':''; echo '<option value="'.$p['id'].'" '.$sel.'>'.htmlspecialchars($p['nombre']).'</option>'; } ?>
                    </select>
                    <div class="invalid-feedback">Seleccione un producto.</div>
                </div>

                <div class="mb-3">
                    <label for="sku" class="form-label">SKU:</label>
                    <input type="text" class="form-control" id="sku" name="sku" value="<?php echo htmlspecialchars($v['sku']); ?>" required maxlength="100">
                    <div class="invalid-feedback">Ingrese el SKU.</div>
                </div>

                <div class="mb-3">
                    <label for="precio" class="form-label">Precio:</label>
                    <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0" value="<?php echo $v['precio']; ?>" required onkeydown="return event.keyCode !== 69">
                    <div class="invalid-feedback">Ingrese un precio válido.</div>
                </div>

                <?php
                function selectValoresEdit($conn,$attr,$current){
                    $q=$conn->prepare("SELECT va.id, va.valor FROM valores_atributo va JOIN atributos a ON a.id=va.atributo_id WHERE a.nombre=? ORDER BY va.valor");
                    $q->bind_param('s',$attr); $q->execute(); $res=$q->get_result();
                    echo '<div class="mb-3">';
                    echo '<label for="'.strtolower($attr).'_id" class="form-label">'.$attr.':</label>';
                    echo '<select class="form-select" id="'.strtolower($attr).'_id" name="'.strtolower($attr).'_id">';
                    echo '<option value="">-- Seleccione --</option>';
                    while($row=$res->fetch_assoc()){ $sel=($current==$row['id'])?'selected':''; echo '<option value="'.$row['id'].'" '.$sel.'>'.htmlspecialchars($row['valor']).'</option>'; }
                    echo '</select>';
                    echo '</div>';
                    $q->close();
                }
                ?>
                
                <?php selectValoresEdit($conn,'Color',$v['color_id']); ?>
                <?php selectValoresEdit($conn,'Capacidad',$v['capacidad_id']); ?>
                <?php selectValoresEdit($conn,'Modelo',$v['modelo_id']); ?>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="listar_variante.php" class="btn btn-secondary me-md-2">Cancelar</a>
                    <button type="submit" class="btn btn-primary">Actualizar Variante</button>
                </div>
            </form>
            <?php else: ?>
            <div class="alert alert-danger" role="alert">
                No se encontró la variante.
            </div>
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