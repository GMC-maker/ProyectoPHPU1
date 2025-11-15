<?php
require_once("funcionesBD.php");
$conexion = obtenerConexion();

//recupero los option levels...solo para este formulario...
$sql_level = "SELECT id_level, name FROM level ORDER BY id_level;";
$resultado_level = mysqli_query($conexion, $sql_level);
//aqui guarda la opcion...en formato string...
$options_level = "";

while ($fila = mysqli_fetch_assoc($resultado_level)) {
    $options_level .= " <option " . $selected . " value='" . $fila["id_level"] . "'>" . $fila["name"] . "</option>";
}

//cabecera html
include_once("header.html");
?>


<!--creo el formulario-->
<div class="container" id="formularios">
    <div class="row m-2"> <!--aqui lo envia a filtar-->
        <form class="form-horizontal" action="filtrar_enrollment_by_level.php" method="GET">
            <fieldset>

                <!-- Form Name -->
                <legend>Filtrar registros por nivel </legend>

                <!-- Select Nivel -->
                <div class="form-group mb-3">
                    <label class="form-label" for="id_level">Seleccion un nivel</label>
                    <select id="id_level" name="id_level" class="form-control" required>
                        <?php echo $options_level; ?>
                    </select>
                </div>

                <!-- Button -->
                <div class="form-group mt-1 mb-3">
                    <label class="col-xs-4 control-label" for="btnAceptarBuscarPorNivel"></label>
                    <div class="col-xs-4">
                        <input type="submit" id="btnAceptarBuscarPorNivel" name="btnAceptarBuscarPorNivel" class="btn btn-primary" value="Aceptar" />
                    </div>
                </div>
            </fieldset>
        </form>

    </div>
</div>

<!-- aqui debe ir un footer-->
<?php include_once("footer.html");?>