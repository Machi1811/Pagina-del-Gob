<body bgcolor="#C4E1FF">

<?php
//ESTABLECE LA CONEXION AL SERVIDOR
//mysql_connecte(servidor,usuario,contraseña)
include("../conexion.php");
$almacen=$_POST['nom'];
$queEmp="select * from almacen where nombre_almacen='$almacen'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
$enlace=mysql_num_rows($resEmp);
if ($enlace==0)
  {
			$codigo=utf8_decode(strtoupper($_POST['cod']));
			$almacen=utf8_decode(strtoupper($_POST['nom']));
			$direccion=utf8_decode(strtoupper($_POST['direccion']));
			
			//selecciona la base de datos
			
			//asigna a la variable $queEmp la instruccion SQL
			$queEmp="insert into almacen values('$codigo','$almacen','$direccion')";
			//mysql_query ejecuta la instruccion SQL y die muestra un mensaje de error
			$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
			//Asigna el total de registros a la variable $totEmp
			//$totEmp=mysql_num_rows($resEmp);
			/*echo "Los datos fueron guardados con exito<br>";*/
			echo"<script type=\"text/javascript\">alert('Los Datos Fueron Guardados con Exito');           window.location='frame_almacen.php';</script>";  

			/*echo"<a href=\"ingreso_almacen.php\">Retornar</a>";*/

	}
	else
	{
	?>
	
	  <script language="javascript">
	   alert("El Almacen ya ha sido registrado");
	   window.location='ocingreso_almacen.php';
	   </script>
	   <?php
	   /*echo"<a href=\"ingreso_almacen.php\">Retornar</a>";*/
	   }
	   //else
	   ?>
	  