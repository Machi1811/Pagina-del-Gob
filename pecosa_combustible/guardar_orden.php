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
$entregar=utf8_decode(strtoupper($_POST["entregar"]));
$destino=utf8_decode(strtoupper($_POST['destino']));
$direcion=utf8_decode(strtoupper($_POST['direccion']));
$almacen=utf8_decode(strtoupper($_POST['almacen']));
$nombrealma=utf8_decode(strtoupper($_POST['nombrealma']));
$direccionalma=utf8_decode(strtoupper($_POST['direccionalma']));
$oficina=utf8_decode(strtoupper($_POST['oficina']));
$observa=utf8_decode(strtoupper($_POST['observa']));
$ano=utf8_decode(strtoupper($_POST['ano']));
$total=utf8_decode(strtoupper($_POST['preciototal']));
$igv=utf8_decode(strtoupper($_POST['baseimpuestos']));
$subtotal=utf8_decode(strtoupper($_POST['baseimponible']));
$nreque=utf8_decode(strtoupper($_POST['nreque']));
$estado='1';
$fechamodifica=date("d/m/Y");
$usuario=$_SESSION['nombres']." ".$_SESSION['apellidos'];

 if ($accion=="alta") {
  		$tipodoc2='06';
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

	$query_tmpfa="SELECT * FROM vales WHERE norden='$id' AND ano_orden='$ano'";
	$rs_tmpfa=mysql_query($query_tmpfa);
	$contadorfa=0;
	//$baseimponible=0;
	while ($contadorfa < mysql_num_rows($rs_tmpfa)) {
		$sel_insertarfa="UPDATE vales SET  norden='$norden'  WHERE norden='$id' AND docu='$tipodoc2' AND ano_orden='$ano'";
		$rs_insertarfa=mysql_query($sel_insertarfa);		
      $contadorfa++;
  }  


		$blanco="";
		$queEmpt="DELETE FROM ordenlineatmpecocombus WHERE articulo='$blanco' AND medida='$blanco'";
		$resEmpt=mysql_query($queEmpt, $conexion)or die(mysql_error());
		
	$query_tmp="SELECT * FROM ordenlineatmpecocombus WHERE id='$id' AND ano_orden='$ano'  ORDER BY numlinea ASC";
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
		$nguia=mysql_result($rs_tmp,$contador,"nguia");
		$oc=mysql_result($rs_tmp,$contador,"proveedor");
//		$tiporefe=mysql_result($rs_tmp,$contador,"tipodoc_refe");
		$numerodoc=mysql_result($rs_tmp,$contador,"numero_refe");
		$serie=mysql_result($rs_tmp,$contador,"serie_arti");
		$marca=mysql_result($rs_tmp,$contador,"marca_arti");
		
		$estado="1";
		$total=$total+$importe;

	$sel_insert="INSERT INTO ordenlineapecosacombus VALUES ('$norden','$ano','$numlinea', '$articulo','$desarticulo','$medida','$cantidad','$precio','$importe','$nguia','','$numerodoc','$serie','$marca','$estado','','$almacen','$oficina','$oc','$observa')";
		
 	  $rs_insert=mysql_query($sel_insert);

      $contador++;
  }  
    

$sel_compra="INSERT INTO movipecosacombus VALUES ('$norden','$fecha', '', '$ano', '$observa','$total','','','','$estado','$almacen', '$direccionalma','','$nreque','$oficina', '', '','','', '$usuario','','','$entregar','$destino','','')";
 $rs_compra=mysql_query($sel_compra);
$total=0;
  
$queEmp="DELETE FROM ordenlineatmpecocombus WHERE id='$id' AND ano_orden='$ano'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());

		
echo"<script type=\"text/javascript\">alert('Los Datos Fueron Guardados con Exito'); window.location='pecosa.php';</script>";
}

$fechamodifica=date('d/m/Y');
 if ($accion=="modificar") {

	 	$queEmp="DELETE FROM ordenlineapecosacombus WHERE norden='$norden' AND ano_orden='$ano'";
		$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
		

	$query_tmp="SELECT * FROM ordenlineatmpecocombus WHERE norden='$norden' AND ano_orden='$ano'  ORDER BY numlinea ASC";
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
		$nguia=mysql_result($rs_tmp,$contador,"nguia");
		//$tiporefe=mysql_result($rs_tmp,$contador,"tipodoc_refe");
		$oc=mysql_result($rs_tmp,$contador,"proveedor");
		$numerodoc=mysql_result($rs_tmp,$contador,"numero_refe");
		$serie=mysql_result($rs_tmp,$contador,"serie_arti");
		$marca=mysql_result($rs_tmp,$contador,"marca_arti");
		
		$estado='1';
		$total=$total+$importe;
		
		$sel_insert="INSERT INTO ordenlineapecosacombus VALUES ('$norden','$ano','$numlinea', '$articulo','$desarticulo','$medida','$cantidad','$precio','$importe','$nguia','','$numerodoc','$serie','$marca','$estado','','$almacen','$oficina','$oc','$observa')";
		
 	  $rs_insert=mysql_query($sel_insert);	
      $contador++;
  }  

	$sel_compra="UPDATE movipecosacombus SET fecha_orden='$fecha', entregar='$entregar',observa_ordencom='$observa', destino='$destino',estado_ordencom='$estado', almacen_ordencom='$almacen', direcalma_ordencom='$direccionalma', oficina_ordencom='$oficina', valor_igv='$valorigv', total_ordencom='$total', usuario_modifica='$usuario',nreque_ordencom='$nreque', fecha_modifica='$fechamodifica'  WHERE norden='$norden' AND ano_ordencom='$ano'";
$rs_compra=mysql_query($sel_compra);

$queEmp="DELETE FROM ordenlineatmpecocombus WHERE norden='$norden' AND ano_orden='$ano'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());


 
echo"<script type=\"text/javascript\">alert('Los Datos Fueron Guardados con Exito'); window.location='pecosa.php';</script>";
}
  
 
?>