<?php
session_start();

// Solo admin puede entrar
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['id_rol'] != 1) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h3>Crear Usuario</h3>
    <a href="usuarios.php" class="btn btn-secondary mb-3">← Volver</a>

    <form action="../controllers/usuarioController.php" method="POST">

        <input type="hidden" name="accion" value="crear">

        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" required>

        <label class="mt-3">Apellido</label>
        <input type="text" name="apellido" class="form-control" required>

        <label class="mt-3">Correo</label>
        <input type="email" name="correo" class="form-control" required>

        <label class="mt-3">Teléfono</label>
        <input type="text" name="telefono" class="form-control" required>

        <label class="mt-3">Contraseña</label>
        <input type="password" name="password" class="form-control" required>

        <label class="mt-3">Rol</label>
        <select name="id_rol" class="form-control" required>
            <option value="">Seleccione...</option>
            <option value="1">Administrador</option>
            <option value="6">Coordinador de Delegados</option>
            <option value="7">Coordinador de Monitores</option>
            <option value="2">Delegado</option>
            <option value="3">Logística</option>
            <option value="4">Monitor</option>
            <option value="5">Agenda</option>
        </select>

        <button class="btn btn-primary mt-3" type="submit">Guardar usuario</button>
    </form>
</div>

</body>
</html>
