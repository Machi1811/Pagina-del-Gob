<script>
function eliminar_linea(id,ano,numlinea,importe)
{
	if (confirm(" Desea eliminar esta linea? ")){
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
		
         document.getElementById("frame_datos").src="eliminar_lineas2.php?id="+id+"&ano="+ano+"&numlinea="+numlinea;
		  }else{
	  	return false;
	  }
}

</script>

<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">

<?php 
include ("../conexion.php");
//$norden=$_POST['norden'];
$id=$_POST['id'];
$modif=$_POST['modif'];
$ano=$_POST['ano'];
$retorno=0;
if ($modif<>1) {
		if (!isset($id)) { 
   		  	$id=$_GET['id'];  
			$retorno=1; }
		if ($retorno==0) {	
                 $id=$_POST['id']; 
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
							
				$sel_insert="INSERT INTO ordenlineatmpeco (id,norden,ano_orden,numlinea,articulo,desarticulo,medida,cantidad,precio,importe,nguia,tipodoc_refe,numero_refe,serie_arti,marca_arti,estado_arti,procedencia,almacen,oficina,proveedor,observa) VALUES ('$id','','$ano','','$articulo','$desarticulo','$medida','$cantidad','$precio','$importe','$nguia','','$numerodoc','$serie','$marca','$estado','','$almacen','','$oc','')";
				$rs_insert=mysql_query($sel_insert);
                
		}
}
#echo 'retorno';
?>
<form method="post" name="enviar" action="modificar_cantidad.php">
<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0 ID="Table1">
<?php
  $idx=$_GET['idx'];
  $anox=$_GET['anox'];

if($_GET['filtro']=='1'){
$sel_lineas="SELECT * FROM ordenlineatmpeco,productos WHERE ordenlineatmpeco.ID='$idx' AND ordenlineatmpeco.articulo=productos.codigo_producto AND ordenlineatmpeco.ano_orden='$anox'  ORDER BY ordenlineatmpeco.numlinea ASC";
}else{
$sel_lineas="SELECT * FROM ordenlineatmpeco,productos WHERE ordenlineatmpeco.ID='$id' AND ordenlineatmpeco.articulo=productos.codigo_producto AND ordenlineatmpeco.ano_orden='$ano'  ORDER BY ordenlineatmpeco.numlinea ASC";
}
$rs_lineas=mysql_query($sel_lineas);
for ($i = 0; $i < mysql_num_rows($rs_lineas); $i++) {
	$numlinea=mysql_result($rs_lineas,$i,"numlinea");
	$id=mysql_result($rs_lineas,$i,"ID");
	$articulo=mysql_result($rs_lineas,$i,"articulo");
	$desarticulo=mysql_result($rs_lineas,$i,"desarticulo");
	$medida=mysql_result($rs_lineas,$i,"medida");
	$cantidad=mysql_result($rs_lineas,$i,"cantidad");
	$precio=mysql_result($rs_lineas,$i,"precio");
	$importe=mysql_result($rs_lineas,$i,"importe");
	#####VERIFICO QUE EXISTA NORDEN Y COD TEMP
	 $numerorefe=mysql_result($rs_lineas,$i,"numero_refe");
	 #################fin@
	if ($i % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; } ?>
			<tr class="<? echo $fondolinea?>">
				<td width="5%"class="aCentro"><? echo $i+1?></td>
				<td width="13%" class="aCentro"><? echo $articulo?></td>
				<input type="hidden" name="code[]" value="<?php echo $articulo; ?>" />
				<input type="hidden" name="idf" value="<?php echo $numerorefe; ?>" />
				<input type="hidden" name="anhoa" value="<?php echo $ano;?>" />
				<input type="hidden" name="idxa" value="<?php echo $id;?>" />
				<input type="hidden" name="preci[]" value="<?php echo $precio;?>" />			
				<td width="45%"><? echo $desarticulo?></td>
				<td width="10%" class="aCentro"><? echo $medida?></td>
				<td width="13%" class="aCentro"><input style="font-size:12px; width:40px; border:solid 1px; border:#333333;" type="text" name="cantidadx[]" value="<? echo $cantidad?>" /></td>
				<td width="10%" class="aCentro"><? echo $precio?></td>
				<td width="10%" class="aCentro"><? echo $importe?></td>
				<td width="3%"><a href="javascript:eliminar_linea('<?php echo $id?>','<?php  if($_GET['filtro']=='1'){ echo $anox; }else{ echo $ano; } ?>',<?php echo $numlinea?>,<?php echo $importe ?>)"><img src="../img/eliminar.png" border="0"></a></td>
				<td width="3%"><input type="submit" name="enviar" value="+" /></td>
			</tr>
<? } ?>
</table>
</form>
<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
	<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
</iframe>
<script>parent.document.getElementById("numerodoc").focus();</script>