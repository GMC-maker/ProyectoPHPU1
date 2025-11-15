<?php

// Recupero datos de parametro en forma de array asociativo
$enrollment_data = json_decode($_POST['enrollment_data'],true);

require_once("funcionesBD.php");
$conexion = obtenerConexion();

// --- Funciones SQL para volver a obtener los datos ---

// Profesores
$sql_teacher = "SELECT id_teacher, name, surname FROM teacher ORDER BY surname;";
$resultado_teacher = mysqli_query($conexion, $sql_teacher);
$options_teacher = "";
while ($fila = mysqli_fetch_assoc($resultado_teacher)) {
    $nombre_completo = $fila["name"] . " " . $fila["surname"];
    $selected = ($fila['id_teacher'] == $enrollment_data['id_teacher']) ? 'selected' : '';
    $options_teacher .= " <option " . $selected . " value='" . $fila["id_teacher"] . "'>" . htmlspecialchars($nombre_completo) . "</option>";
}


// Cabecera HTML que incluye navbar
include_once("header.html");
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <h2 class="text-center mb-4">Modificar datos de profesor (ID: <?php echo htmlspecialchars($enrollment_data['id_enroll']); ?>)</h2>

        <!-- EL FORMULARIO ENVÍA A proceso_modificar_teacher.php -->
        <form class="col-lg-6" method="post" action="proceso_modificar_teacher.php">
            <fieldset>
                
                <!-- CAMPO OCULTO IMPRESCINDIBLE para saber qué registro actualizar -->
                <input type="hidden" name="id_enroll" value="<?php echo htmlspecialchars($enrollment_data['id_enroll']); ?>">
                
                <!-- Select Profesor -->
                <div class="form-group mb-3">
                    <label class="form-label" for="id_teacher">Profesor</label>
                    <select id="id_teacher" name="id_teacher" class="form-control" required>
                        <?php echo $options_teacher; ?>
                    </select>
                </div>


                <!-- Button de aceptar cuando ya están hechos los cambios. -->
                <div class="form-group mt-4 text-center">
                    <input type="submit" id="btnAceptarModificarProfe" name="btnAceptarModificarProfe" class="btn btn-primary me-2" value="Guardar Cambios" />
                    <a href="list_teachers.php" class="btn btn-danger">Cancelar</a>
                </div>
                
            </fieldset>
        </form>

    </div>
</div>
<?php 
include_once("footer.html");
?>