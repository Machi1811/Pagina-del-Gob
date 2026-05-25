<?php
session_start();
$_SESSION['nombres'];
$_SESSION['apellidos'];

include ("../conexion.php"); 
include ("../funciones/fechas.php"); 

$accion=$_POST["accion"];
$usuario=$_POST["usuario"];
if (!isset($accion)) { $accion=$_GET["accion"]; }

$id=$_POST["id"];
$ano=$_POST["ano"];
$norden=$_POST["norden"];
$proveedor=$_POST["proveedor"];
$fecha=$_POST["fecha"];
$valorigv=$_POST["igv"];
$nombre=utf8_decode(strtoupper($_POST['nombre']));
$direcion=utf8_decode(strtoupper($_POST['direccion']));
//$almacen=utf8_decode(strtoupper($_POST['almacen']));
//$nombrealma=utf8_decode(strtoupper($_POST['nombrealma']));
//$direccionalma=utf8_decode(strtoupper($_POST['direccionalma']));
$oficina=utf8_decode(strtoupper($_POST['oficina']));
$nreque=utf8_decode(strtoupper($_POST['nreque']));
$plazo=utf8_decode(strtoupper($_POST['plazo']));
$garantia=utf8_decode(strtoupper($_POST['garantia']));
$observa=utf8_decode(strtoupper($_POST['observa']));

