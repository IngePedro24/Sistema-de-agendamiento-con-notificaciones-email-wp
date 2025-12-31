<?php
session_start();
require_once __DIR__ . "/../config/conexion.php";

// Solo Admin (1) y Coordinador Monitores (7)
if (!isset($_SESSION['usuario']) || !in_array($_SESSION['usuario']['id_rol'], [1,7])) {
    echo "<script>alert('No tienes permisos'); window.location='/sistema_de_agendamiento/vistas/lista_reunion.php';</script>";
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: /sistema_de_agendamiento/vistas/lista_reunion.php");
    exit;
}

$id_reunion = $_GET['id'];

$query = $conexion->prepare("SELECT * FROM reunion WHERE id_reunion = ?");
$query->execute([$id_reunion]);
$reunion = $query->fetch(PDO::FETCH_ASSOC);

$monitores = $conexion->query("SELECT id_usuario, nombre FROM usuario WHERE id_rol = 4")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Monitor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-info text-white">
            <h4>Asignar Monitor</h4>
        </div>

        <div class="card-body">
            <p><strong>Reunión:</strong> <?= $reunion['titulo'] ?></p>

            <form action="/sistema_de_agendamiento/controllers/reunionController.php" method="POST">

                <input type="hidden" name="accion" value="asignar_monitor">
                <input type="hidden" name="id_reunion" value="<?= $id_reunion ?>">

                <label class="form-label">Seleccionar Monitor</label>
                <select name="id_monitor" class="form-select" required>
                    <option value="">Seleccione...</option>
                    <?php foreach ($monitores as $m): ?>
                        <option value="<?= $m['id_usuario'] ?>"><?= $m['nombre'] ?></option>
                    <?php endforeach; ?>
                </select>

                <button class="btn btn-info text-white mt-3">Guardar</button>
            </form>

            <a href="/sistema_de_agendamiento/vistas/lista_reunion.php" class="btn btn-secondary mt-3">Volver</a>
        </div>
    </div>
</div>

</body>
</html>
