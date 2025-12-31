<?php
session_start();
require_once "../config/conexion.php";

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['id_rol'] != 1) {
    echo "<script>alert('Acceso denegado'); window.location='dashboard.php';</script>";
    exit;
}

$stmt = $conexion->prepare("
    SELECT u.*, r.nombre AS rol_nombre
    FROM usuario u
    INNER JOIN rol r ON r.id_rol = u.id_rol
    ORDER BY u.id_usuario DESC
");
$stmt->execute();
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* ROLES */
$roles = [
    1 => "Administrador",
    2 => "Delegado",
    3 => "Logística",
    4 => "Monitor",
    5 => "Agenda",
    6 => "Coordinador de Delegados",
    7 => "Coordinador de Monitores"
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de Usuarios</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<style>
    body { background: #f4f7fa; }
    .table thead { background: #1e293b; color: white; }
    th input, th select { width: 100%; font-size: 12px; }
</style>
</head>

<body>

<div class="container mt-4">

    <h3 class="fw-bold mb-3">👥 Gestión de Usuarios</h3>

    <a href="crear_usuario.php" class="btn btn-primary mb-3">
        <i class="bi bi-person-plus"></i> Nuevo Usuario
    </a>

    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table id="tablaUsuarios" class="table table-striped table-hover nowrap" style="width:100%;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= $u['id_usuario'] ?></td>
                        <td><?= $u['nombre'] . " " . $u['apellido'] ?></td>
                        <td><?= $u['correo'] ?></td>
                        <td><?= $u['telefono'] ?></td>
                        <td><?= $roles[$u['id_rol']] ?></td>
                        <td><?= $u['estado'] ?></td>

                        <td class="text-center">

                            <a href="editar_usuario.php?id=<?= $u['id_usuario'] ?>"
                               class="btn btn-warning btn-sm text-white">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <?php if ($u['estado'] == 'Activo'): ?>
                                <a href="../controllers/usuarioController.php?accion=cambiarEstado&id=<?= $u['id_usuario'] ?>&estado=Inactivo"
                                   class="btn btn-secondary btn-sm"
                                   onclick="return confirm('¿Desactivar este usuario?');">
                                   <i class="bi bi-person-x-fill"></i>
                                </a>
                            <?php else: ?>
                                <a href="../controllers/usuarioController.php?accion=cambiarEstado&id=<?= $u['id_usuario'] ?>&estado=Activo"
                                   class="btn btn-success btn-sm"
                                   onclick="return confirm('¿Activar este usuario?');">
                                   <i class="bi bi-person-check-fill"></i>
                                </a>
                            <?php endif; ?>

                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>

            </table>

        </div>
    </div>

    <a href="dashboard.php" class="btn btn-secondary mt-3">Volver</a>

</div>

<!-- JQuery primero -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables scripts -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<script>
$(document).ready(function () {

    // Clonar cabecera para filtros
    $('#tablaUsuarios thead tr').clone(true).appendTo('#tablaUsuarios thead');

    $('#tablaUsuarios thead tr:eq(1) th').each(function (i) {

        if (i === 6) { 
            $(this).html(""); 
            return;
        }

        // FILTRO TEXTO GENERAL
        if (i !== 4 && i !== 5) {
            $(this).html('<input type="text" class="form-control form-control-sm" placeholder="Filtrar..." />');
        }

        // SELECT FILTRO DE ROLES
        if (i === 4) {
            $(this).html(`
                <select class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option>Administrador</option>
                    <option>Delegado</option>
                    <option>Logística</option>
                    <option>Monitor</option>
                    <option>Agenda</option>
                    <option>Coordinador de Delegados</option>
                    <option>Coordinador de Monitores</option>
                </select>
            `);
        }

        // SELECT ESTADO
        if (i === 5) {
            $(this).html(`
                <select class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option>Activo</option>
                    <option>Inactivo</option>
                </select>
            `);
        }

        $('input, select', this).on('keyup change', function () {
            table.column(i).search(this.value).draw();
        });

    });

    var table = $('#tablaUsuarios').DataTable({
        orderCellsTop: true,
        fixedHeader: true,
        responsive: true,
        language: {
            url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
        }
    });

});
</script>

</body>
</html>
