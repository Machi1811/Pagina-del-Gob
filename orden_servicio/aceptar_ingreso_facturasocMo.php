<body bgcolor="#C4E1FF">
<?php
//ESTABLECE LA CONEXION AL SERVIDOR
//mysql_connecte(servidor,usuario,contraseña)
include("../conexion.php");
$norden=$_POST['norden'];
$ano=$_POST['ano'];

$codigo=utf8_decode(strtoupper($_POST['cod']));
$queEmp="select * from facturas where norden='$norden' AND ano_orden='$ano' AND nrecibo='$nrecibo' AND serie='$serie'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
$enlace=mysql_num_rows($resEmp);

if ($enlace==0)
  {
			$id=utf8_decode(strtoupper($_POST['id']));
			$ano=utf8_decode(strtoupper($_POST['ano']));
			$norden=utf8_decode(strtoupper($_POST['norden']));
			$tipodoc=utf8_decode(strtoupper($_POST['documento']));		
			$serie=utf8_decode(strtoupper($_POST['serie']));
			$nrecibo=utf8_decode(strtoupper($_POST['nrecibo']));
			$fechaemision=utf8_decode(strtoupper($_POST['fechaemision']));
		    $importe=utf8_decode($_POST['importe']);
			$proveedor=utf8_decode(strtoupper($_POST['proveedor']));
			$nombredoc=utf8_decode(strtoupper($_POST['documento']));
     $docu='02';
	 $estado='1';
			
			//selecciona la base de datos
			
			//asigna a la variable $queEmp la instruccion SQL
			$queEmp="insert into facturas values('$id','$docu','$norden','$ano','$proveedor','$tipodoc','$nombredoc','$serie','$nrecibo','$fechaemision','$importe','$estado')";
			//mysql_query ejecuta la instruccion SQL y die muestra un mensaje de error
			$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
			//Asigna el total de registros a la variable $totEmp
			//$totEmp=mysql_num_rows($resEmp);
			/*echo "Los datos fueron guardados con exito<br>";*/
//			echo"<script type=\"text/javascript\">alert('Los Datos Fueron Guardados con Exito');           window.location='ingreso_facturasoc.php';
?>			
	  <script language="javascript">			
	   var norden="<? echo $norden;?>";
	   var ano="<? echo $ano;?>"; 
		alert('Los Datos Fueron Guardados con Exito');
		window.location="ver_facturasMo.php?norden="+norden+"&ano="+ano+"";

		</script>
<?php
			

	}
	else
	{
	?>
	
	  <script language="javascript">
		   var norden="<? echo $norden;?>";
		   var ano="<? echo $ano;?>"; 
		   alert("El Documento ya ha sido registrado");
		   window.location="ingreso_facturasocMo.php?norden="+norden+"&ano="+ano+"";
	   </script>
	   <?php
	   /*echo"<a href=\"ingreso_almacen.php\">Retornar</a>";*/
	   }
	   //else
	   ?>
	  