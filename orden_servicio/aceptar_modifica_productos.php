<body bgcolor="#C4E1FF">
<?php
//eSTABLECE LA CONEXION AL SERVIDOR
//mysql_connecte(servidor,usuario,contraseña)
include("../conexion.php");

			$codigo=strtoupper($_POST['cod']);
			$servicio=utf8_decode(strtoupper($_POST['nom']));
			$medida=utf8_decode(strtoupper($_POST['medida']));
			$partida=utf8_decode(strtoupper($_POST['partida']));
			$ctagasto=utf8_decode(strtoupper($_POST['ctagasto']));
;

//selecciona la base de datos
//mysql_select_db("bdabaste", $conexion);
//asigna a la variable $queEmp la instruccion SQL
$queEmp="update servicios set nombre_servicio='$servicio', medida_servicio='$medida', partida_servicio='$partida',  ctagasto_servicio='$ctagasto' where codigo_servicio='$codigo'";

//mysql_query ejecuta la instruccion SQL y die muestra un mensaje de error
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
//Asigna el total de registros a la variable $totEmp
//$totEmp=mysql_num_rows($resEmp);
//echo"Los datos fueron actualizados con exito<br>";
//echo"<a href=\"almacen.php\">Retornar</a>";
 echo"<script type=\"text/javascript\">alert('Los Datos Fueron Actualizados con Exito'); window.location='ver_articulos.php';</script>";  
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
