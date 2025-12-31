<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
$id_reunion = $_GET['id'] ?? null;
if (!$id_reunion) {
    header("Location: lista_reunion.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Marcar asistencia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h3>Marcar asistencia</h3>
    <form action="../controllers/asistenciaController.php" method="POST">
        <input type="hidden" name="accion" value="marcar">
        <input type="hidden" name="id_reunion" value="<?= $id_reunion ?>">

        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="presente" id="presente" checked>
            <label class="form-check-label" for="presente">Estoy presente en la reunión</label>
        </div>

        <div class="mt-3">
            <label class="form-label">Observación</label>
            <textarea name="observacion" class="form-control" rows="3"></textarea>
        </div>

        <button class="btn btn-primary mt-3" type="submit">Guardar</button>
    </form>
</div>
</body>
</html>
