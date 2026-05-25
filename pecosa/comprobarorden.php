<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 
?>
<html>
<head>
<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
</head>
<script language="javascript">

function limpiar() {
	//opener.document.formulario_lineas.submit();
	opener.document.formulario_lineas.numerodoc.value="";
//	opener.document.formulario_lineas.fuente.value="";
//	opener.document.formulario_lineas.partida.value="";
//	opener.document.formulario_lineas.partida.focus();
}

</script>

<? include ("../conexion.php"); ?>
<body>
<?
	$numerodoc=$_GET["numerodoc"];
    $ano=$_GET["ano"];
	$norden=$_GET["norden"];
	$id=$_GET["id"];
//echo "es ".$numerodoc."".$norden."".$ano;
if ($numerodoc <> "00000000"){
 //if ($tiporefe=="1 Orden de Compra"){
$queEmp="DELETE FROM ordenlineatmpeco WHERE numero_refe='$numerodoc' AND ano_orden='$ano'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());

	$query_tmp="SELECT * FROM ordenlineanea WHERE norden='$numerodoc' AND ano_orden='$ano' ";
	$rs_tmp=mysql_query($query_tmp);
	if (mysql_num_rows($rs_tmp)>0) {
			  $contador=0;
			
			while ($contador < mysql_num_rows($rs_tmp)) {
				$numerorefe=mysql_result($rs_tmp,$contador,"norden");
//				$ano_arti=mysql_result($rs_tmp,$contador,"ano_orden");
				//$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
				$articulo=mysql_result($rs_tmp,$contador,"articulo");
				$desarticulo=mysql_result($rs_tmp,$contador,"desarticulo");
				$medida=mysql_result($rs_tmp,$contador,"medida");
				$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
				$precio=mysql_result($rs_tmp,$contador,"precio");
				$importe=mysql_result($rs_tmp,$contador,"importe");
				$nguia=mysql_result($rs_tmp,$contador,"nguia");
				
				$total=$total+$importe;
				$sel_insertar="INSERT INTO ordenlineatmpeco(id,norden,ano_orden,numlinea,articulo,desarticulo,medida,cantidad,precio,importe,nguia,tipodoc_refe,numero_refe,serie_arti,marca_arti,estado_arti,procedencia,almacen,oficina,proveedor,observa) VALUES ('$id','$norden','$ano','','$articulo','$desarticulo','$medida','$cantidad','$precio','$importe','$nguia','','$numerodoc','','','1','','','','','')";
			  $rs_insertar=mysql_query($sel_insertar);		
			  $contador++;
		  }  
		?>
		<script>
		opener.document.getElementById("modif").value=1;
		opener.document.formulario_lineas.submit();
		opener.document.getElementById("modif").value=1;
		limpiar();
		alert ("Nota de Entrada se Migro Con Exito");
		limpiar();
		</script>	
		<?php 	  
	 $queEmp2="DELETE FROM ordenlineatmpeco WHERE importe=0";
	 $resEmp2=mysql_query($queEmp2, $conexion)or die(mysql_error());			

	} else { ?>
	<script>
	alert ("No existe Ninguna Nota de Entrada con ese Numero ");
	limpiar();
	</script>
	<? }
		
	
}


?>
<script>
	limpiar();
</script>




</div>
</body>
</html>
