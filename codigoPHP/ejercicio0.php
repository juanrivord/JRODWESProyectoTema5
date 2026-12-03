<?php
/**
 * Ejercicio 00 (Tema 5) - Variables superglobales y phpinfo().
 *
 * Muestra el contenido de todas las variables superglobales recorriendo $GLOBALS
 * con print_r y a continuacion la informacion de phpinfo().
 *
 * @author Juan Rivera Ordóñez
 * @since 10/11/2026
 * @version Última revisión: 03/12/2026
 */
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ejercicio 0</title>
        <link rel="stylesheet" href="../webroot/css/style.css">
        <style>
            .azul{
                color:blue;
            }
            .rojo{
                color:red;
            }
        </style>
    </head>
    <body>
        <header id="inicio">
                <img src="../webroot/images/logo.png" alt="Logo de I.E.S. Los Sauces" class="logo">
            <h1>TEMA 5: Desarrollo de aplicaciones web</h1>
        </header>

        <?php
        require_once '../core/231018libreriaValidacion.php'; // Libreria de validacion de formularios
        require_once '../config/configDBPDO.php'; // Constantes de conexion a la base de datos

        echo "<a href='../indexProyectoTema5.php'>⬅ Volver al inicio</a><br><br>";

        echo("Variables superglobales con print_r");

            // Recorrido de $GLOBALS: $nombre es el nombre de la variable y $contenido su valor
            foreach ($GLOBALS as $nombre => $contenido) {
                echo "<h2>$nombre</h2>";
                echo "<pre>";
                print_r($contenido);
                echo "</pre>";
                echo "<hr>";
            }

        // Informacion de la configuracion de PHP en el servidor
        phpinfo();


        ?>

        <footer>
            <address>
                <p>&copy; 2025-2026 <span><a href="../indexProyectoTema5.php">Juan Rivera Ordoñez</a></span>- I.E.S. Los Sauces</p>
                <a href="https://github.com/juanrivord/JRODWESProyectoTema5"><img src="../webroot/images/github.png" alt="Imagen de github"></a>
                <a href="../indexProyectoTema5.php"><img src="../webroot/images/casita.png" alt="Imagen de una casita"></a>
            </address>
        </footer>
    </body>
</html>