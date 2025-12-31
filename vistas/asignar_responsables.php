<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

// Solo Admin (1) y Coordinador Delegados (6)
if (!in_array($_SESSION['usuario']['id_rol'], [1, 6])) {
    echo "<script>alert('No tienes permisos'); window.location='lista_reunion.php';</script>";
    exit;
}

require_once "../config/conexion.php";

if (!isset($_GET['id'])) {
    header("Location: lista_reunion.php");
    exit;
}

$id_reunion = $_GET['id'];

// Obtener reunión
$query = $conexion->prepare("SELECT * FROM reunion WHERE id_reunion = ?");
$query->execute([$id_reunion]);
$reunion = $query->fetch(PDO::FETCH_ASSOC);

if (!$reunion) {
    echo "<script>alert('Reunión no encontrada'); window.location='lista_reunion.php';</script>";
    exit;
}

// Obtener delegados
$delegados = $conexion->query("SELECT id_usuario, nombre FROM usuario WHERE id_rol = 2")->fetchAll(PDO::FETCH_ASSOC);

// Obtener monitores
$monitores = $conexion->query("SELECT id_usuario, nombre FROM usuario WHERE id_rol = 4")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Delegado y Monitor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h3>Asignar Delegado y Monitor</h3>
    <p><strong>Reunión:</strong> <?= $reunion['titulo'] ?></p>

    <form action="../controllers/reunionController.php" method="POST">

        <input type="hidden" name="accion" value="asignar_responsables">
        <input type="hidden" name="id_reunion" value="<?= $id_reunion ?>">

        <label>Delegado</label>
        <select name="id_delegado" class="form-control">
            <option value="">Seleccione...</option>
            <?php foreach ($delegados as $d): ?>
                <option value="<?= $d['id_usuario'] ?>"><?= $d['nombre'] ?></option>
            <?php endforeach; ?>
        </select>

        <label class="mt-3">Monitor</label>
        <select name="id_monitor" class="form-control">
            <option value="">Seleccione...</option>
            <?php foreach ($monitores as $m): ?>
                <option value="<?= $m['id_usuario'] ?>"><?= $m['nombre'] ?></option>
            <?php endforeach; ?>
        </select>

        <button class="btn btn-primary mt-3">Guardar</button>
    </form>

    <a href="lista_reunion.php" class="btn btn-secondary mt-3">Volver</a>

</div>

</body>
</html>
