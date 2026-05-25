<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 

include ("../conexion.php");

$id=$_GET["id"];
$ano=$_GET["ano"];
$numlinea=$_GET["numlinea"];
$filtro=1;
$consulta = "DELETE FROM ordenlineatmpecocombus WHERE id ='".$id."' AND ano_orden='".$ano."' AND numlinea='".$numlinea."'";
//$rs_consulta = mysql_query($consulta,$conexion) or die(mysql_error());
$rs_consulta = mysql_query($consulta);
echo "<script>parent.location.href='frame_lineas.php?idx=".$id."&anox=".$ano."&filtro=".$filtro."';</script>";
?>
