<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['id_rol'] != 1) {
    header("Location: ../vistas/login.php");
    exit;
}

require_once "../config/conexion.php";

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$id_rol = $_POST['id_rol'];

$query = $conexion->prepare("
    INSERT INTO USUARIO (nombre, apellido, telefono, correo, contraseña, id_rol)
    VALUES (?, ?, ?, ?, ?, ?)
");

$query->execute([$nombre, $apellido, $telefono, $correo, $password, $id_rol]);

header("Location: ../vistas/usuarios.php");
exit;
