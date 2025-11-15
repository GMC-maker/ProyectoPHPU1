<?php
require_once("funcionesBD.php");
$conexion = obtenerConexion();

// Recuperar parámetros
$id_enroll = $_POST['id_enroll'];
$id_student= $_POST['id_student'];
$id_teacher = $_POST['id_teacher']; // name="idTeacher"
$id_language = $_POST['id_language']; // name="idLanguage"
$id_level = $_POST['id_level']; // name="idLevel"
$init_date = $_POST['init_date']; // name="init_date"
$hours = $_POST['hours']; // name="hours"

//---es boolean, en un checkbox solo existe si esta marcado. 
$payment = isset($_POST['payment']) ? 1 : 0;
// No validamos, suponemos que la entrada de datos es correcta

// Definir update
$sql = " 
    UPDATE enrollment SET
        id_student = '$id_student', 
        id_teacher = '$id_teacher', 
        id_language = '$id_language', 
        id_level =  '$id_level', 
        init_date = '$init_date', /*<--es una fecha va entre comillas como un str*/
        hours = $hours,
        payment = $payment 
    WHERE 
        id_enroll = $id_enroll ;
    ";

// Ejecutar consulta
$resultado = mysqli_query($conexion, $sql);

// Verificar si hay error y almacenar mensaje
if (mysqli_errno($conexion) != 0) {
    $numerror = mysqli_errno($conexion);
    $descrerror = mysqli_error($conexion);
    $mensaje =  "<h2 class='text-center mt-5'>Se ha producido un error numero $numerror que corresponde a: $descrerror </h2>";
} else {
    $mensaje =  "<h2 class='text-center mt-5'>Registro Actualizado</h2>";
}
// Redireccionar tras 5 segundos al index.
// Siempre debe ir antes de DOCTYPE
header("refresh:10;url=index.php");

// Aquí empieza la página
include_once("header.html");

// Mostrar mensaje calculado antes
echo $mensaje;
include_once("footer.html");
?>

