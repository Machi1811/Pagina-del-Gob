<?php 
include ("../conexion.php");
$norden=$_REQUEST['norden'];
$numlinea=$_REQUEST['numlinea'];
$ano=$_REQUEST['ano'];

$sel_lineas="SELECT * FROM ordenlineatmp WHERE norden='$norden' AND ano_orden='$ano' ORDER BY numlinea ASC";
$rs_lineas=mysql_query($sel_lineas);
				                


 //echo "<script>parent.location.href='frame_lineas.php?norden="+$norden+"&ano="+$ano+"';</script>";
?>