<?php
/**
 * Proyecto Tema 5 - Configuracion de acceso a la base de datos.
 *
 * Archivo de configuración de acceso a la base de datos MariaDB.
 * Permite alternar fácilmente entre el entorno de Clase, Maquina y Casa
 * comentando y descomentando el bloque de constantes correspondiente.
 *
 * @author Juan Rivera Ordóñez
 * @since 09/11/2026
 * @version Última revisión: 03/12/2026
 */

// Zona horaria de la aplicacion: si no es la de Madrid, la establecemos
if (date_default_timezone_get()!="Europe/Madrid") date_default_timezone_set("Europe/Madrid");

// ------------------------------------------------------------------
// CONSTANTES DE CONEXION
// DBNAME   -> nombre de la base de datos
// PASSWORD -> contraseña del usuario de la base de datos
// HOST     -> DSN de PDO (servidor y nombre de la base de datos)
// SERVER   -> direccion del servidor de base de datos
// USER     -> usuario de la base de datos
// ------------------------------------------------------------------

define('DBNAME', "DBJRODWESProyectoTema5");
define('PASSWORD', "paso");


// CONF CLASE

// define('HOST', "mysql:host=daw200.local.ieslossauces.es;dbname=DBJRODWESProyectoTema5");
// define('SERVER', "daw200.local.ieslossauces.es");
// define('USER', "userJRODWESProyectoTema5");

// CONF MAQUINA
define('HOST', "mysql:host=10.199.8.97;dbname=DBJRODWESProyectoTema5");
define('SERVER', "10.199.8.97");
define('USER', "adminsql");

// CONF CASA

// define('HOST', "mysql:host=192.168.1.108;dbname=DBJRODWESProyectoTema4");
// define('SERVER', "192.168.1.108");
// define('USER', "adminsql");

?>