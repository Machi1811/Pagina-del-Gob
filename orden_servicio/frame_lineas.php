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
			var result2=Math.round(tigv*100)/100 ;
			parent.document.formulario_lineas.baseimponible.value=result1;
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
				$desarticulo=$_POST['desarticulo'];
				$medida=$_POST['medida'];
				$cantidad=$_POST['cantidad'];
				$precio=$_POST['precio'];	
				$importe=$cantidad*$precio;	
				$ano=$_POST['ano'];	
				$sel_insert="INSERT INTO ordenlineatmpse (ID,ano_orden,numlinea,articulo,desarticulo,medida,cantidad,precio,importe) VALUES ('$id','$ano','','$articulo','$desarticulo','$medida','$cantidad','$precio','$importe')";
				$rs_insert=mysql_query($sel_insert);
                
		}
}
?>
<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0 ID="Table1">
<?php
  $idx=$_GET['idx'];
 $anox=$_GET['anox'];
 $_GET['filtro'];
 if($_GET['filtro']=='1'){
  $sel_lineas="SELECT * FROM ordenlineatmpse,servicios WHERE ordenlineatmpse.id='$idx' AND ordenlineatmpse.articulo=servicios.codigo_servicio AND ordenlineatmpse.ano_orden='$anox'  ORDER BY ordenlineatmpse.numlinea ASC";
 }else{
  $sel_lineas="SELECT * FROM ordenlineatmpse,servicios WHERE ordenlineatmpse.id='$id' AND ordenlineatmpse.articulo=servicios.codigo_servicio AND ordenlineatmpse.ano_orden='$ano'  ORDER BY ordenlineatmpse.numlinea ASC";
 }

$rs_lineas=mysql_query($sel_lineas);
for ($i = 0; $i < mysql_num_rows($rs_lineas); $i++) {
	$numlinea=mysql_result($rs_lineas,$i,"numlinea");
	$id=mysql_result($rs_lineas,$i,"ID");
	//$norden=mysql_result($rs_lineas,$i,"norden");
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
				<td width="3%"><a href="javascript:eliminar_linea('<?php echo $id?>','<?php  if($_GET['filtro']=='1'){ echo $anox; }else{ echo $ano; } ?>',<?php echo $numlinea?>,<?php echo $importe ?>)"><img src="../img/eliminar.png" border="0"></a></td>
			</tr>
<? } ?>
</table>
<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
	<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
</iframe>