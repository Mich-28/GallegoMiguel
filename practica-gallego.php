<?php

/**
* Script para la práctica Extra
*
* @author Miguel Ángel Gallego Jiménez
* @version 1.0
*/

/**
 * Insertamos una base de datos y el opcionalmente el año por el que queremos filtrar
 * y nos devolverá una lista completa o filtrada por el año introducido de las peliculas
 * 
 * @param PDO $DB_pdo introducimos la conexión a la base de datos.
 * @param int $anio introducimos opcionalmente el año de las peliculas que queremos que nos muestre.
 * @return array|false nos devuelve false si hay algún error y un array con la 
 * lista de peliculas completa o filtrada por el año introducido
 * @internal Esta funcion es solo para desarrolladores
 */
function listaPeliculas(PDO $DB_pdo, int $anio = null): array|false {
    // En esta variable guardaremos el array con los resultados
    $listadoPeliculas = [];

    try {
        // si se introduce año en la consulta
        if ($anio !== null) {
            // Comprobamos que sea un número valido positivo y entero
            if (!is_numeric($anio) || $anio < 1900) {
                return $listadoPeliculas; // Si el año no es valido devuelve el array vacío
            }
            // si el valor es adecuado hacemos la seleccion
            $sqlConsulta = "SELECT id, titulo, genero, direccion, duracion, argumento, anio
                    FROM peliculas
                    WHERE anio = :anio";
            $stmt = $DB_pdo -> prepare($sqlConsulta);
            $stmt->bindParam(':anio', $anio, PDO::PARAM_INT);
        } else {
            $sqlConsulta = 'SELECT id, titulo, genero, direccion, duracion, argumento, anio
                    FROM peliculas';
            $stmt = $DB_pdo -> prepare($sqlConsulta);
        }
        // ejecutamos la consulta
        $stmt->execute();
        // guardamos los datos en la variable resultados
        $listadoPeliculas = $stmt -> fetchAll(PDO::FETCH_ASSOC);
        
    } catch (PDOException $e) {
        return false; // Esto devuelve false si hay algún error
    }    
    // esto devuelve el resultado de la consulta
    return $listadoPeliculas;
}

/**
 * Insertamos una base de datos.
 * Nos da una lista de los generos y de sus datos
 * 
 * @param PDO $DB_pdo introducimos la conexión a la base de datos
 * @return array|false nos devuelve un array con todos las filas y campos de la tabla generos o false si ocurre algún error
 */
function listaGeneros(PDO $DB_pdo): array|false {
    $listadoGeneros = [];

    try {
        // Esta es la seleccion
        $consulta = "SELECT id, nombre, descripcion
                FROM generos";
        $stmt = $DB_pdo->prepare($consulta);
        
        // ejecutamos la consulta
        $stmt->execute();
        // guardamos los datos en la variable resultados
        $listadoGeneros = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
    } catch (PDOException $e) {
        return false; // Esto devuelve false si hay algún error
    }

    // esto devuelve el resultado de la consulta
    return $listadoGeneros;
    
}
?>