<?php
session_start();
require_once "../config/conexion.php";

$id = $_GET['id'];

// 1. Reunión + delegado + monitor
$sql = $conexion->prepare("
    SELECT r.*, 
           u1.nombre AS delegado,
           u2.nombre AS monitor
    FROM reunion r
    LEFT JOIN usuario u1 ON r.id_delegado = u1.id_usuario
    LEFT JOIN usuario u2 ON r.id_monitor = u2.id_usuario
    WHERE r.id_reunion = ?
");
$sql->execute([$id]);
$reunion = $sql->fetch(PDO::FETCH_ASSOC);

// 2. Logística principal
$sql2 = $conexion->prepare("SELECT * FROM logistica WHERE id_reunion=?");
$sql2->execute([$id]);
$logistica = $sql2->fetch(PDO::FETCH_ASSOC);

// 3. Necesidades adicionales
$sql3 = $conexion->prepare("SELECT * FROM necesidad_logistica WHERE id_reunion=?");
$sql3->execute([$id]);
$necesidades = $sql3->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Detalles de la Reunión</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

<h3 class="mb-4">📄 Detalles de la Reunión</h3>

<table class="table table-bordered">
    <tr><th>Título</th><td><?= $reunion['titulo'] ?></td></tr>
    <tr><th>Responsable</th><td><?= $reunion['responsable'] ?></td></tr>
    <tr><th>Teléfono</th><td><?= $reunion['telefono'] ?></td></tr>
    <tr><th>Fecha</th><td><?= $reunion['fecha'] ?></td></tr>
    <tr><th>Hora</th><td><?= $reunion['hora'] ?></td></tr>
    <tr><th>Barrio</th><td><?= $reunion['barrio'] ?></td></tr>
    <tr><th>Dirección</th><td><?= $reunion['direccion'] ?></td></tr>
    <tr><th>Comuna</th><td><?= $reunion['comuna'] ?></td></tr>
    <tr><th>Personas</th><td><?= $reunion['personas'] ?></td></tr>

    <tr>
        <th>Estado</th>
        <td>
            <?php if ($reunion['estado'] == "Pendiente"): ?>
                <span class="badge bg-warning text-dark"></span>
            <?php elseif ($reunion['estado'] == "Completada"): ?>
                <span class="badge bg-success">Completada</span>
            <?php else: ?>
                <span class="badge bg-danger">Cancelada</span>
            <?php endif; ?>
        </td>
    </tr>

    <tr><th>Delegado</th><td><?= $reunion['delegado'] ?? "Sin asignar" ?></td></tr>
    <tr><th>Monitor</th><td><?= $reunion['monitor'] ?? "Sin asignar" ?></td></tr>

    <tr>
        <th>Logística</th>
        <td>
            <?php if ($logistica): ?>
                <strong>Sillas:</strong> <?= $logistica['sillas'] ?><br>
                <strong>Sonido:</strong> <?= $logistica['sonido'] ?><br>
                <strong>Refrigerios:</strong> <?= $logistica['refrigerios'] ?><br>
                <strong>Cantidad:</strong> <?= $logistica['cantidad'] ?><br>
            <?php else: ?>
                Sin logística registrada
            <?php endif; ?>
        </td>
    </tr>
</tab
