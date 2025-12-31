<?php
$nombre_usuario = $_SESSION['usuario']['nombre'] ?? 'Usuario';
$rol_nombre     = $_SESSION['usuario']['rol_nombre'] ?? 'Rol';
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3 mb-4">
    <a class="navbar-brand fw-bold" href="dashboard.php">
        🗂️ Sistema de Agendamiento
    </a>

    <div class="ms-auto d-flex align-items-center text-white">

        <span class="me-3">
            👤 <?= $nombre_usuario ?> (<?= $rol_nombre ?>)
        </span>

        <a href="dashboard.php" class="btn btn-outline-light btn-sm me-2">
            Inicio
        </a>

        <a href="../controllers/logout.php" class="btn btn-danger btn-sm">
            Cerrar sesión
        </a>
    </div>
</nav>
