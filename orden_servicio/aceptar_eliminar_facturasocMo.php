<body bgcolor="#C4E1FF">
<?php
include("../conexion.php");

$id=$_REQUEST['cod'];
$norden=$_REQUEST['norden'];
$ano=$_REQUEST['ano'];
		$queEmp="delete from facturas where linea='$id'";
		$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
?>

	  <script language="javascript">			
	   var norden="<? echo $norden;?>";
	   var ano="<? echo $ano;?>"; 
		alert('Los Datos Fueron Eliminados con Exito');
		window.location="ver_facturasMo.php?norden="+norden+"&ano="+ano+"";

		</script>


	  

