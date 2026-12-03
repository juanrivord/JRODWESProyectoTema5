<?php
/**
 * Ejercicio 01 (Tema 5) - Control de acceso con header().
 *
 * Desarrollo de un control de acceso con identificación del usuario basado en la función header().
 * El usuario y la contraseña validos estan definidos como constantes en este mismo archivo.
 *
 * @author Juan Rivera Ordóñez
 * @since 09/11/2026
 * @version Última revisión: 03/12/2026
 */
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ejercicio 1</title>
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

        define('USUARIO', 'admin'); // Usuario valido para acceder al contenido
        define('CONTRASEÑA', 'paso'); // Contraseña valida para acceder al contenido

        echo "<a href='../indexProyectoTema5.php'>⬅ Volver al inicio</a><br><br>";

        // Si el usuario o la contraseña no coinciden, pedimos las credenciales al navegador
        if ($_SERVER['PHP_AUTH_USER'] != USUARIO || $_SERVER['PHP_AUTH_PW'] != CONTRASEÑA) {
            header('WWW-Authenticate: Basic Realm="Contenido restringido"');
            header('HTTP/1.0 401 Unauthorized');
            echo "Usuario no reconocido!";
            exit;
        }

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