$total=utf8_decode(strtoupper($_POST['preciototal']));
$igv=utf8_decode(strtoupper($_POST['baseimpuestos']));
$subtotal=utf8_decode(strtoupper($_POST['baseimponible']));
$certificado=utf8_decode(strtoupper($_POST['certificado']));
$fechamodifica=date("d/m/Y");
$estado='1';
$usuario=$_SESSION['nombres']." ".$_SESSION['apellidos'];
 if ($accion=="alta") {
	
		$tipodoc2='02';
		$consulta="SELECT * FROM numero where ano = '$ano' AND tipo='$tipodoc2'";
		$resultado=mysql_query($consulta, $conexion);
		$lafila=mysql_fetch_array($resultado);
		$enlaces=$lafila["numero"];	
		$norden=$enlaces + 1;
		$norden="0000000".$norden;
		$valida='1';
		$posicion=strlen($norden)-8;
 		$norden=substr($norden,$posicion,8);
		   $sel_totales="UPDATE numero SET  numero='$norden'  WHERE tipo='$tipodoc2' AND ano='$ano'";
			$rs_totales=mysql_query($sel_totales);

	$query_tmpfa="SELECT * FROM facturas WHERE norden='$id' AND ano_orden='$ano'";
	$rs_tmpfa=mysql_query($query_tmpfa);
	$contadorfa=0;
	//$baseimponible=0;
	while ($contadorfa < mysql_num_rows($rs_tmpfa)) {
		$sel_insertarfa="UPDATE facturas SET  norden='$norden'  WHERE norden='$id' AND docu='$tipodoc2' AND ano_orden='$ano'";
		$rs_insertarfa=mysql_query($sel_insertarfa);		
      $contadorfa++;
  }  


	$query_tmpafe="SELECT * FROM afecta WHERE norden='$id' AND ano_orden='$ano'   ORDER BY norden ASC";
	$rs_tmpafe=mysql_query($query_tmpafe);
	$contadorafe=0;
	//$baseimponible=0;
	while ($contadorafe < mysql_num_rows($rs_tmpafe)) {
		$sel_insertarafe="UPDATE afecta SET  norden='$norden'  WHERE norden='$id' AND docu='$tipodoc2' AND ano_orden='$ano'";
		$rs_insertarafe=mysql_query($sel_insertarafe);		
      $contadorafe++;
  }  


	$query_tmp="SELECT * FROM ordenlineatmpse WHERE id='$id' AND ano_orden='$ano'  ORDER BY numlinea ASC";
	$rs_tmp=mysql_query($query_tmp);
	$contador=0;
	//$baseimponible=0;
	while ($contador < mysql_num_rows($rs_tmp)) {
		//$norden_arti=mysql_result($rs_tmp,$contador,"norden");
		//$ano_arti=mysql_result($rs_tmp,$contador,"ano_orden");
		$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
		$articulo=mysql_result($rs_tmp,$contador,"articulo");
		$desarticulo=mysql_result($rs_tmp,$contador,"desarticulo");
		$medida=mysql_result($rs_tmp,$contador,"medida");
		$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
		$precio=mysql_result($rs_tmp,$contador,"precio");
		$importe=mysql_result($rs_tmp,$contador,"importe");
		$total=$total+$importe;
		$sel_insertar="INSERT INTO ordenlinease (norden,ano_orden,numlinea,articulo,desarticulo,medida,cantidad,precio,importe,estado,fecha,nreque,proveedor,oficina,observa) VALUES ('$norden','$ano','$numlinea','$articulo','$desarticulo','$medida','$cantidad','$precio','$importe','$estado','$fecha','$nreque','$proveedor','$oficina','$observa')";
		$rs_insertar=mysql_query($sel_insertar);		
      $contador++;
  }  
  
$sel_compra="INSERT INTO moviservicios VALUE ('$norden','$fecha', '$proveedor', '$ano', '$observa','$total','$igv','$subtotal','$estado','', '','','$nreque','$oficina', '$valorigv', '$plazo','$garantia','', '$usuario','$certificado','','','','','')"	;
	$rs_compra=mysql_query($sel_compra);
    $total=0;
	//$codfactura=mysql_insert_id();
  // $sel_totales="UPDATE moviservicios SET  total_ordencom='$total', igv_ordencom='$igv',subtotal_ordencom='$subtotal'  WHERE norden='$norden' AND ano_ordencom='$ano'";
    //	$rs_compra=mysql_query($sel_totales);




$queEmp="DELETE FROM ordenlineatmpse WHERE id='$id' AND ano_orden='$ano'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());

		
echo"<script type=\"text/javascript\">alert('Los Datos Fueron Guardados con Exito'); window.location='ordenservicio.php';</script>";
}

 if ($accion=="modificar") {

	 	$queEmp="DELETE FROM ordenlinease WHERE norden='$norden' AND ano_orden='$ano'";
		$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
		

	$query_tmp="SELECT * FROM ordenlineatmpse WHERE norden='$norden' AND ano_orden='$ano'  ORDER BY numlinea ASC";
	$rs_tmp=mysql_query($query_tmp);
	$contador=0;
	//$baseimponible=0;
	while ($contador < mysql_num_rows($rs_tmp)) {
		$norden_arti=mysql_result($rs_tmp,$contador,"norden");
		$ano_arti=mysql_result($rs_tmp,$contador,"ano_orden");
		$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
		$articulo=mysql_result($rs_tmp,$contador,"articulo");
		$desarticulo=mysql_result($rs_tmp,$contador,"desarticulo");
		$medida=mysql_result($rs_tmp,$contador,"medida");
		$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
		$precio=mysql_result($rs_tmp,$contador,"precio");
		$importe=mysql_result($rs_tmp,$contador,"importe");
		$total=$total+$importe;
		
		$sel_insertar="INSERT INTO ordenlinease (norden,ano_orden,numlinea,articulo,desarticulo,medida,cantidad,precio,importe,estado,fecha,nreque,proveedor,oficina,observa) VALUES ('$norden_arti','$ano_arti','$numlinea','$articulo','$desarticulo','$medida','$cantidad','$precio','$importe','$estado','$fecha','$nreque','$proveedor','$oficina','$observa')";
		$rs_insertar=mysql_query($sel_insertar);		
      $contador++;
  }  

	$sel_compra="UPDATE moviservicios SET fecha_orden='$fecha', proveedor_ordencom='$proveedor', ano_ordencom='$ano', observa_ordencom='$observa', estado_ordencom='$estado', referencia1_ordencom='', nreque_ordencom='$nreque', oficina_ordencom='$oficina', valor_igv='$valorigv', plazo_ordencom='$plazo', garantia_ordencom='$garantia',son_ordencom='',total_ordencom='$total', igv_ordencom='$igv',subtotal_ordencom='$subtotal', usuario_ordencom='',certificado='$certificado',usuario_modifica='$usuario',fecha_modifica='$fechamodifica' WHERE norden='$norden' AND ano_ordencom='$ano'";
$rs_compra=mysql_query($sel_compra);

$queEmp="DELETE FROM ordenlineatmpse WHERE norden='$norden' AND ano_orden='$ano'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());


 
echo"<script type=\"text/javascript\">alert('Los Datos Fueron Guardados con Exito'); window.location='ordenservicio.php';</script>";
}
  
 
?>