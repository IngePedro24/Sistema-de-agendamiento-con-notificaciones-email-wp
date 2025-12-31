<?php
session_start();
require_once "../config/conexion.php";

$id_rol = $_SESSION['usuario']['id_rol'];

// Solo Admin y Logística pueden editar logística
if (!in_array($id_rol, [1,3])) {
    echo "<script>alert('No tienes permisos para editar logística'); 
          window.location='lista_reunion.php';</script>";
    exit;
}

if (!isset($_GET['id'])) {
    echo "<script>alert('ID no recibido'); 
          window.location='lista_reunion.php';</script>";
    exit;
}

$id_reunion = $_GET['id'];

/* CONSULTAR LOGÍSTICA DE LA REUNIÓN */

$stmt = $conexion->prepare("
    SELECT * FROM necesidad_logistica
    WHERE id_reunion = ?
");
$stmt->execute([$id_reunion]);
$necesidades = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Logística</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

<a href="lista_reunion.php" class="btn btn-secondary mb-3">← Volver</a>
<h3 class="fw-bold">Editar Logística</h3>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-dark text-white">Logística registrada</div>
    <div class="card-body">

        <?php if (empty($necesidades)): ?>
            <p class="text-muted">No hay necesidades registradas.</p>
        <?php endif; ?>

        <?php foreach ($necesidades as $n): ?>
            <form class="border rounded p-3 mb-3" 
                  method="POST" 
                  action="../controllers/reunionController.php">

                <input type="hidden" name="accion" value="actualizar_necesidad">
                <input type="hidden" name="id_necesidad" value="<?= $n['id_logistica'] ?>">
                <input type="hidden" name="id_reunion" value="<?= $id_reunion ?>">

                <label class="form-label">Tipo</label>
                <input type="text" class="form-control" 
                       name="tipo" value="<?= $n['tipo'] ?>" required>

                <label class="form-label mt-2">Cantidad</label>
                <input type="number" class="form-control" 
                       name="cantidad" value="<?= $n['cantidad'] ?>" required>

                <label class="form-label mt-2">Observación</label>
                <textarea class="form-control" name="observacion"
                          rows="2"><?= $n['observacion'] ?></textarea>

                <div class="mt-3">
                    <button class="btn btn-primary">Guardar</button>
                    <a href="../controllers/reunionController.php?accion=eliminar_necesidad&id=<?= $n['id_logistica'] ?>&idr=<?= $id_reunion ?>"
                       class="btn btn-danger"
                       onclick="return confirm('¿Eliminar esta necesidad?');">
                       Eliminar
                    </a>
                </div>

            </form>
        <?php endforeach; ?>

    </div>
</div>


<!-- FORMULARIO PARA AGREGAR NUEVAS NECESIDADES -->
 
<div class="card shadow-sm mb-5">
    <div class="card-header bg-success text-white">Agregar nueva necesidad</div>
    <div class="card-body">

        <form method="POST" action="../controllers/reunionController.php">

            <input type="hidden" name="accion" value="agregar_necesidad">
            <input type="hidden" name="id_reunion" value="<?= $id_reunion ?>">

            <label class="form-label">Tipo</label>
            <input type="text" name="tipo" class="form-control" required>

            <label class="form-label mt-2">Cantidad</label>
            <input type="number" name="cantidad" class="form-control" required>

            <label class="form-label mt-2">Observación</label>
            <textarea name="observacion" class="form-control" rows="2"></textarea>

            <button class="btn btn-success mt-3">Agregar Necesidad</button>

        </form>

    </div>
</div>

</div>
</body>
</html>
