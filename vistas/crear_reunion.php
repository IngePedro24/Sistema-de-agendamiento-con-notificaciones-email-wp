<?php
session_start();
require_once "../config/conexion.php";

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

$id_rol     = $_SESSION['usuario']['id_rol'];
$id_usuario = $_SESSION['usuario']['id_usuario'];

// Solo Admin (1) y Agenda (5)
if (!in_array($id_rol, [1,5])) {
    echo "<script>alert('No tienes permisos para crear reuniones'); 
    window.location='lista_reunion.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Crear Reunión</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.card { border-radius: 10px; }
.section-title { font-weight: 600; margin-bottom: 8px; border-bottom: 1px solid #e5e7eb; padding-bottom: 4px; }
</style>
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container mt-4">
    <h3 class="fw-bold mb-3">➕ Crear nueva reunión</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST" action="../controllers/reunionController.php">

                <input type="hidden" name="accion" value="crear_reunion">

                <!--DATOS BÁSICOS -->

                <div class="section-title">Datos básicos</div>

                <div class="row mb-3">
                    <div class="col-md-8">
                        <label class="form-label">Nombre de la reunión</label>
                        <input type="text" name="titulo" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Cantidad de asistentes</label>
                        <input type="number" name="asistentes" class="form-control" min="1" required>
                    </div>
                </div>

                <!--RESPONSABLE / CONTACTO -->

                <div class="section-title">Responsable / Contacto</div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Responsable</label>
                        <input type="text" name="responsable" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control" required>
                    </div>
                </div>

                <!--FECHA, HORA Y LUGAR -->

                <div class="section-title">Fecha, hora y lugar</div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Fecha</label>
                        <input type="date" name="fecha" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Hora</label>
                        <input type="time" name="hora" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Barrio</label>
                        <input type="text" name="barrio" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-8">
                        <label class="form-label">Dirección</label>
                        <input type="text" name="direccion" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Comuna / Corregimiento / Otro</label>
                        <select name="comuna" id="comuna" class="form-select" required>
                            <option value="">Seleccione…</option>
                            <option value="1">Comuna 1</option>
                            <option value="2">Comuna 2</option>
                            <option value="3">Comuna 3</option>
                            <option value="4">Comuna 4</option>
                            <option value="5">Comuna 5</option>
                            <option value="5">Comuna 5</option>
                            <option value="5">Comuna 6</option>
                            <option value="5">Comuna 7</option>
                            <option value="5">Comuna 8</option>
                            <option value="5">Comuna 9</option>
                            <option value="5">Corregimiento 1</option>
                            <option value="5">Corregimiento 2</option>
                            <option value="5">Corregimiento 3</option>
                            <option value="5">Corregimiento 4</option>
                            <option value="5">Corregimiento 5</option>
                            <option value="5">Corregimiento 6</option>
                            <option value="5">Corregimiento 7</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3" id="grupo_comuna_otro" style="display:none;">
                    <div class="col-md-6">
                        <label class="form-label">Departamento / Municipio / Sector / Otros </label>
                        <input type="text" name="comuna_otro" class="form-control">
                    </div>
                </div>

                <!-- SECCIÓN 1 — ¿REQUIERE LOGÍSTICA? -->

                <div class="section-title">¿Requiere logística?</div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <select name="requiere_logistica" id="requiere_logistica" class="form-select" required>
                            <option value="">Seleccione…</option>
                            <option value="No">No</option>
                            <option value="Si">Sí</option>
                        </select>
                    </div>
                </div>

                <!--SECCIÓN 2 — LOGÍSTICA (solo si dice Sí)-->

                <div id="seccion_logistica" style="display:none;">

                    <div class="section-title">Sección 2: Logística requerida</div>

                    <!-- Sillas -->
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <label class="form-label">¿Requiere sillas?</label>
                            <select name="sillas" id="sillas" class="form-select">
                                <option value="No">No</option>
                                <option value="Si">Sí</option>
                            </select>
                        </div>

                        <div class="col-md-4" id="grupo_cant_sillas" style="display:none;">
                            <label class="form-label">Cantidad de sillas</label>
                            <input type="number" name="cant_sillas" class="form-control" min="1">
                        </div>
                    </div>

                    <!-- Sonido -->
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <label class="form-label">¿Requiere sonido?</label>
                            <select name="sonido" id="sonido" class="form-select">
                                <option value="No">No</option>
                                <option value="Si">Sí</option>
                            </select>
                        </div>
                    </div>

                    <!-- Refrigerios -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">¿Requiere refrigerios?</label>
                            <select name="refrigerios" id="refrigerios" class="form-select">
                                <option value="No">No</option>
                                <option value="Si">Sí</option>
                            </select>
                        </div>

                        <div class="col-md-4" id="grupo_cant_refrigerios" style="display:none;">
                            <label class="form-label">Cantidad de refrigerios</label>
                            <input type="number" name="cant_refrigerios" class="form-control" min="1">
                        </div>
                    </div>

                    <!-- Observaciones de logística -->
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <label class="form-label">¿Agregar observaciones?</label>
                            <select name="tiene_observaciones_logistica" id="tiene_observaciones_logistica" class="form-select">
                                <option value="No">No</option>
                                <option value="Si">Sí</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3" id="grupo_observaciones_logistica" style="display:none;">
                        <div class="col-md-8">
                            <label class="form-label">Observaciones</label>
                            <textarea name="observaciones_logistica" class="form-control" rows="3" placeholder="Ingrese detalles..."></textarea>
                        </div>
                    </div>

                </div> <!-- fin seccion_logistica -->

                <!--BOTONES-->

                <div class="mt-4">
                    <button type="submit" class="btn btn-success">💾 Guardar reunión</button>
                    <a href="lista_reunion.php" class="btn btn-secondary">↩ Volver</a>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
// Mostrar / ocultar comuna "otro"
document.getElementById('comuna').addEventListener('change', function(){
    document.getElementById('grupo_comuna_otro').style.display =
        this.value === 'otro' ? 'block' : 'none';
});

// Mostrar sección de logística
document.getElementById('requiere_logistica').addEventListener('change', function(){
    document.getElementById('seccion_logistica').style.display =
        this.value === 'Si' ? 'block' : 'none';
});

// Sillas
document.getElementById('sillas').addEventListener('change', function(){
    document.getElementById('grupo_cant_sillas').style.display =
        this.value === 'Si' ? 'block' : 'none';
});

// Refrigerios
document.getElementById('refrigerios').addEventListener('change', function(){
    document.getElementById('grupo_cant_refrigerios').style.display =
        this.value === 'Si' ? 'block' : 'none';
});

// Observaciones
document.getElementById('tiene_observaciones_logistica').addEventListener('change', function(){
    document.getElementById('grupo_observaciones_logistica').style.display =
        this.value === 'Si' ? 'block' : 'none';
});
</script>

</body>
</html>
