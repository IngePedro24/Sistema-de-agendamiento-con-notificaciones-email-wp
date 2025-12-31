<?php
require_once "../config/conexion.php";

if ($_POST['accion'] === "guardar_logistica") {

    $id = $_POST['id_reunion'];
    $sillas = $_POST['sillas'];
    $sonido = $_POST['sonido'];
    $refrigerios = $_POST['refrigerios'];
    $cantidad = $_POST['cantidad'];

    $sql = $conexion->prepare("SELECT id_logistica FROM logistica WHERE id_reunion=?");
    $sql->execute([$id]);
    $existe = $sql->fetchColumn();

    if ($existe) {
        $sql2 = $conexion->prepare("
            UPDATE logistica 
            SET sillas=?, sonido=?, refrigerios=?, cantidad=?
            WHERE id_reunion=?
        ");
        $sql2->execute([$sillas, $sonido, $refrigerios, $cantidad, $id]);
    } else {
        $sql2 = $conexion->prepare("
            INSERT INTO logistica (id_reunion, sillas, sonido, refrigerios, cantidad)
            VALUES (?, ?, ?, ?, ?)
        ");
        $sql2->execute([$id, $sillas, $sonido, $refrigerios, $cantidad]);

    
        $conexion->prepare("UPDATE reunion SET id_logistica=LAST_INSERT_ID() WHERE id_reunion=?")
                 ->execute([$id]);
    }

    echo "<script>alert('Logística guardada correctamente'); 
          window.location='../vistas/lista_reunion.php';</script>";
    exit;
}
