<?php
require_once("funcionesBD.php");

$conexion = obtenerConexion();



//----------aqui la consulta sql para id_language:  
$sql_language = "SELECT id_language, name FROM language ORDER BY name;";
$resultado_language = mysqli_query($conexion, $sql_language);
$options_language = ""; //aqui se guarda el HTML de los <option>

//recorro la fila de la tabla language:
while ($fila = mysqli_fetch_assoc($resultado_language)) {
$nombre_language = $fila["name"]; // aqui asi para que solo se vea el name no concateno
//ahora se construye la etiqueta <option> y VALUE es el id_language, texto es el nombre del idioma.
$options_language .= " <option value='" . $fila["id_language"] . "'>" . htmlspecialchars($nombre_language) . "</option>";
}

mysqli_close($conexion);
// Cabecera HTML que incluye navbar

include_once("header.html");
?>

<div class="container" id="formularios">
    <h2 class="mt-4">Alta de profesor</h2>
    <div class="row justify-content-center">
        <form class="col-12 col-lg-8" action="proceso_alta_profesor.php" name="frmAltaProfe" id="frmAltaProfe" method="post">
            <fieldset>
                <legend>Datos del profesor</legend>

                <div class="mb-3">
                    <label for="name" class="form-label">Nombre Profesor</label>
                    <input class ="form-control" type="text" name="name" id="name" required>
                </div>
                <div class="mb-3">
                    <label for="surname" class="form-label">Apellido Profesor</label>
                    <input class ="form-control" type="text" name="surname" id="surname" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label ">Correo Profesor</label>
                    <input class ="form-control" type="text"  name="email" id="email" required>
                </div>

                <div class="mb-3">
                    <label for="tel" class="form-label">Contacto (tel)</label>
                    <input class ="form-control" type="text" name="tel" id="tel" required>
                </div>

                <div class="mb-3">
                    <label for="salary" class="form-label">Salario mensual</label>
                    <input class ="form-control" type="number" name="salary" id="salary" required>
                </div>

                <div class="mb-3">
                    <label for="registered_date" class="form-label">Fecha de Registro</label>
                    <input class ="form-control" type="date" class="form-control" name="registered_date" id="registered_date" required>
                </div>

                <div class="mb-3">
                    <input type="checkbox" class="form-check-input" name="native" id="native" value="1">
                    <label for="native" class="form-label">Es nativo</label>
                </div>

                <div class="mb-3">
                    <label for="id_language" class="form-label">Idioma</label>
                    <select class="form-select" name="id_language" id="id_language" required>
                        <option value="" selected disabled>-- Selecciona un Idioma --</option>
                        <?php echo $options_language; ?>
                    </select>
                </div>
                
                <div class="mb-5 text-center">
                    <button type="submit" id="btnAceptarAltaProfe" name="btnAceptarAltaProfe" class="btn btn-primary mt-4 me-2">Registrar Profesor y Pagar Serranito</button>

                    <button type="reset" class="btn btn-danger mt-4">Limpiar Formulario</button>
                </div>

            </fieldset>
        </form>
    </div>
</div>




<?php
include_once("footer.html")
?>