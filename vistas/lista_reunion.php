<?php
session_start();
require_once "../config/conexion.php";

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$id_rol     = $_SESSION['usuario']['id_rol'];
$id_usuario = $_SESSION['usuario']['id_usuario'];

/*  FILTRO SEGÚN ROL  */
$where = "";

if (!in_array($id_rol, [1,5])) {

    if ($id_rol == 2) {
        // Delegado ve SOLO reuniones asignadas
        $where = "WHERE r.id_delegado = $id_usuario";
    }
    elseif ($id_rol == 4) {
        // Monitor ve SOLO reuniones asignadas
        $where = "WHERE r.id_monitor = $id_usuario";
    }
    elseif ($id_rol == 3) {
        // Logística ve SOLO reuniones con necesidades logísticas
        $where = "WHERE r.id_reunion IN (SELECT id_reunion FROM necesidad_logistica)";
    }
    elseif ($id_rol == 6) {
        // Coordinador de delegados ve TODAS las reuniones
        $where = "";
    }
    elseif ($id_rol == 7) {
        // Coordinador de monitores ve TODAS las reuniones
        $where = "";
    }
}

/*CONSULTA PRINCIPAL*/

$stmt = $conexion->prepare("
    SELECT 
        r.id_reunion,
        r.titulo,
        r.fecha,
        r.hora,
        r.cantidad_personas AS personas,
        r.id_estado,
        e.nombre AS estado,
        u1.nombre AS delegado,
        u2.nombre AS monitor,
        (
            SELECT GROUP_CONCAT(CONCAT(n.tipo, ': ', n.cantidad) SEPARATOR ' • ')
            FROM necesidad_logistica n
            WHERE n.id_reunion = r.id_reunion
        ) AS necesidades_logistica

    FROM reunion r
    LEFT JOIN usuario u1 ON r.id_delegado = u1.id_usuario
    LEFT JOIN usuario u2 ON r.id_monitor = u2.id_usuario
    LEFT JOIN estado_reunion e ON r.id_estado = e.id_estado
    $where
    ORDER BY r.id_reunion DESC
");
$stmt->execute();
$reuniones = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Listado de Reuniones</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<style>
.table thead th { background:#1e293b; color:white; }
.badge-estado { padding:6px 10px; border-radius:5px; font-size:0.85rem; }

.estado-agendada     { background:#0ea5e9; color:white; }
.estado-cancelada    { background:#ef4444; color:white; }
.estado-reprogramada { background:#f97316; color:white; }
.estado-finalizada   { background:#22c55e; color:white; }
.estado-pendiente    { background:#eab308; color:black; }
</style>

</head>
<body>

<?php include "navbar.php"; ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h3 class="fw-bold">📅 Listado de Reuniones</h3>

        <?php if (in_array($id_rol, [1,5])): ?>
            <a href="crear_reunion.php" class="btn btn-primary">+ Nueva Reunión</a>
        <?php endif; ?>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

<table id="tablaReuniones" class="table table-striped table-hover align-middle">
    <thead>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Personas</th>
            <th>Delegado</th>
            <th>Monitor</th>
            <th>Logística</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
    <?php foreach ($reuniones as $r): ?>

        <?php  
        $estado_class = [
            1=>"estado-agendada",
            2=>"estado-cancelada",
            3=>"estado-reprogramada",
            4=>"estado-finalizada",
            5=>"estado-pendiente"
        ][$r['id_estado']] ?? "estado-pendiente";
        ?>

        <tr>
            <td><?= $r['id_reunion'] ?></td>
            <td><?= htmlspecialchars($r['titulo']) ?></td>
            <td><?= $r['fecha'] ?></td>
            <td><?= $r['hora'] ?></td>
            <td><?= $r['personas'] ?></td>
            <td><?= $r['delegado'] ?: "Sin asignar" ?></td>
            <td><?= $r['monitor'] ?: "Sin asignar" ?></td>
            <td><?= $r['necesidades_logistica'] ? "Sí" : "No" ?></td>

            <td>
                <span class="badge-estado <?= $estado_class ?>">
                    <?= $r['estado'] ?>
                </span>
            </td>

            <td>
                <!-- VER -->
                <button class="btn btn-info btn-sm text-white mb-1"
                        data-bs-toggle="modal"
                        data-bs-target="#modalReunion<?= $r['id_reunion'] ?>">
                    Ver
                </button>

                <!-- EDITAR (solo admin y agenda) -->
                <?php if (in_array($id_rol, [1,5])): ?>
                    <a href="editar_reunion.php?id=<?= $r['id_reunion'] ?>"
                       class="btn btn-warning btn-sm text-white">Editar</a>
                <?php endif; ?>

                <!-- ASIGNAR DELEGADO (ROL 6) -->
                <?php if ($id_rol == 6): ?>
                    <button class="btn btn-primary btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#modalAsignarDelegado<?= $r['id_reunion'] ?>">
                        Asignar Delegado
                    </button>
                <?php endif; ?>

                <!-- ASIGNAR MONITOR (ROL 7) -->
                <?php if ($id_rol == 7): ?>
                    <button class="btn btn-secondary btn-sm"
                            data-bs-toggle="modal"
                            data-bs-target="#modalAsignarMonitor<?= $r['id_reunion'] ?>">
                        Asignar Monitor
                    </button>
                <?php endif; ?>
            </td>
        </tr>

        <!--MODAL DETALLES-->

<div class="modal fade" id="modalReunion<?= $r['id_reunion'] ?>" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Detalles de la Reunión</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <p><strong>ID:</strong> <?= $r['id_reunion'] ?></p>
        <p><strong>Título:</strong> <?= htmlspecialchars($r['titulo']) ?></p>
        <p><strong>Fecha:</strong> <?= $r['fecha'] ?></p>
        <p><strong>Hora:</strong> <?= $r['hora'] ?></p>
        <p><strong>Personas:</strong> <?= $r['personas'] ?></p>
        <p><strong>Delegado:</strong> <?= $r['delegado'] ?: "Sin asignar" ?></p>
        <p><strong>Monitor:</strong> <?= $r['monitor'] ?: "Sin asignar" ?></p>
        <p><strong>Logística:</strong> <?= $r['necesidades_logistica'] ?: "No requiere" ?></p>

      </div>

      <div class="modal-footer">

        <?php if (in_array($id_rol,[1,5])): ?>

        <!-- CANCELAR -->
        <form method="POST" action="../controllers/reunionController.php" class="d-inline">
            <input type="hidden" name="accion" value="cancelar">
            <input type="hidden" name="id_reunion" value="<?= $r['id_reunion'] ?>">
            <button class="btn btn-danger btn-sm">Cancelar</button>
        </form>

        <!-- REPROGRAMAR -->
        <button class="btn btn-warning btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#modalReprogramar<?= $r['id_reunion'] ?>">
            Reprogramar
        </button>

        <!-- FINALIZAR -->
        <form method="POST" action="../controllers/reunionController.php" class="d-inline">
            <input type="hidden" name="accion" value="finalizar">
            <input type="hidden" name="id_reunion" value="<?= $r['id_reunion'] ?>">
            <button class="btn btn-success btn-sm">Finalizar</button>
        </form>

        <?php endif; ?>

        <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cerrar</button>

      </div>

    </div>
  </div>
</div>

    <?php endforeach; ?>
    </tbody>
</table>

        </div>
    </div>

    <a href="dashboard.php" class="btn btn-secondary mt-3">Volver</a>
</div>


<!--MODALES FUERA DEL LOOP (FUNCIONAN BIEN)-->

<?php foreach ($reuniones as $r): ?>

<!-- MODAL REPROGRAMAR -->
<div class="modal fade" id="modalReprogramar<?= $r['id_reunion'] ?>" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">

    <form method="POST" action="../controllers/reunionController.php" class="modal-content">

      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title fw-bold">Reprogramar reunión #<?= $r['id_reunion'] ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <input type="hidden" name="accion" value="reprogramar">
        <input type="hidden" name="id_reunion" value="<?= $r['id_reunion'] ?>">

        <label class="form-label fw-semibold">Nueva fecha</label>
        <input type="date" name="nueva_fecha"
               class="form-control form-control-lg mb-3"
               value="<?= $r['fecha'] ?>" required>

        <label class="form-label fw-semibold">Nueva hora</label>
        <input type="time" name="nueva_hora"
               class="form-control form-control-lg"
               value="<?= substr($r['hora'],0,5) ?>" required>

      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-warning px-4">Guardar cambios</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
      </div>

    </form>

  </div>
</div>


<!-- MODAL ASIGNAR DELEGADO (ROL 6) -->
<?php if ($id_rol == 6): ?>
<div class="modal fade" id="modalAsignarDelegado<?= $r['id_reunion'] ?>" tabindex="-1">
    <div class="modal-dialog">

        <form method="POST" action="../controllers/reunionController.php" class="modal-content">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Asignar Delegado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="accion" value="asignar_delegado">
                <input type="hidden" name="id_reunion" value="<?= $r['id_reunion'] ?>">

                <label>Delegado:</label>
                <select name="id_delegado" class="form-select" required>
                    <option value="">Seleccione...</option>

                    <?php 
                    $delegados = $conexion->query("SELECT id_usuario, nombre FROM usuario WHERE id_rol = 2")->fetchAll();
                    foreach ($delegados as $d):
                    ?>
                        <option value="<?= $d['id_usuario'] ?>"><?= $d['nombre'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary">Asignar</button>
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>

        </form>

    </div>
</div>
<?php endif; ?>


<!-- MODAL ASIGNAR MONITOR (ROL 7) -->
<?php if ($id_rol == 7): ?>
<div class="modal fade" id="modalAsignarMonitor<?= $r['id_reunion'] ?>" tabindex="-1">
    <div class="modal-dialog">

        <form method="POST" action="../controllers/reunionController.php" class="modal-content">

            <div class="modal-header bg-secondary text-white">
                <h5 class="modal-title">Asignar Monitor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="accion" value="asignar_monitor">
                <input type="hidden" name="id_reunion" value="<?= $r['id_reunion'] ?>">

                <label>Monitor:</label>
                <select name="id_monitor" class="form-select" required>
                    <option value="">Seleccione...</option>

                    <?php 
                    $monitores = $conexion->query("SELECT id_usuario, nombre FROM usuario WHERE id_rol = 4")->fetchAll();
                    foreach ($monitores as $m):
                    ?>
                        <option value="<?= $m['id_usuario'] ?>"><?= $m['nombre'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary">Asignar</button>
                <button class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
            </div>

        </form>

    </div>
</div>
<?php endif; ?>

<?php endforeach; ?>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function(){
    $('#tablaReuniones').DataTable({
        language:{ url:"//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" }
    });
});
</script>

</body>
</html>
