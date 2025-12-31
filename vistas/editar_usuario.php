<?php
session_start();
require_once "../config/conexion.php";

// Validar admin
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['id_rol'] != 1) {
    header("Location: login.php");
    exit;
}

// Validar ID recibido
if (!isset($_GET['id'])) {
    header("Location: usuarios.php");
    exit;
}

$id = $_GET['id'];

// Obtener usuario por ID
$query = $conexion->prepare("SELECT * FROM usuario WHERE id_usuario = ?");
$query->execute([$id]);
$usuario = $query->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    echo "<script>alert('Usuario no encontrado'); window.location='usuarios.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h3>Editar Usuario</h3>
    <a href="usuarios.php" class="btn btn-secondary mb-3">← Volver</a>

    <form action="../controllers/usuarioController.php" method="POST">

        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($usuario['id_usuario']) ?>">

        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" 
               value="<?= htmlspecialchars($usuario['nombre']) ?>" required>

        <label class="mt-3">Apellido</label>
        <input type="text" name="apellido" class="form-control" 
               value="<?= htmlspecialchars($usuario['apellido']) ?>" required>

        <label class="mt-3">Correo</label>
        <input type="email" name="correo" class="form-control" 
               value="<?= htmlspecialchars($usuario['correo']) ?>" required>

        <label class="mt-3">Teléfono</label>
        <input type="text" name="telefono" class="form-control" 
               value="<?= htmlspecialchars($usuario['telefono']) ?>" required>

        <label class="mt-3">Rol</label>
        <select name="id_rol" class="form-control" required>
            <option value="1" <?= $usuario['id_rol'] == 1 ? 'selected' : '' ?>>Administrador</option>
            <option value="2" <?= $usuario['id_rol'] == 2 ? 'selected' : '' ?>>Delegado</option>
            <option value="3" <?= $usuario['id_rol'] == 3 ? 'selected' : '' ?>>Logística</option>
            <option value="4" <?= $usuario['id_rol'] == 4 ? 'selected' : '' ?>>Monitor</option>
            <option value="5" <?= $usuario['id_rol'] == 5 ? 'selected' : '' ?>>Agenda</option>
            <option value="6" <?= $usuario['id_rol'] == 6 ? 'selected' : '' ?>>Coordinador Delegados</option>
            <option value="7" <?= $usuario['id_rol'] == 7 ? 'selected' : '' ?>>Coordinador Monitores</option>
        </select>

        <label class="mt-3">Nueva contraseña (opcional)</label>
        <input type="password" name="password" class="form-control">

        <button class="btn btn-primary mt-3" type="submit">Actualizar usuario</button>

    </form>
</div>

</body>
</html>
