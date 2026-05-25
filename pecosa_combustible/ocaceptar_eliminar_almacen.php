<body bgcolor="#C4E1FF">
<?php
//eSTABLECE LA CONEXION AL SERVIDOR
//mysql_connecte(servidor,usuario,contraseña)
include("conexion.php");
$codigo=$_POST['cod'];
$nomape=$_POST['nom'];
$direccion=$_POST['direccion'];
//selecciona la base de datos
//mysql_select_db("bdpersonal", $conexion);
//asigna a la variable $queEmp la instruccion SQL
//para eliminar 
$queEmp="delete from almacen where codigo_almacen='$codigo'";
//$queEmp="update medico  set estado='0' where codigo_med='$codigo'";
//mysql_query ejecuta la instruccion SQL y die muestra un mensaje de error
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
//Asigna el total de registros a la variable $totEmp
//$totEmp=mysql_num_rows($resEmp);
//echo"Los datos fueron Eliminados con exito<br>";
//echo"<a href=\"almacen.php\">Retornar</a>";
 echo"<script type=\"text/javascript\">alert('Los Datos Fueron Eliminados con Exito'); window.location='almacen.php';</script>";  
/*if ($totEmp>0){
//Hace un recorrido de $resEmp y muestra los registros
	while($rowEmp = mysql_fetch_assoc($resEmp)){
	
	echo"<strong>Código==>".$rowEmp['codigo']."</strong><br>";
	echo"Nombre:".$rowEmp['nombres']."<br>";
	echo"Dirección:".$rowEmp['direccion']."<br>";
	echo"Telefono:".$rowEmp['telefono']."<br><br>";
	}
}
*/
?>
