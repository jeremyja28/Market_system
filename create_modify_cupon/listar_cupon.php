<?php
require_once '../security.php';
require_once '../connect.php';

// Obtener cupones
$sql = "SELECT * FROM cupones ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Cupones | InventoryOS</title>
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

        /* Module Specific Styles */
        .card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .badge-activo { background-color: var(--success-color); }
        .badge-inactivo { background-color: var(--danger-color); }
        .badge-porcentaje { background-color: var(--primary-color); }
        .badge-fijo { background-color: #3b82f6; }
        .cupon-codigo { font-family: monospace; font-weight: bold; letter-spacing: 1px; }
        
        /* List Header Text */
        .list-header-title { color: var(--primary-color); font-weight: 700; }
    </style>
</head>
<body>
    <?php include '../navbar.php'; ?>
    
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="list-header-title"><i class="bi bi-ticket-perforated"></i> Cupones de Descuento</h2>
                <p class="text-muted mb-0">Gestiona los códigos promocionales</p>
            </div>
            <div>
                <a href="../principal.php" class="btn btn-outline-secondary me-2"><i class="bi bi-arrow-left"></i> Volver</a>
                <button class="btn btn-primary text-white" data-bs-toggle="modal" data-bs-target="#modalCupon">
                    <i class="bi bi-plus-circle"></i> Nuevo Cupón
                </button>
            </div>
        </div>

        <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-x-circle"></i> <?= htmlspecialchars($_GET['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>Código</th>
                                <th>Nombre</th>
                                <th>Descuento</th>
                                <th>Vigencia</th>
                                <th>Usos</th>
                                <th>Estado</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($result->num_rows > 0): ?>
                                <?php while($cupon = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><span class="cupon-codigo text-primary"><?= htmlspecialchars($cupon['codigo']) ?></span></td>
                                    <td><?= htmlspecialchars($cupon['nombre']) ?></td>
                                    <td>
                                        <?php if($cupon['tipo'] == 'porcentaje'): ?>
                                            <span class="badge badge-porcentaje"><?= $cupon['valor'] ?>%</span>
                                        <?php else: ?>
                                            <span class="badge badge-fijo">$<?= number_format($cupon['valor'], 2) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                        if($cupon['fecha_inicio'] && $cupon['fecha_fin']) {
                                            echo date('d/m/Y', strtotime($cupon['fecha_inicio'])) . ' - ' . date('d/m/Y', strtotime($cupon['fecha_fin']));
                                        } elseif($cupon['fecha_fin']) {
                                            echo 'Hasta ' . date('d/m/Y', strtotime($cupon['fecha_fin']));
                                        } else {
                                            echo '<span class="text-muted">Sin límite</span>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?= $cupon['usos_actuales'] ?> / <?= $cupon['uso_maximo'] ?? '∞' ?>
                                    </td>
                                    <td>
                                        <?php if($cupon['activo']): ?>
                                            <span class="badge badge-activo">Activo</span>
                                        <?php else: ?>
                                            <span class="badge badge-inactivo">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary me-1" onclick="editarCupon(<?= htmlspecialchars(json_encode($cupon)) ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <a href="eliminar_cupon.php?id=<?= $cupon['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este cupón?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="bi bi-ticket display-4 d-block mb-2 opacity-25"></i>
                                        No hay cupones registrados
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Nuevo/Editar Cupón -->
    <div class="modal fade" id="modalCupon" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header text-white" style="background-color: #8b5cf6;">
                    <h5 class="modal-title" id="modalCuponTitle"><i class="bi bi-ticket-perforated"></i> Nuevo Cupón</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formCupon" action="guardar_cupon.php" method="POST">
                    <input type="hidden" name="id" id="cupon_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Código del Cupón *</label>
                            <input type="text" name="codigo" id="cupon_codigo" class="form-control text-uppercase" required maxlength="50" placeholder="Ej: VERANO2026">
                            <div class="form-text">El código que el cliente ingresará</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nombre/Descripción *</label>
                            <input type="text" name="nombre" id="cupon_nombre" class="form-control" required maxlength="100" placeholder="Ej: Promoción de verano">
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label">Tipo de Descuento *</label>
                                <select name="tipo" id="cupon_tipo" class="form-select" required>
                                    <option value="porcentaje">Porcentaje (%)</option>
                                    <option value="fijo">Monto Fijo ($)</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Valor *</label>
                                <div class="input-group">
                                    <span class="input-group-text" id="valorPrefix">%</span>
                                    <input type="number" name="valor" id="cupon_valor" class="form-control" required min="0.01" step="0.01" placeholder="10">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label">Fecha Inicio</label>
                                <input type="date" name="fecha_inicio" id="cupon_fecha_inicio" class="form-control">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Fecha Fin</label>
                                <input type="date" name="fecha_fin" id="cupon_fecha_fin" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label">Uso Máximo</label>
                                <input type="number" name="uso_maximo" id="cupon_uso_maximo" class="form-control" min="1" placeholder="Ilimitado">
                                <div class="form-text">Dejar vacío para ilimitado</div>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Estado</label>
                                <select name="activo" id="cupon_activo" class="form-select">
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Cambiar prefijo según tipo
        document.getElementById('cupon_tipo').addEventListener('change', function() {
            document.getElementById('valorPrefix').textContent = this.value === 'porcentaje' ? '%' : '$';
        });

        // Función para editar cupón
        function editarCupon(cupon) {
            document.getElementById('modalCuponTitle').innerHTML = '<i class="bi bi-pencil"></i> Editar Cupón';
            document.getElementById('cupon_id').value = cupon.id;
            document.getElementById('cupon_codigo').value = cupon.codigo;
            document.getElementById('cupon_nombre').value = cupon.nombre;
            document.getElementById('cupon_tipo').value = cupon.tipo;
            document.getElementById('cupon_valor').value = cupon.valor;
            document.getElementById('cupon_fecha_inicio').value = cupon.fecha_inicio || '';
            document.getElementById('cupon_fecha_fin').value = cupon.fecha_fin || '';
            document.getElementById('cupon_uso_maximo').value = cupon.uso_maximo || '';
            document.getElementById('cupon_activo').value = cupon.activo;
            document.getElementById('valorPrefix').textContent = cupon.tipo === 'porcentaje' ? '%' : '$';
            
            new bootstrap.Modal(document.getElementById('modalCupon')).show();
        }

        // Limpiar modal al cerrar
        document.getElementById('modalCupon').addEventListener('hidden.bs.modal', function() {
            document.getElementById('formCupon').reset();
            document.getElementById('cupon_id').value = '';
            document.getElementById('modalCuponTitle').innerHTML = '<i class="bi bi-ticket-perforated"></i> Nuevo Cupón';
            document.getElementById('valorPrefix').textContent = '%';
        });
    </script>
</body>
</html>
