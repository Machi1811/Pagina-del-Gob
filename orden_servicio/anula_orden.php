<?php
session_start();
$_SESSION['nombres'];
$_SESSION['apellidos'];
include ("../conexion.php"); 
//include ("../funciones/fechas.php");
//$usuario=$_POST["usuario"]; 
$norden=$_REQUEST['norden'];
$docu='02';
$ano=$_REQUEST['ano'];
$observa2="D O C U M E N T O    A N U L A D O";
$total2=0;
$fechaanula=date("d/m/Y");
$usuario=$_SESSION['nombres']." ".$_SESSION['apellidos'];
//***************

   $sel_totales="UPDATE moviservicios SET  observa_ordencom='$observa2',total_ordencom='$total2',igv_ordencom=0,valor_igv=0,subtotal_ordencom=0,estado_ordencom='2',usuario_anula='$usuario',fecha_anula='$fechaanula'  WHERE norden='$norden' AND ano_ordencom = '$ano'";
  	$rs_totales=mysql_query($sel_totales);

   $sel_totales2="UPDATE ordenlinease SET  observa='$observa2',importe='$total2',precio='$total2',cantidad='$total2',estado='2'  WHERE norden='$norden' AND ano_orden = '$ano'";
  	$rs_totales2=mysql_query($sel_totales2);
	
   $sel_totales3="UPDATE facturas SET  importe='$total2',estado='2',serie='0',nrecibo='000',fecha_emision=''  WHERE norden='$norden' AND ano_orden = '$ano' AND docu = '$docu'";
  	$rs_totales3=mysql_query($sel_totales3);

   $sel_totales4="UPDATE afecta SET  monto='$total2',estado='2'  WHERE norden='$norden' AND ano_orden = '$ano' AND docu = '$docu'";
  	$rs_totales4=mysql_query($sel_totales4);
	
	
	
	
 //grabar en tabla anulaciones
		
echo"<script type=\"text/javascript\">alert('La Orden Fue anulada con Exito'); window.location='ordenservicio.php';</script>";
 
 
?>