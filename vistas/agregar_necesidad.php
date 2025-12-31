<?php
session_start();

// Solo logística (rol 4)
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['id_rol'] != 4) {
    echo "<script>alert('No tienes permisos'); window.location='dashboard.php';</script>";
    exit;
}

require_once "../config/conexion.php";

$id = $_GET['id'];

// Verificar reunión
$sql = $conexion->prepare("SELECT * FROM reunion WHERE id_reunion = ?");
$sql->execute([$id]);
$reunion = $sql->fetch(PDO::FETCH_ASSOC);

if (!$reunion) {
    echo "<script>alert('Reunión no encontrada'); window.location='lista_reunion.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Necesidad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-4">

<h3>Agregar Necesidad Logística</h3>
<p><strong>Reunión:</strong> <?= $reunion['titulo'] ?></p>

<form action="../controllers/logisticaController.php" method="POST">

    <input type="hidden" name="accion" value="agregar_necesidad">
    <input type="hidden" name="id_reunion" value="<?= $id ?>">

    <label class="mt-3">Tipo de recurso</label>
    <input type="text" name="tipo" class="form-control" placeholder="Sillas, Gaseosas, Equipos, etc." required>

    <label class="mt-3">Cantidad</label>
    <input type="number" name="cantidad" class="form-control" required>

    <label class="mt-3">Detalle</label>
    <textarea name="detalle" class="form-control" rows="3"></textarea>

    <button class="btn btn-success mt-3">Agregar</button>
</form>

<a href="lista_reunion.php" class="btn btn-secondary mt-3">Volver</a>

</body>
</html>
