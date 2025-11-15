<?php 
require_once("funcionesBD.php");

$conexion = obtenerConexion();

$sql = "
        SELECT
            id_teacher,
            id_language,
            name,
            surname,
            mail,
            tel,
            registered_date,
            salary
        FROM
            teacher
";
//ejecutar la consulta 
$resultado = mysqli_query($conexion, $sql);

//montamos la tabla
$mensaje .= "<h2 class='text-center mt-3 mb-4'>Listado de Profesores</h2>";
$mensaje .= "<div class='container'>";
$mensaje .= "<div class='row justify-content-center'>"; 
$mensaje .= "<div class='col-md-12 col-lg-10'>";
$mensaje .= "<table class='table table-striped mt-3'>";
$mensaje .= "<thead><tr><th>ID</th><th>Idioma</th><th>Nombre</th><th>Apellido</th><th>Correo</th><th>Telefono</th><th>Fecha inicio</th><th>Salario</th></tr></thead>";
$mensaje .= "<tbody>";


//Recorremos las filas mientras $fila != null
//el bucle while($fila = mysqli_fetch_assoc($resultado))
while($fila = mysqli_fetch_assoc($resultado)){
        $mensaje .= "<tr>";
        $mensaje .= "<td>" . $fila['id_teacher'] . "</td>";
        $mensaje .= "<td>" . htmlspecialchars($fila['name']) . "</td>";
        $mensaje .= "<td>" . htmlspecialchars($fila['surname']) . "</td>";
        $mensaje .= "<td>" . htmlspecialchars($fila['mail']) . "</td>";
        $mensaje .= "<td>" . $fila['tel'] . "</td>";
        $mensaje .= "<td>" . $fila['registered_date'] . "</td>";
        $mensaje .= "<td>" . $fila['salary'] . "</td>";
        

        // Botón de EDITAR 
        $mensaje .= "<td><form class='d-inline me-1' action='modificar_teacher.php' method='post'>";
        $mensaje .= "<input type='hidden' name='teacher_data' value='" . htmlspecialchars(json_encode($fila),ENT_QUOTES) . "' />";
        $mensaje .= "<button name='Editar' class='btn btn-primary btn-sm'><i class='bi bi-pencil-square'></i></button></form>";

        // Botón de BORRAR
        $mensaje .= "<form class='d-inline' action='proceso_borrar_teacher.php' method='post'>";
        $mensaje .= "<input type='hidden' name='id_teacher' value='" . $fila['id_teacher'] . "' />";
        $mensaje .= "<button name='Borrar' class='btn btn-danger btn-sm'><i class='bi bi-trash'></i></button></form>";

        $mensaje .= "</td></tr>";

}

        //cerrar tabla y cerrar los divs para centrar la tabla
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
