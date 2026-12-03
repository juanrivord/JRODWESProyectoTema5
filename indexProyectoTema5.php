<?php
/**
 * Proyecto Tema 5 - Indice de ejercicios.
 *
 * Indice de los ejercicios del Tema 5 (Desarrollo de aplicaciones web) con enlaces
 * a los scripts de la base de datos, para ejecutar cada ejercicio y para mostrar su codigo fuente.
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
    <title>DWES. Juan Rivera Ordoñez</title>
    <link rel="stylesheet" href="./webroot/css/style.css">
    <script src="./webroot/script/script.js"></script>
</head>

<body>
    <header id="inicio">
        <img src="./webroot/images/logo.png" alt="Logo de I.E.S. Los Sauces" class="logo">
        <h1>TEMA 5: Desarrollo de aplicaciones web</h1>
    </header>
    <main>

        <table>
            <thead>
                <tr>
                    <th>Script</th>
                    <th>Código</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>CreaDBJRODWESProyectoTema5</td>
                    <td><a class="btn btn-codigo" href="mostrarcodigo/muestraCreaSQL.php">Código</a></td>
                </tr>
                <tr>
                    <td>CargaInicialDBJRODWESProyectoTema5</td>
                    <td><a class="btn btn-codigo" href="mostrarcodigo/muestraCargaSQL.php">Código</a></td>
                </tr>
                <tr>
                    <td>BorraDBJRODWESProyectoTema5</td>
                    <td><a class="btn btn-codigo" href="mostrarcodigo/muestraBorraSQL.php">Código</a></td>
                </tr>
                <tr>
                    <td>ConfigDBPDO</td>
                    <td><a class="btn btn-codigo" href="mostrarcodigo/muestraConfigDBPDO.php">Código</a></td>
                </tr>
            </tbody>
        </table>
        
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre de la práctica</th>
                    <th>Ejecutar</th>
                    <th>Código</th>
                </tr>
            </thead>
            
            <tbody>

                <tr>
                    <td>0</td>
                    <td>Mostrar el contenido de las variables superglobales y phpinfo()</td>
                    <td><a class="btn btn-ejecutar" href="./codigoPHP/ejercicio0.php">Ejecutar</a></td>
                    <td><a class="btn btn-codigo" href="./mostrarcodigo/muestraEjercicio0.php">Codigo</a></td>
                </tr>

                <tr>
                    <td>1</td>
                    <td>Desarrollo de un control de acceso con identificación del usuario basado en la función header()</td>
                    <td><a class="btn btn-ejecutar" href="./codigoPHP/ejercicio1.php">Ejecutar</a></td>
                    <td><a class="btn btn-codigo" href="./mostrarcodigo/muestraEjercicio1.php">Codigo</a></td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Desarrollo de un control de acceso con identificación del usuario basado en la función header() y 
                        en el uso de una tabla “Usuario” de la base de datos. (PDO).</td>
                    <td><a class="btn btn-ejecutar" href="./codigoPHP/ejercicio2.php">Ejecutar</a></td>
                    <td><a class="btn btn-codigo" href="./mostrarcodigo/muestraEjercicio2.php">Codigo</a></td>
                </tr>
            </tbody>
            
        </table>
        
    </main>
    <footer>
        <address>
            <p>&copy; 2025-2026 <span><a href="../index.html">Juan Rivera Ordoñez</a></span>- I.E.S. Los Sauces</p>
            <a href="https://github.com/juanrivord/JRODWESProyectoTema5"><img src="./webroot/images/github.png" alt="Imagen de github"></a>
        </address>
    </footer>
</body>
</html>
