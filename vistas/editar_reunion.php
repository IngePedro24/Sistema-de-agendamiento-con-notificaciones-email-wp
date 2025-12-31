<?php
session_start();
require_once "../config/conexion.php";

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$id_rol     = $_SESSION['usuario']['id_rol'];
$id_usuario = $_SESSION['usuario']['id_usuario'];

if (!isset($_GET['id'])) {
    echo "<script>alert('ID inválido'); window.location='lista_reunion.php';</script>";
    exit;
}

$id_reunion = $_GET['id'];

/* ==========================================
   CONSULTAR REUNIÓN
=========================================== */
$stmt = $conexion->prepare("
    SELECT r.*, e.nombre AS estado
    FROM reunion r
    LEFT JOIN estado_reunion e ON r.id_estado = e.id_estado
    WHERE id_reunion = ?
");
$stmt->execute([$id_reunion]);
$reunion = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reunion) {
    echo "<script>alert('Reunión no encontrada'); window.location='lista_reunion.php';</script>";
    exit;
}

/* ==========================================
   CONSULTAR NECESIDADES LOGÍSTICAS
=========================================== */
$stmt = $conexion->prepare("SELECT * FROM necesidad_logistica WHERE id_reunion = ?");
$stmt->execute([$id_reunion]);
$logisticas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$haySillas = false;
$hayRefrigerios = false;
$haySonido = false;

foreach ($logisticas as $log) {
    if ($log['tipo'] === "Sillas") $haySillas = $log['cantidad'];
    if ($log['tipo'] === "Refrigerios") $hayRefrigerios = $log['cantidad'];
    if ($log['tipo'] === "Sonido") $haySonido = true;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Reunión</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.card { border-radius: 10px; }
.section-title { font-weight: 600; margin-bottom: 8px; border-bottom: 1px solid #ddd; padding-bottom: 4px; }
</style>
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container mt-4">

    <h3 class="fw-bold mb-3">✏️ Editar reunión #<?= $id_reunion ?></h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST" action="../controlador/reunioncontroller.php">

                <input type="hidden" name="accion" value="editar_reunion">
                <input type="hidden" name="id_reunion" value="<?= $id_reunion ?>">

                <!-- ==========================
                     DATOS BÁSICOS
                =========================== -->
                <div class="section-title">Datos básicos</div>

                <div class="row mb-3">
                    <div class="col-md-8">
                        <label class="form-label">Título</label>
                        <input type="text" name="titulo" class="form-control" value="<?= $reunion['titulo'] ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Asistentes</label>
                        <input type="number" name="asistentes" class="form-control" min="1" value="<?= $reunion['cantidad_personas'] ?>" required>
                    </div>
                </div>

                <!-- ==========================
                     RESPONSABLE / CONTACTO
                =========================== -->
                <div class="section-title">Responsable / Contacto</div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Responsable</label>
                        <input type="text" name="responsable" class="form-control" value="<?= $reunion['responsable'] ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control" value="<?= $reunion['telefono'] ?>" required>
                    </div>
                </div>

                <!-- ==========================
                     FECHA / HORA / LUGAR
                =========================== -->
                <div class="section-title">Fecha, hora y lugar</div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Fecha</label>
                        <input type="date" name="fecha" class="form-control" value="<?= $reunion['fecha'] ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Hora</label>
                        <input type="time" name="hora" class="form-control" value="<?= $reunion['hora'] ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Barrio</label>
                        <input type="text" name="barrio" class="form-control" value="<?= $reunion['barrio'] ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-8">
                        <label class="form-label">Dirección</label>
                        <input type="text" name="direccion" class="form-control" value="<?= $reunion['direccion'] ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Comuna</label>
                        <input type="text" name="comuna" class="form-control" value="<?= $reunion['comuna'] ?>" required>
                    </div>
                </div>

                <!-- ==========================
                     NECESIDADES LOGÍSTICAS
                =========================== -->
                <div class="section-title">Necesidades logísticas</div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Sillas</label>
                        <select name="sillas" id="sillas" class="form-select">
                            <option value="No" <?= !$haySillas ? "selected" : "" ?>>No</option>
                            <option value="Si" <?= $haySillas ? "selected" : "" ?>>Sí</option>
                        </select>
                    </div>

                    <div class="col-md-4" id="grupo_sillas" style="<?= $haySillas ? '' : 'display:none;' ?>">
                        <label class="form-label">Cantidad</label>
                        <input type="number" name="cant_sillas" class="form-control" min="1" value="<?= $haySillas ?>">
                    </div>
                </div>

                <script>
                document.getElementById('sillas').addEventListener('change', function(){
                    document.getElementById('grupo_sillas').style.display = this.value === "Si" ? 'block' : 'none';
                });
                </script>

                <!-- Refrigerios -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Refrigerios</label>
                        <select name="refrigerios" id="refrigerios" class="form-select">
                            <option value="No" <?= !$hayRefrigerios ? "selected" : "" ?>>No</option>
                            <option value="Si" <?= $hayRefrigerios ? "selected" : "" ?>>Sí</option>
                        </select>
                    </div>

                    <div class="col-md-4" id="grupo_refrigerios" style="<?= $hayRefrigerios ? '' : 'display:none;' ?>">
                        <label class="form-label">Cantidad</label>
                        <input type="number" name="cant_refrigerios" class="form-control" value="<?= $hayRefrigerios ?>">
                    </div>
                </div>

                <script>
                document.getElementById('refrigerios').addEventListener('change', function(){
                    document.getElementById('grupo_refrigerios').style.display = this.value === "Si" ? 'block' : 'none';
                });
                </script>

                <!-- Sonido -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Sonido</label>
                        <select name="sonido" class="form-select">
                            <option value="No" <?= !$haySonido ? "selected" : "" ?>>No</option>
                            <option value="Si" <?= $haySonido ? "selected" : "" ?>>Sí</option>
                        </select>
                    </div>
                </div>

                <!--CAMBIO DE ESTADO-->

                <?php if (in_array($id_rol, [1,5])): ?>
                    <div class="section-title">Estado de la reunión</div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Estado actual</label>
                            <select name="id_estado" class="form-select">
                                <option value="1" <?= $reunion['id_estado']==1?'selected':'' ?>>Agendada</option>
                                <option value="3" <?= $reunion['id_estado']==3?'selected':'' ?>>Reprogramada</option>
                                <option value="4" <?= $reunion['id_estado']==4?'selected':'' ?>>Finalizada</option>
                                <option value="2" <?= $reunion['id_estado']==2?'selected':'' ?>>Cancelada</option>
                                <option value="5" <?= $reunion['id_estado']==5?'selected':'' ?>>Pendiente</option>
                            </select>
                        </div>
                    </div>
                <?php endif; ?>

                <!--BOTONES-->

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">💾 Guardar cambios</button>
                    <a href="lista_reunion.php" class="btn btn-secondary">↩ Volver</a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
