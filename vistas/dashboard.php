<?php
session_start();
require_once "../config/conexion.php";

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$nombre   = $_SESSION['usuario']['nombre'];
$rol      = $_SESSION['usuario']['rol_nombre'];
$id_rol   = $_SESSION['usuario']['id_rol'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
/* CONTENEDOR PRINCIPAL */
.card-dashboard {
    border-radius: 15px;
    padding: 25px;
    border: 1px solid #e5e7eb;
}

/* BOTONES PERSONALIZADOS */
.btn-dashboard {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 15px;
    font-size: 1.15rem;
    font-weight: 600;
    border-radius: 10px;
    border: none;
    transition: 0.25s ease;
}

/* AZUL CORPORATIVO */
.btn-dashboard-blue {
    background: #2563eb;
    color: white;
}
.btn-dashboard-blue:hover {
    background: #1e40af;
    color: white;
}

/* CYAN PROFESIONAL */
.btn-dashboard-cyan {
    background: #06b6d4;
    color: white;
}
.btn-dashboard-cyan:hover {
    background: #0e7490;
    color: white;
}

/* BOTÓN NEUTRAL (COORDINADORES / LOGÍSTICA) */
.btn-dashboard-gray {
    background: #6b7280;
    color: white;
}
.btn-dashboard-gray:hover {
    background: #4b5563;
    color: white;
}

</style>
</head>

<body>

<?php include "navbar.php"; ?>

<div class="container mt-4">

    <h3 class="fw-bold">Bienvenido, <?= $nombre ?></h3>
    <small>Tu rol: <?= $rol ?></small>

    <div class="card card-dashboard shadow-sm mt-3">

        <!-- ADMIN (1) -->
        <?php if ($id_rol == 1): ?>

            <a href="crear_reunion.php" class="btn-dashboard btn-dashboard-blue mb-3 w-100">
                <i class="bi bi-plus-circle"></i> Crear nueva reunión
            </a>

            <a href="lista_reunion.php" class="btn-dashboard btn-dashboard-cyan mb-3 w-100">
                <i class="bi bi-calendar-event"></i> Gestión de reuniones
            </a>

            <a href="usuarios.php" class="btn-dashboard btn-dashboard-gray mb-3 w-100">
                <i class="bi bi-people-fill"></i> Gestión de usuarios
            </a>


        <!-- AGENDA (5) -->

        <?php elseif ($id_rol == 5): ?>

            <a href="crear_reunion.php" class="btn-dashboard btn-dashboard-blue mb-3 w-100">
                <i class="bi bi-plus-circle"></i> Crear nueva reunión
            </a>

            <a href="lista_reunion.php" class="btn-dashboard btn-dashboard-cyan mb-3 w-100">
                <i class="bi bi-calendar-event"></i> Gestión de reuniones
            </a>


        <!--DELEGADO (2)-->

        <?php elseif ($id_rol == 2): ?>

            <a href="lista_reunion.php" class="btn-dashboard btn-dashboard-cyan w-100">
                <i class="bi bi-list-check"></i> Ver reuniones asignadas
            </a>


        <!-- MONITOR (4) -->

        <?php elseif ($id_rol == 4): ?>

            <a href="lista_reunion.php" class="btn-dashboard btn-dashboard-cyan w-100">
                <i class="bi bi-binoculars"></i> Ver reuniones asignadas
            </a>


        <!-- LOGÍSTICA (3) -->

        <?php elseif ($id_rol == 3): ?>

            <a href="lista_reunion.php" class="btn-dashboard btn-dashboard-gray w-100">
                <i class="bi bi-wrench-adjustable"></i> Reuniones con logística
            </a>


        <!-- COORDINADOR DE DELEGADOS (6) -->

        <?php elseif ($id_rol == 6): ?>

            <a href="lista_reunion.php" class="btn-dashboard btn-dashboard-gray w-100">
                <i class="bi bi-person-check-fill"></i> Gestión de Reuniones
            </a>


        <!-- COORDINADOR DE MONITORES (7) -->

        <?php elseif ($id_rol == 7): ?>

            <a href="lista_reunion.php" class="btn-dashboard btn-dashboard-gray w-100">
                <i class="bi bi-headset"></i> Gestión de Reuniones
            </a>

        <?php endif; ?>

    </div>
</div>

</body>
</html>
