<?php

// Recupero datos de parametro en forma de array asociativo
$enrollment_data = json_decode($_POST['enrollment_data'],true);

require_once("funcionesBD.php");
$conexion = obtenerConexion();

// --- Funciones SQL para volver a obtener los datos ---

// Student
$sql_student = "SELECT id_student, name, surname FROM student ORDER BY surname;";
$resultado_student = mysqli_query($conexion, $sql_student);
$options_student = "";
while ($fila = mysqli_fetch_assoc($resultado_student)) {
    $nombre_completo = $fila["name"] . " " . $fila["surname"];
    $selected = ($fila['id_student'] == $enrollment_data['id_student']) ? 'selected' : '';
    $options_student .= " <option " . $selected . " value='" . $fila["id_student"] . "'>" . htmlspecialchars($nombre_completo) . "</option>";
}

// Profesores
$sql_teacher = "SELECT id_teacher, name, surname FROM teacher ORDER BY surname;";
$resultado_teacher = mysqli_query($conexion, $sql_teacher);
$options_teacher = "";
while ($fila = mysqli_fetch_assoc($resultado_teacher)) {
    $nombre_completo = $fila["name"] . " " . $fila["surname"];
    $selected = ($fila['id_teacher'] == $enrollment_data['id_teacher']) ? 'selected' : '';
    $options_teacher .= " <option " . $selected . " value='" . $fila["id_teacher"] . "'>" . htmlspecialchars($nombre_completo) . "</option>";
}

// Idiomas
$sql_language = "SELECT id_language, name FROM language ORDER BY name;";
$resultado_language = mysqli_query($conexion, $sql_language);
$options_language = "";
while ($fila = mysqli_fetch_assoc($resultado_language)) {
    $selected = ($fila['id_language'] == $enrollment_data['id_language']) ? 'selected' : '';
    $options_language .= " <option " . $selected . " value='" . $fila["id_language"] . "'>" . $fila["name"] . "</option>";
}

// Niveles
$sql_level = "SELECT id_level, name FROM level ORDER BY id_level;";
$resultado_level = mysqli_query($conexion, $sql_level);
$options_level = "";
while ($fila = mysqli_fetch_assoc($resultado_level)) {
    $selected = ($fila['id_level'] == $enrollment_data['id_level']) ? 'selected' : '';
    $options_level .= " <option " . $selected . " value='" . $fila["id_level"] . "'>" . $fila["name"] . "</option>";
}

//el campo de pago
$checked_payment = ($enrollment_data['payment']==1) ? 'checked':'';

// Cabecera HTML que incluye navbar
include_once("header.html");
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <h2 class="text-center mb-4">Modificar Matrícula (ID: <?php echo htmlspecialchars($enrollment_data['id_enroll']); ?>)</h2>

        <!-- EL FORMULARIO ENVÍA A proceso_modificar_enrollment.php -->
        <form class="col-lg-6" method="post" action="proceso_modificar_enrollment.php">
            <fieldset>
                
                <!-- CAMPO OCULTO IMPRESCINDIBLE para saber qué registro actualizar -->
                <input type="hidden" name="id_enroll" value="<?php echo htmlspecialchars($enrollment_data['id_enroll']); ?>">

                <!-- Select Estudiante -->
                <div class="form-group mb-3">
                    <label class="form-label" for="id_student">Estudiante</label>
                    <select id="id_student" name="id_student" class="form-control" required>
                        <?php echo $options_student; ?>
                    </select>
                </div>
                
                <!-- Select Profesor -->
                <div class="form-group mb-3">
                    <label class="form-label" for="id_teacher">Profesor</label>
                    <select id="id_teacher" name="id_teacher" class="form-control" required>
                        <?php echo $options_teacher; ?>
                    </select>
                </div>
                
                <!-- Select Idioma -->
                <div class="form-group mb-3">
                    <label class="form-label" for="id_language">Idioma</label>
                    <select id="id_language" name="id_language" class="form-control" required>
                        <?php echo $options_language; ?>
                    </select>
                </div>
                
                <!-- Select Nivel -->
                <div class="form-group mb-3">
                    <label class="form-label" for="id_level">Nivel</label>
                    <select id="id_level" name="id_level" class="form-control" required>
                        <?php echo $options_level; ?>
                    </select>
                </div>

                <!-- Input Fecha de Inicio -->
                <div class="form-group mb-3">
                    <label class="form-label" for="init_date">Fecha de Inicio del Curso</label>
                    <div>
                        <!-- CORREGIDO: Añadido el atributo value para precargar la fecha actual de la matrícula -->
                        <input id="init_date" name="init_date" placeholder="Fecha de Inicio" class="form-control input-md" type="date" value="<?php echo htmlspecialchars($enrollment_data['init_date']); ?>" required>
                    </div>
                </div>

                <!-- Input Horas -->
                <div class="form-group mb-3">
                    <label class="form-label" for="hours">Horas Totales del Curso</label>
                    <div>
                        <!-- CORREGIDO: Añadido el atributo value para precargar las horas actuales de la matrícula -->
                        <input id="hours" name="hours" placeholder="Horas" class="form-control input-md" type="number" min="1" value="<?php echo htmlspecialchars($enrollment_data['hours']); ?>" required>
                    </div>
                </div>
                
                <!-- Checkbox Pago -->
                <div class="form-group mb-3">
                    <label class="form-label" for="payment">Pago Realizado</label>
                    <div>
                        <div class="form-check">
                            <!-- El valor '1' se envía si está marcado, sino no se envía nada -->
                            <input class="form-check-input" type="checkbox" name="payment" id="payment" value="1" <?php echo $checked_payment; ?>>
                            <label class="form-check-label" for="payment">Sí, pagado</label>
                        </div>
                    </div>
                </div>


                <!-- Button de aceptar cuando ya están hechos los cambios. -->
                <div class="form-group mt-4 text-center">
                    <input type="submit" id="btnAceptarModificarMatricula" name="btnAceptarModificarMatricula" class="btn btn-primary me-2" value="Guardar Cambios" />
                    <!-- Volver a la lista de matrículas -->
                    <a href="list_enrollments.php" class="btn btn-danger">Cancelar</a>
                </div>
                
            </fieldset>
        </form>

    </div>
</div>
<?php 
include_once("footer.html");
?>