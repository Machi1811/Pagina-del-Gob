<?php
require_once dirname(__DIR__) . '/mysql_compat.php';
$servidor  = "localhost";
$user      = "root";
$password  = "";
$basedatos = "dbabaste";
$conexion = mysql_connect($servidor, $user, $password);
if (!$conexion) die("Error: No se pudo conectar con la base de datos.");
mysql_select_db($basedatos, $conexion);
mysql_set_charset('utf8', $conexion);
?>
