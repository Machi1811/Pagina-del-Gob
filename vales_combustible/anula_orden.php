<?php
session_start();
$_SESSION['nombres'];
$_SESSION['apellidos'];
include ("../conexion.php"); 
//include ("../funciones/fechas.php");
//$usuario=$_POST["usuario"]; 
$norden=$_REQUEST['norden'];
$docu='04';
$ano=$_REQUEST['ano'];
$observa2="D O C U M E N T O    A N U L A D O";
$total2=0;
$fechaanula=date("d/m/Y");
$usuario=$_SESSION['nombres']." ".$_SESSION['apellidos'];
//***************

   $sel_totales="UPDATE movipecosacombus SET  observa_ordencom='$observa2',total_ordencom='$total2',igv_ordencom=0,valor_igv=0,subtotal_ordencom=0,estado_ordencom='2',usuario_anula='$usuario',fecha_anula='$fechaanula'  WHERE norden='$norden' AND ano_ordencom = '$ano'";
  	$rs_totales=mysql_query($sel_totales);

   $sel_totales2="UPDATE ordenlineapecosacombus SET  observa='$observa2',importe='$total2',precio='$total2',cantidad='$total2',estado_arti='2'  WHERE norden='$norden' AND ano_orden = '$ano'";
  	$rs_totales2=mysql_query($sel_totales2);
	
	
	
	
	
 //grabar en tabla anulaciones
		
echo"<script type=\"text/javascript\">alert('La PECOSA Fue anulada con Exito'); window.location='pecosa.php';</script>";
 
 
?>