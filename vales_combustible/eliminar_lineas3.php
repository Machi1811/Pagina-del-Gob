<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 

include ("../conexion.php");

$norden=$_GET["norden"];
$ano=$_GET["ano"];
$numlinea=$_GET["numlinea"];
$filtro=1;
$consulta = "DELETE FROM ordenlineatmpvales WHERE norden ='".$norden."' AND ano_orden='".$ano."' AND numlinea='".$numlinea."'";
//$rs_consulta = mysql_query($consulta,$conexion) or die(mysql_error());
$rs_consulta = mysql_query($consulta);
//echo "<script>parent.location.href='frame_lineas2.php?norden=".$norden."and &ano=".$ano."';</script>";
echo "<script>parent.document.location.href='frame_lineas2.php?idx=".$id."&anox=".$ano."&filtro=".$filtro."';</script>";
?>
