<?php
session_start();
$_SESSION['nombres'];
$_SESSION['apellidos'];

include ("../conexion.php"); 
include ("../funciones/fechas.php"); 
$blanco="";
$accion=$_POST["accion"];
$usuario=$_POST["usuario"];
if (!isset($accion)) { $accion=$_GET["accion"]; }
$id=$_POST["id"];
$norden=$_POST["norden"];
$fecha=$_POST["fecha"];
$valorigv=$_POST["igv"];
$nunidad=utf8_decode(strtoupper($_POST["nunidad"]));
$placa=utf8_decode(strtoupper($_POST['placa']));
$nombresoli=utf8_decode(strtoupper($_POST['nombresoli']));
$dni=utf8_decode(strtoupper($_POST['dni']));
$observa=utf8_decode(strtoupper($_POST['observa']));
$ano=utf8_decode(strtoupper($_POST['ano']));
$total=utf8_decode(strtoupper($_POST['preciototal']));
$igv=utf8_decode(strtoupper($_POST['baseimpuestos']));
$subtotal=utf8_decode(strtoupper($_POST['baseimponible']));
$estado='1';
$fechamodifica=date("d/m/Y");
$usuario=$_SESSION['nombres']." ".$_SESSION['apellidos'];

 if ($accion=="alta") {
  		$tipodoc2='07';
		$consulta="SELECT * FROM numero where ano = '$ano' AND tipo='$tipodoc2'";
		$resultado=mysql_query($consulta, $conexion);
		$lafila=mysql_fetch_array($resultado);
		$enlaces=$lafila["numero"];	
		$norden=$enlaces+1;
		$norden="0000000".$norden;
		$valida='1';
		$posicion=strlen($norden)-8;
 		$norden=substr($norden,$posicion,8);
		   $sel_totales="UPDATE numero SET  numero='$norden'  WHERE tipo='$tipodoc2' AND ano='$ano'";
			$rs_totales=mysql_query($sel_totales);

	
		$blanco="";
		$queEmpt="DELETE FROM ordenlineatmpvales WHERE articulo='$blanco' AND medida='$blanco'";
		$resEmpt=mysql_query($queEmpt, $conexion)or die(mysql_error());
		
	$query_tmp="SELECT * FROM ordenlineatmpvales WHERE id='$id' AND ano_orden='$ano'  ORDER BY numlinea ASC";
	$rs_tmp=mysql_query($query_tmp);
	$contador=0;
	while ($contador < mysql_num_rows($rs_tmp)) {
		//$norden_arti=mysql_result($rs_tmp,$contador,"norden");
		$ano=mysql_result($rs_tmp,$contador,"ano_orden");
		$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
		$articulo=mysql_result($rs_tmp,$contador,"articulo");
		$desarticulo=mysql_result($rs_tmp,$contador,"desarticulo");
		$medida=mysql_result($rs_tmp,$contador,"medida");
		$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
		$precio=mysql_result($rs_tmp,$contador,"precio");
		$importe=mysql_result($rs_tmp,$contador,"importe");		
		
		
		$estado="1";
		$total=$total+$importe;

	$sel_insert="INSERT INTO ordenlineavalescombus VALUES ('$norden','$ano','$numlinea', '$articulo','$desarticulo','$medida','$cantidad','$precio','$importe','$nunidad','$nombresoli','$dni','$placa','$observa')";
		
 	  $rs_insert=mysql_query($sel_insert);

      $contador++;
  }  
    

$sel_compra="INSERT INTO movivales VALUES ('$norden','$fecha', '$ano', '$observa','$total','','','','$estado','', '','','','', '', '','','', '$usuario','','','$nombresoli','$nunidad','$placa','$dni','','')";
 $rs_compra=mysql_query($sel_compra);
$total=0;
  
$queEmp="DELETE FROM ordenlineatmpvales WHERE id='$id' AND ano_orden='$ano'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());

		
echo"<script type=\"text/javascript\">alert('Los Datos Fueron Guardados con Exito'); window.location='vale.php';</script>";
}

$fechamodifica=date('d/m/Y');
 if ($accion=="modificar") {

	 	$queEmp="DELETE FROM ordenlineavalescombus WHERE norden='$norden' AND ano_orden='$ano'";
		$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
		

	$query_tmp="SELECT * FROM ordenlineatmpvales WHERE norden='$norden' AND ano_orden='$ano'  ORDER BY numlinea ASC";
	$rs_tmp=mysql_query($query_tmp);
	$contador=0;
	//$baseimponible=0;
	while ($contador < mysql_num_rows($rs_tmp)) {
		//$norden_arti=mysql_result($rs_tmp,$contador,"norden");
		$ano=mysql_result($rs_tmp,$contador,"ano_orden");
		$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
		$articulo=mysql_result($rs_tmp,$contador,"articulo");
		$desarticulo=mysql_result($rs_tmp,$contador,"desarticulo");
		$medida=mysql_result($rs_tmp,$contador,"medida");
		$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
		$precio=mysql_result($rs_tmp,$contador,"precio");
		$importe=mysql_result($rs_tmp,$contador,"importe");		
	
		
		$estado='1';
		$total=$total+$importe;
		
		$sel_insert="INSERT INTO ordenlineavalescombus VALUES ('$norden','$ano','$numlinea', '$articulo','$desarticulo','$medida','$cantidad','$precio','$importe','$nunidad','$nombresoli','$dni','$placa','$observa')";
		
 	  $rs_insert=mysql_query($sel_insert);	
      $contador++;
  }  

	$sel_compra="UPDATE movivales SET fecha_orden='$fecha', nombresoli='$nombresoli',observa_ordencom='$observa', placa='$placa',unidad='$nunidad', dni='$dni', valor_igv='$valorigv', total_ordencom='$total', usuario_modifica='$usuario', fecha_modifica='$fechamodifica'  WHERE norden='$norden' AND ano_ordencom='$ano'";
$rs_compra=mysql_query($sel_compra);

$queEmp="DELETE FROM ordenlineatmpvales WHERE norden='$norden' AND ano_orden='$ano'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());


 
echo"<script type=\"text/javascript\">alert('Los Datos Fueron Guardados con Exito'); window.location='vale.php';</script>";
}
  
 
?>