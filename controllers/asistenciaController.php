<?php
session_start();
require_once "../config/conexion.php";

if (!isset($_SESSION['usuario'])) {
    header("Location: ../vistas/login.php");
    exit;
}

$id_rol = $_SESSION['usuario']['id_rol'];

// Esta parte permite marcar asistencia a Delegados(2), Monitores(4) o Admin(1)
if (!in_array($id_rol, [1, 2, 4])) {
    echo "<script>alert('No tienes permisos para registrar asistencia'); window.location='../vistas/lista_reunion.php';</script>";
    exit;
}

if (isset($_POST['accion']) && $_POST['accion'] === 'marcar') {
    $id_reunion = $_POST['id_reunion'];
    $id_usuario = $_SESSION['usuario']['id_usuario'];
    $presente   = isset($_POST['presente']) ? 1 : 0;
    $obs        = $_POST['observacion'] ?? '';

    // Si ya hay un registro, actualizar; si no, insertar
    $stmt = $conexion->prepare("SELECT id_asistencia FROM asistencia WHERE id_reunion = ? AND id_usuario = ?");
    $stmt->execute([$id_reunion, $id_usuario]);
    $existe = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existe) {
        $upd = $conexion->prepare("UPDATE asistencia SET presente = ?, observacion = ? WHERE id_asistencia = ?");
        $upd->execute([$presente, $obs, $existe['id_asistencia']]);
    } else {
        $ins = $conexion->prepare("INSERT INTO asistencia (id_reunion, id_usuario, presente, observacion) VALUES (?, ?, ?, ?)");
        $ins->execute([$id_reunion, $id_usuario, $presente, $obs]);
    }

    header("Location: ../vistas/ver_reunion.php?id=".$id_reunion);
    exit;
}
?>
