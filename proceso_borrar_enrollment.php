<?php
require_once("funcionesBD.php");
$conexion = obtenerConexion();

// Recuperar parámetros
$id_enroll = $_POST['id_enroll'];

// No validamos, suponemos que la entrada de datos es correcta

// Definir delete
$sql = "DELETE FROM enrollment WHERE id_enroll = $id_enroll;";

// Ejecutar consulta
$resultado = mysqli_query($conexion, $sql);

// Verificar si hay error y almacenar mensaje
if (mysqli_errno($conexion) != 0) {
    $numerror = mysqli_errno($conexion);
    $descrerror = mysqli_error($conexion);
    $mensaje =  "<h2 class='text-center mt-5'>Se ha producido un error numero $numerror que corresponde a: $descrerror </h2>";
} else {
    $mensaje =  "<h2 class='text-center mt-5'>Matricula con id $id_enroll eliminada</h2>"; 
}

// Redireccionar tras 10 segundos al index.
// Siempre debe ir antes de DOCTYPE
header("refresh:10;url=index.php");

include_once("header.html");

// Mostrar mensaje calculado antes
echo $mensaje;

include_once("footer.html");
?>