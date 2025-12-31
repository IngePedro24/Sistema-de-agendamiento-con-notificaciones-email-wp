<?php
session_start();
require_once "../config/conexion.php";
require_once __DIR__ . '/../helpers/mailer.php';



// VERIFICAR SESIÓN

if (!isset($_SESSION['usuario'])) {
    echo "<script>alert('Debe iniciar sesión'); 
    window.location='../vistas/login.php';</script>";
    exit;
}

$id_usuario = $_SESSION['usuario']['id_usuario'];
$id_rol     = $_SESSION['usuario']['id_rol'];


// CREAR REUNIÓN

if (isset($_POST['accion']) && $_POST['accion'] === 'crear_reunion') {

    // Solo Admin (1) y Agenda (5)
    if (!in_array($id_rol, [1,5])) {
        echo "<script>alert('No tienes permisos para crear reuniones'); 
        window.location='../vistas/lista_reunion.php';</script>";
        exit;
    }

    /* Campos del formulario */
    $titulo       = $_POST['titulo'];
    $responsable  = $_POST['responsable'];
    $telefono     = $_POST['telefono'];
    $fecha        = $_POST['fecha'];
    $hora         = $_POST['hora'];
    $barrio       = $_POST['barrio'];
    $direccion    = $_POST['direccion'];

    /* Comuna */
    $comuna = ($_POST['comuna'] === "otro") 
                ? $_POST['comuna_otro'] 
                : $_POST['comuna'];

    $personas  = $_POST['asistentes'];
    $id_agenda = $id_usuario;

   
    // INSERTAR REUNIÓN (Estado 1: Agendada)
    
    $sql = $conexion->prepare("
        INSERT INTO reunion
        (titulo, responsable, telefono, fecha, hora, barrio, direccion, comuna, cantidad_personas, id_estado, id_agenda)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $id_estado = 1;

    $sql->execute([
        $titulo,
        $responsable,
        $telefono,
        $fecha,
        $hora,
        $barrio,
        $direccion,
        $comuna,
        $personas,
        $id_estado,
        $id_agenda
    ]);

    $id_reunion = $conexion->lastInsertId();

    $roles = [1, 3, 6, 7];

    $emails = correosPorRoles($conexion, $roles);

$subject = "📅 Nueva reunión creada";
$body = "
  <h3>📅 Nueva reunión creada</h3>
  <p>Se creó una nueva reunión en el sistema. Detalles:</p>
  <hr>

  <p><b>Nombre de la reunión:</b> " . htmlspecialchars($titulo) . "</p>
  <p><b>Fecha:</b> " . htmlspecialchars($fecha) . "</p>
  <p><b>Hora:</b> " . htmlspecialchars($hora) . "</p>

  <p><b>Responsable:</b> " . htmlspecialchars($responsable) . "</p>
  <p><b>Teléfono:</b> " . htmlspecialchars($telefono) . "</p>

  <p><b>Dirección:</b> " . htmlspecialchars($direccion) . "</p>
  <p><b>Barrio:</b> " . htmlspecialchars($barrio) . "</p>
  <p><b>Comuna:</b> " . htmlspecialchars($comuna) . "</p>

  <p><b>Cantidad de personas:</b> " . htmlspecialchars((string)$personas) . "</p>

  <hr>
  <p><small>Mensaje generado automáticamente por el Sistema de Agendamiento.</small></p>
";


enviarCorreo($emails, $subject, $body);

    
    // NECESIDADES LOGÍSTICAS
   

    if (isset($_POST['requiere_logistica']) && $_POST['requiere_logistica'] === "Si") {

        if ($_POST['sillas'] === "Si") {
            $conexion->prepare("
                INSERT INTO necesidad_logistica (id_reunion, tipo, cantidad)
                VALUES (?, 'Sillas', ?)
            ")->execute([$id_reunion, $_POST['cant_sillas']]);
        }

        if ($_POST['sonido'] === "Si") {
            $conexion->prepare("
                INSERT INTO necesidad_logistica (id_reunion, tipo, cantidad)
                VALUES (?, 'Sonido', 1)
            ")->execute([$id_reunion]);
        }

        if ($_POST['refrigerios'] === "Si") {
            $conexion->prepare("
                INSERT INTO necesidad_logistica (id_reunion, tipo, cantidad)
                VALUES (?, 'Refrigerios', ?)
            ")->execute([$id_reunion, $_POST['cant_refrigerios']]);
        }

        if (
            isset($_POST['tiene_observaciones_logistica']) && 
            $_POST['tiene_observaciones_logistica'] === "Si" &&
            !empty($_POST['observaciones_logistica'])
        ) {
            $conexion->prepare("
                INSERT INTO necesidad_logistica (id_reunion, tipo, cantidad, observacion)
                VALUES (?, 'Observaciones', 0, ?)
            ")->execute([$id_reunion, $_POST['observaciones_logistica']]);
        }
    }

    echo "<script>alert('Reunión creada como AGENDADA'); 
    window.location='../vistas/lista_reunion.php';</script>";
    exit;
}


// CANCELAR REUNIÓN (Estado 2)

if (isset($_POST['accion']) && $_POST['accion'] === 'cancelar') {

    $id_reunion = $_POST['id_reunion'];

    $conexion->prepare("
        UPDATE reunion SET id_estado = 2 WHERE id_reunion = ?
    ")->execute([$id_reunion]);

    echo "<script>alert('Reunión cancelada'); 
    window.location='../vistas/lista_reunion.php';</script>";
    exit;
}


// REPROGRAMAR REUNIÓN (Estado 3)

if (isset($_POST['accion']) && $_POST['accion'] === 'reprogramar') {

    // Solo Admin y Agenda reprograman, solo es agregar el rol si se necesita que reprograme otro usuario
    if (!in_array($id_rol, [1,5])) {
        echo "<script>alert('No tienes permisos para reprogramar'); 
        window.location='../vistas/lista_reunion.php';</script>";
        exit;
    }

    $id_reunion  = $_POST['id_reunion'];
    $nueva_fecha = $_POST['nueva_fecha'] ?? null;
    $nueva_hora  = $_POST['nueva_hora'] ?? null;

    if (!$nueva_fecha || !$nueva_hora) {
        echo "<script>alert('Debe indicar nueva fecha y hora'); 
        window.location='../vistas/lista_reunion.php';</script>";
        exit;
    }

    $conexion->prepare("
        UPDATE reunion 
        SET fecha = ?, hora = ?, id_estado = 3
        WHERE id_reunion = ?
    ")->execute([$nueva_fecha, $nueva_hora, $id_reunion]);

    echo "<script>alert('Reunión reprogramada exitosamente'); 
    window.location='../vistas/lista_reunion.php';</script>";
    exit;
}


//ASIGNAR DELEGADO (Solo Rol 6) igual en esta parte es agregar el rol para asignar delegado

if (isset($_POST['accion']) && $_POST['accion'] === 'asignar_delegado') {

    if ($id_rol != 6) {
        echo "<script>alert('No tienes permisos para asignar delegados'); 
        window.location='../vistas/lista_reunion.php';</script>";
        exit;
    }

    $id_reunion  = $_POST['id_reunion'];
    $id_delegado = $_POST['id_delegado'];

    $conexion->prepare("
        UPDATE reunion SET id_delegado = ? WHERE id_reunion = ?
    ")->execute([$id_delegado, $id_reunion]);

    echo "<script>alert('Delegado asignado correctamente'); 
    window.location='../vistas/lista_reunion.php';</script>";
    exit;
}

// ASIGNAR MONITOR (Solo Rol 7)

if (isset($_POST['accion']) && $_POST['accion'] === 'asignar_monitor') {

    if ($id_rol != 7) {
        echo "<script>alert('No tienes permisos para asignar monitores'); 
        window.location='../vistas/lista_reunion.php';</script>";
        exit;
    }

    $id_reunion = $_POST['id_reunion'];
    $id_monitor = $_POST['id_monitor'];

    $conexion->prepare("
        UPDATE reunion SET id_monitor = ? WHERE id_reunion = ?
    ")->execute([$id_monitor, $id_reunion]);

    echo "<script>alert('Monitor asignado correctamente'); 
    window.location='../vistas/lista_reunion.php';</script>";
    exit;
}
