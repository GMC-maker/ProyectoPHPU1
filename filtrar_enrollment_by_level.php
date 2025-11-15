<?php
//para rastrear errores
ini_set('display_errors', 1);
error_reporting(E_ALL);


require_once("funcionesBD.php");
$conexion = obtenerConexion();
//por defecto
$nombre_nivel = "desconocido";

// Verifico si ha llegado el parametro de tipo 
if (isset($_GET['id_level'])) {
    // Recuperar parámetro
    $id_nivel = $_GET['id_level'];

    // esto es para obtener el nombre y no el id para mostrar en el resumen
    $sql_nombre_nivel = "SELECT name FROM level WHERE id_level = $id_nivel;";
    $resultado_nombre_nivel = mysqli_query($conexion, $sql_nombre_nivel);


    if ($fila_nombre = mysqli_fetch_assoc($resultado_nombre_nivel)) {
        $nombre_nivel = $fila_nombre['name'];
    }


//hace la consulta especifica=
$sql = "
        SELECT
            e.id_enroll,
            e.id_student,
            e.id_teacher,
            e.id_language,
            e.id_level,
            CONCAT(s.name, ' ', s.surname) AS student_name,
            CONCAT(t.name, ' ', t.surname) AS teacher_name,
            l.name AS language_name,
            lv.name AS level_name,
            e.init_date,
            e.hours,
            e.payment
        FROM
            enrollment e
        INNER JOIN
            student s ON e.id_student = s.id_student
        INNER JOIN
            teacher t ON e.id_teacher = t.id_teacher
        INNER JOIN
            language l ON e.id_language = l.id_language
        INNER JOIN
            level lv ON e.id_level = lv.id_level 
        WHERE e.id_level = $id_nivel
        ORDER BY
            e.id_enroll DESC;
";
} else {
    $sql = "
        SELECT
            e.id_enroll,
            e.id_student,
            e.id_teacher,
            e.id_language,
            e.id_level,
            CONCAT(s.name, ' ', s.surname) AS student_name,
            CONCAT(t.name, ' ', t.surname) AS teacher_name,
            l.name AS language_name,
            lv.name AS level_name,
            e.init_date,
            e.hours,
            e.payment
        FROM
            enrollment e
        INNER JOIN
            student s ON e.id_student = s.id_student
        INNER JOIN
            teacher t ON e.id_teacher = t.id_teacher
        INNER JOIN
            language l ON e.id_language = l.id_language
        INNER JOIN
            level lv ON e.id_level = lv.id_level 
        ORDER BY
            e.id_enroll DESC;";
}
// Ejecutar consulta
$resultado = mysqli_query($conexion, $sql);

// Montar tabla
$mensaje = "<h2 class='text-center mt-3 mb-4'>Listado de Matrículas (Nivel: " . htmlspecialchars($nombre_nivel) . ")</h2>";
$mensaje .= "<div class='container'>";
$mensaje .= "<div class='row justify-content-center'>"; 
$mensaje .= "<div class='col-md-12 col-lg-10'>";
$mensaje .= "<table class='table table-striped mt-3'>";
$mensaje .= "<thead><tr><th>ID</th><th>ESTUDIANTE</th><th>PROFESOR</th><th>IDIOMA</th><th>NIVEL</th><th>FECHA INICIO</th><th>HORAS</th><th>PAGADO</th><th>ACCIÓN</th></tr></thead>";
$mensaje .= "<tbody>";

// muestra solo los que coinciden con el id_level... sino muestra todos los registros...
while($fila = mysqli_fetch_assoc($resultado)){
        $mensaje .= "<tr>";
        // Datos de la Matrícula
        $mensaje .= "<td>" . $fila['id_enroll'] . "</td>";
        $mensaje .= "<td>" . htmlspecialchars($fila['student_name']) . "</td>";
        $mensaje .= "<td>" . htmlspecialchars($fila['teacher_name']) . "</td>";
        $mensaje .= "<td>" . htmlspecialchars($fila['language_name']) . "</td>";
        $mensaje .= "<td>" . htmlspecialchars($fila['level_name']) . "</td>";
        $mensaje .= "<td>" . $fila['init_date'] . "</td>";
        $mensaje .= "<td>" . $fila['hours'] . "</td>";
        
        // Columna 'Pagado' con badge
        $badge_class = ($fila['payment'] == 1) ? 'text-bg-success' : 'text-bg-danger';
        $pago_texto = ($fila['payment'] == 1) ? 'Sí' : 'No';
        $mensaje .= "<td><span class='badge $badge_class'>$pago_texto</span></td>";

                // Botón de EDITAR 
        $mensaje .= "<td><form class='d-inline me-1' action='modificar_enrollment.php' method='post'>";
        $mensaje .= "<input type='hidden' name='enrollment_data' value='" . htmlspecialchars(json_encode($fila),ENT_QUOTES) . "' />";
        $mensaje .= "<button name='Editar' class='btn btn-primary btn-sm'><i class='bi bi-pencil-square'></i></button></form>";



        $mensaje .= "</td></tr>";
    
}

// Cerrar tabla
$mensaje .= "</tbody></table>";
$mensaje .= "</div>"; 
$mensaje .= "</div>";
$mensaje .= "</div>";

//insertamos nuestro header
include_once("header.html");

// Mostrar mensaje calculado antes
   echo $mensaje; // Mostrar mensaje o la tabla generada


// Incluimos el pie de página (footer.html)
include_once("footer.html");

