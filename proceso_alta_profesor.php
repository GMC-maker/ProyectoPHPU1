<?php 
// nos conectamos a la base de datos
require_once("funcionesBD.php");
$conexion = obtenerConexion();

$name = $_POST['name'];
$surname = $_POST['surname'];
$email = $_POST['email'];
$tel = $_POST['tel'];
$salary = $_POST['salary'];
$registered_date = $_POST['registered_date'];
$native = isset($_POST['native']) ? 1 : 0;
$id_language = $_POST['id_language'];

//el checkbox es booleano 1 o 0
$native = isset($_POST['native']) ? 1 : 0;

$sql = "INSERT INTO teacher 
        (name, surname, email, tel, salary, registered_date, native, id_language)
        VALUES (
            '$name',
            '$surname',
            '$email',
            '$tel',
            $salary,
            '$registered_date',
            $native,
            '$id_language'
        );";


$resultado = mysqli_query($conexion,$sql);

if (mysqli_errno($conexion) != 0) {
    $numerror = mysqli_errno($conexion);
    $descrerror = mysqli_error($conexion);
    $mensaje =  "<h2 class='text-center mt-5'>Se ha producido un error número $numerror: $descrerror </h2><p class='text-center'>Consulta SQL: $sql</p>";
} else {
    $mensaje =  "<h2 class='text-center mt-5'>Profesor registrado exitosamente.</h2>";
}

header("refresh:10;url=index.php");

include_once("header.html");
?>

<div class="container">
    <?php echo $mensaje; ?>
</div>


<?php
include_once("footer.html");
// Cerrar conexión
mysqli_close($conexion);

