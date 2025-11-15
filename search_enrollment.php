<?php 
require_once("funcionesBD.php");

// --- 1. PROCESAMIENTO DE LA BÚSQUEDA ---


$search_term = ''; // El texto a buscar
$mensaje_resultados = ''; // El HTML de la tabla de resultados

// Comprobamos si el formulario se ha enviado (si existe el parámetro 'search')
if (isset($_GET['search'])) {
    // Obtenemos el término de búsqueda y limpiamos espacios al inicio/final
    $search_term = trim($_GET['search']);

    // Solo ejecutamos la búsqueda si el término no está vacío
    if (!empty($search_term)) {
        
        $conexion = obtenerConexion();

        
        // Agregamos los '%' para la consulta LIKE.
        $safe_search_term = "%" . mysqli_real_escape_string($conexion, $search_term) . "%";

        // --- 2. CONSULTA SQL CON LIKE ---
        // Usamos la consulta de 'list_enrollments.php' pero añadimos el WHERE
        // para buscar en el nombre CONCATENADO del profesor.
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
            WHERE 
                /* Buscamos en el nombre completo del profesor */
                CONCAT(t.name, ' ', t.surname) LIKE '$safe_search_term'
            ORDER BY
                e.id_enroll DESC;
        ";
        
        $resultado = mysqli_query($conexion, $sql);

        // --- 3. CONSTRUCCIÓN DE LA TABLA DE RESULTADOS ---
        $mensaje_resultados .= "<h3 class='text-center mt-4'>Resultados para: \"" . htmlspecialchars($search_term) . "\"</h3>";
        
        $mensaje_resultados .= "<div class='container'>";
        $mensaje_resultados .= "<div class='row justify-content-center'>"; 
        $mensaje_resultados .= "<div class='col-md-12 col-lg-10'>";
        $mensaje_resultados .= "<table class='table table-striped mt-3'>";
        $mensaje_resultados .= "<thead><tr><th>ID</th><th>ESTUDIANTE</th><th>PROFESOR</th><th>IDIOMA</th><th>NIVEL</th><th>PAGADO</th><th>ACCIÓN</th></tr></thead>";
        $mensaje_resultados .= "<tbody>";

        if ($resultado && mysqli_num_rows($resultado) > 0) {
            while($fila = mysqli_fetch_assoc($resultado)){
                $mensaje_resultados .= "<tr>";
                $mensaje_resultados .= "<td>" . $fila['id_enroll'] . "</td>";
                $mensaje_resultados .= "<td>" . htmlspecialchars($fila['student_name']) . "</td>";
                
                // Resaltamos el nombre del profesor (opcional, pero útil)
                $mensaje_resultados .= "<td>" . htmlspecialchars($fila['teacher_name']) . "</td>";
                
                $mensaje_resultados .= "<td>" . htmlspecialchars($fila['language_name']) . "</td>";
                $mensaje_resultados .= "<td>" . htmlspecialchars($fila['level_name']) . "</td>";
                
                $badge_class = ($fila['payment'] == 1) ? 'text-bg-success' : 'text-bg-danger';
                $pago_texto = ($fila['payment'] == 1) ? 'Sí' : 'No';
                $mensaje_resultados .= "<td><span class='badge $badge_class'>$pago_texto</span></td>";

                // Botones de Acción
                $mensaje_resultados .= "<td><form class='d-inline me-1' action='modificar_enrollment.php' method='post'>";
                $mensaje_resultados .= "<input type='hidden' name='enrollment_data' value='" . htmlspecialchars(json_encode($fila),ENT_QUOTES) . "' />";
                $mensaje_resultados .= "<button name='Editar' class='btn btn-primary btn-sm'><i class='bi bi-pencil-square'></i></button></form>";
                
                $mensaje_resultados .= "<form class='d-inline' action='proceso_borrar_enrollment.php' method='post'>";
                $mensaje_resultados .= "<input type='hidden' name='id_enroll' value='" . $fila['id_enroll'] . "' />";
                $mensaje_resultados .= "<button name='Borrar' class='btn btn-danger btn-sm'><i class='bi bi-trash'></i></button></form>";

                $mensaje_resultados .= "</td></tr>";
            }
        } else {
            $mensaje_resultados .= "<tr><td colspan='7' class='text-center'>No se encontraron matrículas con un profesor que coincida con '" . htmlspecialchars($search_term) . "'.</td></tr>";
        }

        $mensaje_resultados .= "</tbody></table></div></div></div>";
        mysqli_close($conexion);
    }
}

// ---- INCLUIMOS EL HEADER HTML ----
include_once("header.html");
?>

<div class="container" id="formularios">
    <div class="row m-2 justify-content-center"> 
        
        <form class="form-horizontal col-lg-8" action="" method="GET">
            <fieldset>
                <legend class="mt-4">Buscar matrículas por profesor</legend>

                <div class="form-group mb-3">
                    <label class="form-label" for="search">Nombre del Profesor</label>
                    <input id="search" name="search" type="text" placeholder="Escribe parte del nombre o apellido" class="form-control"
                        
                        value="<?php echo htmlspecialchars($search_term); ?>" 
                        required>
                </div>

                <div class="form-group mt-1 mb-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Buscar
                    </button>
                </div>
            </fieldset>
        </form>

    </div>
</div>

<?php 
// Esta variable $mensaje_resultados solo tendrá contenido si se realizó una búsqueda
echo $mensaje_resultados;
?>


<?php 
// ---- INCLUIMOS EL FOOTER HTML ----
include_once("footer.html");
?>