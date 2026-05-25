
<?php
include ("conexion.php");
include ("encripta.php");
// vemos si el usuario y contraseña es valido
$usuario = $_POST['usuario'];
$clave = sha1($_POST['clave']);
$nombres=$_POST['nombres'];
$apellidos=$_POST['apellidos'];
$email=$_POST['email'];
$oficina=$_POST['oficina'];
$nivel=$_POST['cboNivel'];
date_default_timezone_set('America/Lima');
// instruccion que graba los datos de la tabla
$sql = "insert into usuarios (usuario,clave,nombres,apellidos,correo,oficina,nivel,fecha,verificado) values('$usuario','$clave','$nombres','$apellidos','$email','$oficina','$nivel','".date("Y-m-d")."',false)";
//asigna a la variable roswu el resultado de la instruccion de mysql
$rowsu = mysql_query ($sql,$conexion);
//asigna a la variable nr la cantidad de registros
?>
