<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 

include ("../conexion.php");

$norden=$_GET["norden"];
$ano=$_GET["ano"];
$numlinea=$_GET["numlinea"];
$filtro=1;
$consulta = "DELETE FROM ordenlineatmpse WHERE norden ='".$norden."' AND ano_orden='".$ano."' AND numlinea='".$numlinea."'";
//$rs_consulta = mysql_query($consulta,$conexion) or die(mysql_error());
$rs_consulta = mysql_query($consulta);
echo "<script>parent.location.href='frame_lineas2.php?idx=".$norden."&anox=".$ano."&filtro=".$filtro."';</script>";
?>
