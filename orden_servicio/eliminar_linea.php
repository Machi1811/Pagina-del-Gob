<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 

include("../conexion.php"); 
$norden=$_GET["codfacturatmp"];
$ano=$_GET['ano'];
$numlinea=$_GET["numlinea"];

$norden="0000000".$norden;
$posicion=strlen($norden)-8;
$norden=substr($norden,$posicion,8);

$consulta = "DELETE FROM ordenlineatmp WHERE norden ='".$norden."' AND ano_orden='".$ano."' AND numlinea='".$numlinea."'";
$rs_consulta = mysql_query($consulta);

echo "<script>parent.location.href='frame_lineas.php?codfacturatmp="+$norden+"&anox="+$ano+"';</script>";

?>