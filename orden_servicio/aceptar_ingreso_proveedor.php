<body bgcolor="#C4E1FF">

<?php
//ESTABLECE LA CONEXION AL SERVIDOR
//mysql_connecte(servidor,usuario,contraseña)
include("../enlaces/conexion.php");
$proveedor=$_POST['nom'];
$queEmp="select * from proveedores where nombre_provee='$proveedor'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
$enlace=mysql_num_rows($resEmp);
if ($enlace==0)
  {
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
			
			//asigna a la variable $queEmp la instruccion SQL
			$queEmp="insert into proveedores values('$codigo','$proveedor','$direccion','$persona','$telefono','$fax','$celular','$rpm','$representante','$dni','$rubro','$registro')";
			//mysql_query ejecuta la instruccion SQL y die muestra un mensaje de error
			$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
			//Asigna el total de registros a la variable $totEmp
			//$totEmp=mysql_num_rows($resEmp);
			/*echo "Los datos fueron guardados con exito<br>";*/
			echo"<script type=\"text/javascript\">alert('Los Datos Fueron Guardados con Exito');           window.location='ocingreso_proveedor.php';</script>";  

			/*echo"<a href=\"ingreso_almacen.php\">Retornar</a>";*/

	}
	else
	{
	?>
	
	  <script language="javascript">
	   alert("El Proveedor ya ha sido registrado");
	   window.location='ocingreso_proveedor.php';
	   </script>
	   <?php
	   /*echo"<a href=\"ingreso_almacen.php\">Retornar</a>";*/
	   }
	   //else
	   ?>
	  