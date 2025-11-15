<?php
require_once("funcionesBD.php");
$conexion = obtenerConexion();

// Recuperar parámetros
$id_teacher = $_POST['id_teacher'];
$name = $_POST['name'];
$surname = $_POST['surname'];
$email = $_POST['email'];
$tel = $_POST['tel'];
$payment = $_POST['payment']
$registered_date = $_POST['registered_date'];
$native = isset($_POST['native']) ? 1 : 0;
$id_language = $_POST['id_language'];
// No validamos, suponemos que la entrada de datos es correcta

// Definir update
$sql = " 
    UPDATE enrollment SET 
        name = '$name', 
        surname =  '$surname', 
        email = '$email',
        tel = $tel,
        payment = $payment,
        id_teacher = '$id_language',
    WHERE 
        id_teacher = $id_teacher ;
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