<?php
function obtenerConexion() {
    // Establecer conexión y opciones de mysql
    // Errores mysql sin excepciones
    mysqli_report(MYSQLI_REPORT_OFF);

    // Importante, ajustar los siguientes parámetros
    $conexion = new mysqli("db", "root", "test", "db_academy","3306");
    // $conexion = mysqli_connect('db', 'root', 'test', "db_academy","3306");
    mysqli_set_charset($conexion, 'utf8');

    return $conexion;
}

/**
 * Obtiene las opciones de niveles (id_level, name) para un <select> HTML.
 * devuelve un string El HTML de las opciones (<option value='...'>...</option>).
 */
function obtenerOptionsNiveles() {
    $conexion = obtenerConexion();
    $options_level = "";
    
    $sql_level = "SELECT id_level, name FROM level ORDER BY name;";
    $resultado_level = mysqli_query($conexion, $sql_level);

    if($resultado_level){
        while ($fila = mysqli_fetch_assoc($resultado_level)) {
            
            // VALUE es el id_level, texto es el nombre del nivel.
            $options_level .= " <option value='" . $fila["id_level"] . "'>" . htmlspecialchars($fila["name"]) . "</option>";
        }
    }
    
    // Cierra la conexión si no se usa después. Si la función obtenerConexion devuelve un recurso global, 
    // se puede omitir o usar mysqli_close.
    // Para simplificar, se asume que obtenerConexion() devuelve una nueva conexión que podemos cerrar.
    mysqli_close($conexion);

    return $options_level;
}