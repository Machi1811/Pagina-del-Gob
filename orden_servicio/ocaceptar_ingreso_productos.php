<body bgcolor="#C4E1FF">

<?php
//ESTABLECE LA CONEXION AL SERVIDOR
//mysql_connecte(servidor,usuario,contraseña)
include("../conexion.php");
$producto=$_POST['nom'];
$queEmp="select * from servicios where nombre_servicio='$servicio'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
$enlace=mysql_num_rows($resEmp);
if ($enlace==0)
  {
			$codigo=strtoupper($_POST['cod']);
			$servicio=utf8_decode(strtoupper($_POST['nom']));
			$medida=utf8_decode(strtoupper($_POST['medida']));
			$partida=utf8_decode(strtoupper($_POST['partida']));
			$ctagasto=utf8_decode(strtoupper($_POST['ctagasto']));
	
			
			//selecciona la base de datos
			
			//asigna a la variable $queEmp la instruccion SQL
			$queEmp="insert into servicios values('$codigo','$servicio','$medida','$partida','$ctagasto')";
			//mysql_query ejecuta la instruccion SQL y die muestra un mensaje de error
			$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
			//Asigna el total de registros a la variable $totEmp
			//$totEmp=mysql_num_rows($resEmp);
			/*echo "Los datos fueron guardados con exito<br>";*/
			echo"<script type=\"text/javascript\">alert('Los Datos Fueron Guardados con Exito');           window.location='ver_articulos.php';</script>";  

			/*echo"<a href=\"ingreso_almacen.php\">Retornar</a>";*/

	}
	else
	{
	?>
	
	  <script language="javascript">
	   alert("El Producto ya ha sido registrado");
	   window.location='ocingreso_productos.php';
	   </script>
	   <?php
	   /*echo"<a href=\"ingreso_almacen.php\">Retornar</a>";*/
	   }
	   //else
	   ?>
	  