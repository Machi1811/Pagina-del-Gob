<body bgcolor="#C4E1FF">
<?php
//eSTABLECE LA CONEXION AL SERVIDOR
//mysql_connecte(servidor,usuario,contraseña)
include("../conexion.php");

			$codigo=strtoupper($_POST['cod']);
			$proveedor=utf8_decode(strtoupper($_POST['nom']));
			$direccion=utf8_decode(strtoupper($_POST['direccion']));
			$persona=utf8_decode(strtoupper($_POST['tipo']));
			$registro=utf8_decode(strtoupper($_POST['registro']));
			$rubro=utf8_decode(strtoupper($_POST['rubro']));
			$telefono=utf8_decode(strtoupper($_POST['telefono']));
			$fax=utf8_decode(strtoupper($_POST['fax']));
			$celular=utf8_decode(strtoupper($_POST['celular']));
			$rpm=utf8_decode(strtoupper($_POST['rpm']));
			$representante=utf8_decode(strtoupper($_POST['representante']));
			$dni=utf8_decode(strtoupper($_POST['dni']));



//selecciona la base de datos
//mysql_select_db("bdabaste", $conexion);
//asigna a la variable $queEmp la instruccion SQL
$queEmp="update proveedores set nombre_provee='$proveedor', direccion_provee='$direccion', persona_provee='$persona', telefono_provee='$telefono', fax_provee='$fax',celular_provee='$celular',rpm_provee='$rpm', representante='$representante', dni='$dni',rubro='$rubro',registro='$registro' where ruc_provee='$codigo'";

//mysql_query ejecuta la instruccion SQL y die muestra un mensaje de error
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
//Asigna el total de registros a la variable $totEmp
//$totEmp=mysql_num_rows($resEmp);
//echo"Los datos fueron actualizados con exito<br>";
//echo"<a href=\"almacen.php\">Retornar</a>";
 echo"<script type=\"text/javascript\">alert('Los Datos Fueron Actualizados con Exito'); window.location='frame_proveedores.php';</script>";  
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
