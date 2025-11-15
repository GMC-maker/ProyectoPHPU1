<?php 
// me conecto
require_once("funcionesBD.php");
$conexion = obtenerConexion();

//Recuperamos los parametros de matricula/btn submit

$id_student= $_POST['id_student'];
$id_teacher = $_POST['id_teacher']; // name="idTeacher"
$id_language = $_POST['id_language']; // name="idLanguage"
$id_level = $_POST['id_level']; // name="idLevel"
$init_date = $_POST['init_date']; // name="init_date"
$hours = $_POST['hours']; // name="hours"

//el checkbox es booleano 1 o 0
$payment = isset($_POST['payment']) ? 1 : 0;

//hacer el insert en la tabla
$sql = "INSERT INTO enrollment (id_student, id_teacher, id_language, id_level, init_date, hours, payment) 
        VALUES (
            $id_student, 
            $id_teacher, 
            $id_language, 
            $id_level, 
            '$init_date', 
            $hours, 
            $payment
        );";

//ejecuto el codigo sql:
$resultado = mysqli_query($conexion,$sql);

//verifico si hay error y el mensaje
if (mysqli_errno($conexion) != 0) {
    $numerror = mysqli_errno($conexion);
    $descrerror = mysqli_error($conexion);
    $mensaje =  "<h2 class='text-center mt-5'>Se ha producido un error número $numerror: $descrerror </h2><p class='text-center'>Consulta SQL: $sql</p>";
} else {
    $mensaje =  "<h2 class='text-center mt-5'>Matrícula registrada con éxito.</h2>";
}

//Redireccionar al index? despues de un tiempo
header("refresh:5;url=index.php");

//Aqui empieza la pagina
include_once("header.html");
?>

<div class="container">
    <?php echo $mensaje; ?>
</div>


<?php
include_once("footer.html");
// Cerrar conexión
mysqli_close($conexion);
