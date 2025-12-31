<?php
session_start();
require_once "../config/conexion.php";


// LOGIN DE USUARIO

if (isset($_POST['accion']) && $_POST['accion'] === 'login') {

    $correo = $_POST['correo'] ?? null;
    $clave  = $_POST['password'] ?? null;

    // Consulta con rol
    $query = $conexion->prepare("
        SELECT u.*, r.nombre AS rol_nombre
        FROM usuario u
        INNER JOIN rol r ON r.id_rol = u.id_rol
        WHERE u.correo = ?
        LIMIT 1
    ");
    $query->execute([$correo]);
    $usuario = $query->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($clave, $usuario['contraseña'])) {

        $_SESSION['usuario'] = [
            'id_usuario' => $usuario['id_usuario'],
            'nombre'     => $usuario['nombre'],
            'apellido'   => $usuario['apellido'],
            'id_rol'     => $usuario['id_rol'],
            'correo'     => $usuario['correo'],
            'rol_nombre' => $usuario['rol_nombre']
        ];

        header("Location: ../vistas/dashboard.php");
        exit;

    } else {
        echo "<script>
                alert('Credenciales incorrectas');
                window.location='../vistas/login.php';
              </script>";
        exit;
    }
}




// CREAR USUARIO (Solo admin)

if (isset($_POST['accion']) && $_POST['accion'] === 'crear') {

    if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['id_rol'] != 1) {
        echo "<script>alert('No tienes permisos'); window.location='../vistas/dashboard.php';</script>";
        exit;
    }

    $nombre    = $_POST['nombre'];
    $apellido  = $_POST['apellido'];
    $correo    = $_POST['correo'];
    $telefono  = $_POST['telefono'];
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $id_rol    = $_POST['id_rol'];

    $sql = $conexion->prepare("
        INSERT INTO usuario (nombre, apellido, telefono, correo, contraseña, id_rol)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $sql->execute([$nombre, $apellido, $telefono, $correo, $password, $id_rol]);

    echo "<script>alert('Usuario creado correctamente'); 
          window.location='../vistas/usuarios.php';</script>";
    exit;
}




// EDITAR USUARIO (Solo admin)

if (isset($_POST['accion']) && $_POST['accion'] === 'editar') {

    if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['id_rol'] != 1) {
        echo "<script>alert('No tienes permisos'); window.location='../vistas/dashboard.php';</script>";
        exit;
    }

    $id_usuario = $_POST['id_usuario'];
    $nombre     = $_POST['nombre'];
    $apellido   = $_POST['apellido'];
    $correo     = $_POST['correo'];
    $telefono   = $_POST['telefono'];
    $id_rol     = $_POST['id_rol'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $sql = $conexion->prepare("
            UPDATE usuario
            SET nombre=?, apellido=?, correo=?, telefono=?, contraseña=?, id_rol=?
            WHERE id_usuario=?
        ");
        $sql->execute([$nombre, $apellido, $correo, $telefono, $password, $id_rol, $id_usuario]);

    } else {

        $sql = $conexion->prepare("
            UPDATE usuario
            SET nombre=?, apellido=?, correo=?, telefono=?, id_rol=?
            WHERE id_usuario=?
        ");
        $sql->execute([$nombre, $apellido, $correo, $telefono, $id_rol, $id_usuario]);
    }

    echo "<script>alert('Usuario actualizado correctamente'); 
          window.location='../vistas/usuarios.php';</script>";
    exit;
}




// ELIMINAR USUARIO (solo si no está asignado a reuniones)

if (isset($_GET['accion']) && $_GET['accion'] === 'eliminar') {

    if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['id_rol'] != 1) {
        echo "<script>alert('No tienes permisos'); window.location='../vistas/dashboard.php';</script>";
        exit;
    }

    $id_usuario = $_GET['id'];

    if ($id_usuario == $_SESSION['usuario']['id_usuario']) {
        echo "<script>alert('No puedes eliminar tu propio usuario'); 
              window.location='../vistas/usuarios.php';</script>";
        exit;
    }

    $check = $conexion->prepare("
        SELECT COUNT(*) FROM reunion 
        WHERE id_agenda = ? OR id_delegado = ? OR id_monitor = ?
    ");
    $check->execute([$id_usuario, $id_usuario, $id_usuario]);
    if ($check->fetchColumn() > 0) {
        echo "<script>alert('Este usuario está asignado a reuniones. No puede eliminarse.'); 
              window.location='../vistas/usuarios.php';</script>";
        exit;
    }

    $sql = $conexion->prepare("DELETE FROM usuario WHERE id_usuario = ?");
    $sql->execute([$id_usuario]);

    echo "<script>alert('Usuario eliminado correctamente'); 
          window.location='../vistas/usuarios.php';</script>";
    exit;
}


// CAMBIAR ESTADO DEL USUARIO (ACTIVAR / DESACTIVAR)

if (isset($_GET['accion']) && $_GET['accion'] === 'cambiarEstado') {

    if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['id_rol'] != 1) {
        echo "<script>alert('No tienes permisos'); window.location='../vistas/dashboard.php';</script>";
        exit;
    }

    $id_usuario = $_GET['id'];
    $nuevo_estado = $_GET['estado'];

    $sql = $conexion->prepare("
        UPDATE usuario 
        SET estado = ?
        WHERE id_usuario = ?
    ");

    $sql->execute([$nuevo_estado, $id_usuario]);

    echo "<script>alert('Estado actualizado correctamente'); 
          window.location='../vistas/usuarios.php';</script>";
    exit;
}



// SI NO HAY ACCIÓN VÁLIDA → evitar error

header("Location: ../vistas/dashboard.php");
exit;

?>
