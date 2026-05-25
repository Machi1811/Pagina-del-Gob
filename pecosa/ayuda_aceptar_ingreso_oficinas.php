<body bgcolor="#C4E1FF">

<?php
//ESTABLECE LA CONEXION AL SERVIDOR
//mysql_connecte(servidor,usuario,contraseña)
include("../conexion.php");
$oficina=$_POST['nom'];
$queEmp="select * from oficinas where nombre_oficina='$oficina'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
$enlace=mysql_num_rows($resEmp);
if ($enlace==0)
  {
			$codigo=strtoupper($_POST['cod']);
			$oficina=strtoupper($_POST['nom']);
			$responsable=strtoupper($_POST['responsable']);
			
			//selecciona la base de datos
			
			//asigna a la variable $queEmp la instruccion SQL
			$queEmp="insert into oficinas values('$codigo','$oficina','$responsable')";
			//mysql_query ejecuta la instruccion SQL y die muestra un mensaje de error
			$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
			//Asigna el total de registros a la variable $totEmp
			//$totEmp=mysql_num_rows($resEmp);
			/*echo "Los datos fueron guardados con exito<br>";*/
			echo"<script type=\"text/javascript\">alert('Los Datos Fueron Guardados con Exito');           window.location='ayuda_oficinas.php';</script>";  

			/*echo"<a href=\"ingreso_almacen.php\">Retornar</a>";*/

	}
	else
	{
	?>
	
	  <script language="javascript">
	   alert("La Oficina ya ha sido registrado");
	   window.location='ayuda_oficinas.php';
	   </script>
	   <?php
	   /*echo"<a href=\"ingreso_almacen.php\">Retornar</a>";*/
	   }
	   //else
	   ?>
	  