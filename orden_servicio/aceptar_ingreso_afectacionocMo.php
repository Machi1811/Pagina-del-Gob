<body bgcolor="#C4E1FF">
<?php
//ESTABLECE LA CONEXION AL SERVIDOR
//mysql_connecte(servidor,usuario,contraseña)
include("../conexion.php");
$norden=$_POST['norden'];
$ano=$_POST['ano'];
$meta=utf8_decode(strtoupper($_POST['meta']));		
$monto=$_POST['monto'];
$fuente=utf8_decode(strtoupper($_POST['fuente']));
$partida=utf8_decode(strtoupper($_POST['partida']));
$queEmp="select * from afecta where norden='$norden' AND ano_orden='$ano' AND nombremeta='$meta' AND nombrefuente='$fuente' AND nombrepartida='$partida' AND monto='$monto'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
$enlace=mysql_num_rows($resEmp);

if ($enlace==0)
  {
			$id=utf8_decode(strtoupper($_POST['id']));
			$ano=utf8_decode(strtoupper($_POST['ano']));
			$norden=utf8_decode(strtoupper($_POST['norden']));
			$meta=utf8_decode(strtoupper($_POST['meta']));		
			$nombremeta=utf8_decode(strtoupper($_POST['meta']));
			$fuente=utf8_decode(strtoupper($_POST['fuente']));
			$nombrefuente=utf8_decode(strtoupper($_POST['fuente']));
			$partida=utf8_decode(strtoupper($_POST['partida']));
			$nombrepartida=utf8_decode(strtoupper($_POST['partida']));		
		    $monto=utf8_decode($_POST['monto']);
     $docu='02';
	 $estado='1';
			
			//selecciona la base de datos
			
			//asigna a la variable $queEmp la instruccion SQL
			$queEmp="insert into afecta values('$id','$docu','$norden','$ano','$meta','$nombremeta','$fuente','$nombrefuente','$partida','$nombrepartida','$monto','$estado')";
			//mysql_query ejecuta la instruccion SQL y die muestra un mensaje de error
			$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
			//Asigna el total de registros a la variable $totEmp
			//$totEmp=mysql_num_rows($resEmp);		
			/*echo "Los datos fueron guardados con exito<br>";*/
?>			
	  <script language="javascript">			
	   var norden="<? echo $norden;?>";
	   var ano="<? echo $ano;?>"; 
		alert('Los Datos Fueron Guardados con Exito');
		window.location="afectacionocMo.php?norden="+norden+"&ano="+ano+"";

		</script>
<?php
	}
	else
	{
	?>
	
	  <script language="javascript">
	   var norden="<? echo $norden;?>";
	   var ano="<? echo $ano;?>";

	   alert("La Afectacion ya ha sido registrada");
	   window.location="ingreso_afectacionocMo.php?norden="+norden+"&ano="+ano+"";
	   </script>
	   <?php
	   /*echo"<a href=\"ingreso_almacen.php\">Retornar</a>";*/
	   }
	   //else
	   ?>
	  