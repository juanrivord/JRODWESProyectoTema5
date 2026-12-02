<?php
/*
 * Juan Rivera Ordoñez
 * Archivo de configuración de acceso a la base de datos MariaDB.
 * Permite alternar fácilmente entre el entorno de Casa y Clase.
 */

if (date_default_timezone_get()!="Europe/Madrid") date_default_timezone_set("Europe/Madrid");

// CONF EXPLOTACION

define('HOST', "mysql:host=localhost;dbname=DBJRODWESProyectoTema5");
define('USER', "userJRODWESProyectoTema5");
define('PASSWORD', "7E9kse*Lnx#s0Ajh!u!");

// CONF CLASE

// define('HOST', "mysql:host=daw200.local.ieslossauces.es;dbname=DBJRODWESProyectoTema5");
// define('SERVER', "daw200.local.ieslossauces.es");
// define('USER', "userJRODWESProyectoTema5");
// define('PASSWORD', "paso");

// CONF MAQUINA

// define('HOST', "mysql:host=10.199.8.97;dbname=DBJRODWESProyectoTema5");
// define('SERVER', "10.199.8.97");
// define('USER', "adminsql");
// define('PASSWORD', "paso");

// CONF CASA

// define('HOST', "mysql:host=192.168.1.108;dbname=DBJRODWESProyectoTema4");
// define('SERVER', "192.168.1.108");
// define('USER', "adminsql");
// define('PASSWORD', "paso");

?>