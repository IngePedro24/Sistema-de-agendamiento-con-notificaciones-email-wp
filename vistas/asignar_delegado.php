<?php
session_start();

if (!isset($_SESSION['usuario']) || !in_array($_SESSION['usuario']['id_rol'], [1,6])) {
    echo "<script>alert('No tienes permisos'); window.location='lista_reunion.php';</script>";
    exit;
}

require_once "../config/conexion.php";

$id_reunion = $_GET['id'];

// Obtener lista de delegados
$q = $conexion->query("SELECT * FROM usuario WHERE id_rol = 2");
$delegados = $q->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignar Delegado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h3>Asignar Delegado</h3>
    <form action="../controllers/reunionController.php" method="POST">

        <input type="hidden" name="accion" value="asignar_delegado">
        <input type="hidden" name="id_reunion" value="<?= $id_reunion ?>">

        <label class="mt-3">Selecciona un delegado:</label>
        <select name="id_delegado" class="form-control" required>
            <option value="">-- Seleccionar --</option>

            <?php foreach ($delegados as $d): ?>
                <option value="<?= $d['id_usuario'] ?>">
                    <?= $d['nombre'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button class="btn btn-primary mt-3">Guardar</button>
    </form>

</div>

</body>
</html>
