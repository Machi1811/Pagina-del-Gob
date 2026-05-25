<script>
function eliminar_linea(norden,ano,numlinea,importe)
{
	if (confirm(" Desea eliminar esta linea? "))
		parent.document.formulario_lineas.preciototal.value=parseFloat(parent.document.formulario_lineas.preciototal.value) - parseFloat(importe);
	
		var original=parseFloat(parent.document.formulario_lineas.preciototal.value);
		var result=Math.round(original*100)/100 ;
		parent.document.formulario_lineas.preciototal.value=result;

		    var porcen1=18/100;
			var porcen2=1+porcen1;
			var calculo1=parseFloat(parent.document.formulario_lineas.preciototal.value)*porcen1;
			var tigv= calculo1/porcen2
			var subtotal=parseFloat(parent.document.formulario_lineas.preciototal.value)-tigv
			var result1=Math.round(subtotal*100)/100 ;
			parent.document.formulario_lineas.baseimponible.value=result1;			
			var result2=Math.round(tigv*100)/100 ;
			parent.document.formulario_lineas.baseimpuestos.value=result2;
		
     document.getElementById("frame_datos").src="eliminar_lineas3.php?norden="+norden+"&ano="+ano+"&numlinea=" + numlinea;      
}

</script>

<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">

<?php 
include ("../conexion.php");
$norden=$_POST['norden'];
$modif=$_POST['modif'];
$ano=$_POST['ano'];

$retorno=0;
if ($modif<>1) {
		if (!isset($norden)) { 
   		  	$norden=$_GET['norden']; 
			$retorno=1; }
		if ($retorno==0) {	
                $norden=utf8_decode(strtoupper($_POST['norden'])); 
				$articulo=$_POST['articulo'];
				$desarticulo=utf8_decode(strtoupper($_POST['desarticulo']));
				$medida=utf8_decode(strtoupper($_POST['medida']));
				$cantidad=utf8_decode(strtoupper($_POST['cantidad']));
				$precio=$_POST['precio'];	
				$importe=$cantidad*$precio;	
				$ano=$_POST['ano'];	
				$nguia=utf8_decode(strtoupper($_POST['nguia']));
				$numerodoc=utf8_decode(strtoupper($_POST['numerodoc']));
				$serie=utf8_decode(strtoupper($_POST['serie']));
				$marca=utf8_decode(strtoupper($_POST['marca']));
				$estado=utf8_decode(strtoupper($_POST['estado']));
				$almacen=utf8_decode(strtoupper($_GET['almacen']));
				$oc=utf8_decode(strtoupper($_POST['oc']));			
				$sel_insert="INSERT INTO ordenlineatmpecocombus (norden,ano_orden,numlinea,articulo,desarticulo,medida,cantidad,precio,importe,nguia,tipodoc_refe,numero_refe,serie_arti,marca_arti,estado_arti,procedencia,almacen,oficina,proveedor,observa) VALUES ('$norden','$ano','','$articulo','$desarticulo','$medida','$cantidad','$precio','$importe','$nguia','','$numerodoc','$serie','$marca','$estado','','$almacen','','$oc','')";
				$rs_insert=mysql_query($sel_insert);
                
		}
}
?>
<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0 ID="Table1">
<?php
$sel_lineas="SELECT * FROM ordenlineatmpecocombus,productos WHERE ordenlineatmpecocombus.norden='$norden' AND ordenlineatmpecocombus.articulo=productos.codigo_producto AND ordenlineatmpecocombus.ano_orden='$ano'  ORDER BY ordenlineatmpecocombus.numlinea ASC";


$rs_lineas=mysql_query($sel_lineas);
for ($i = 0; $i < mysql_num_rows($rs_lineas); $i++) {
	$numlinea=mysql_result($rs_lineas,$i,"numlinea");
	$norden=mysql_result($rs_lineas,$i,"norden");
	$articulo=mysql_result($rs_lineas,$i,"articulo");
	$desarticulo=mysql_result($rs_lineas,$i,"desarticulo");
	$medida=mysql_result($rs_lineas,$i,"medida");
	$cantidad=mysql_result($rs_lineas,$i,"cantidad");
	$precio=mysql_result($rs_lineas,$i,"precio");
	$importe=mysql_result($rs_lineas,$i,"importe");

	if ($i % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; } ?>
			<tr class="<? echo $fondolinea?>">
				<td width="5%"class="aCentro"><? echo $i+1?></td>
				<td width="13%" class="aCentro"><? echo $articulo?></td>
				<td width="45%"><? echo $desarticulo?></td>
				<td width="10%" class="aCentro"><? echo $medida?></td>
				<td width="13%" class="aCentro"><? echo $cantidad?></td>
				<td width="10%" class="aCentro"><? echo $precio?></td>
				<td width="10%" class="aCentro"><? echo $importe?></td>
				<td width="3%"><a href="javascript:eliminar_linea('<?php echo $norden?>','<?php echo $ano?>',<?php echo $numlinea?>,<?php echo $importe ?>)"><img src="../img/eliminar.png" border="0"></a></td>
			</tr>
<? } ?>
</table>
<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
	<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
</iframe>
<script>parent.document.getElementById("numerodoc").focus();</script>