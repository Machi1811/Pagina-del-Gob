<script type="text/javascript">
function confirma (linea,id,ano_orden)
 {
   res= window.confirm('¿Estas seguro de Eliminar el Vale '+linea);
    if (res)
	 {
	    window.location ="aceptar_eliminar_facturasoc.php?cod="+ linea+"&norden="+ norden+"&ano="+ano_orden+"";

	   }else{
		 return false;
	   }	     
   }
</script>
<body bgcolor="#C4E1FF">
<?php
include("../conexion.php");
$id=$_REQUEST['id'];
//$norden=$_REQUEST['norden'];
$ano=$_REQUEST['ano'];
$modif=$_REQUEST['modif'];
//$ruc=$_POST['proveedor'];
$docu='06';
$norden=$id;
//if(isset($_POST['buscar'])){
//		$nomape=strtoupper($_POST['nomape']);
//		$queEmp="SELECT * FROM facturas WHERE docu=4docu and norden= like '%".$nomape."%' ";
//}
//else
//{
     
		$queEmp="SELECT * FROM vales WHERE docu='$docu' AND norden='$norden' AND ano_orden='$ano' ORDER BY nrecibo DESC";
        $resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
	 
//}
?>
<form method="post" action="ver_facturas.php">
  <table width="64%" border="1" align="center">
  <tr bgcolor="#0066CC">
    <td height="24" colspan="3" bgcolor="#0066CC"><div align="center"><strong><font color="#FFFFFF"> Ingreso de Vales de Combustibles </font> </strong></div></td>
  </tr>
  <tr>
    <td width="100%" height="26" bgcolor="#C4E1FF"><div align="left"><font color="#333333"><strong>Num.de Pecosa:
            <input name="norden" type="text" id="norden" style="text-transform:uppercase" value="<?php echo stripslashes($id);?>" size="8" maxlength="10" readonly="yes">
    </strong></font>A&ntilde;o:
    <input name="ano" type="text" id="ano" value="<?php echo stripslashes($ano);?>"size="4" maxlength="4" readonly="yes">
    </div></td>
    <td width="13%">        <div align="left">
      <input type="submit" name="buscar" value="Buscar">
    </div></td>
    <td width="18%">
      <div align="left">
        <input type="submit" name="mostrar" value="Mostrar Todos">
      </div></td>
  </tr>
</table>
</form>
<?php
//asigna a la variable $queEmp la instruccion SQL
   //$queEmp="SELECT * FROM datos ORDER BY codigo ASC";
//mysql_query ejecuta la instruccion SQL y die muestra un mensaje de error
if (!empty($_GET['numi']))
		$numi=$_GET['numi'];
	if (empty($numi)) { $numi=0;}
	$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
	$enlaces=mysql_num_rows($resEmp);
	
	$queEmp=$queEmp." limit $numi,10";
	
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
//Asigna el total de registros a la variable $totEmp
$totEmp=mysql_num_rows($resEmp);
$total=$totEmp;

	
if($totEmp==0 && isset($_POST['buscar'])){
echo "No Existe Ningun Registro Con Esa Descripón";
}
if ($totEmp>0){
//Hace un recorrido de $resEmp y muestra los registros
?>


	<table border="1" cellpadding="0" cellspacing="0" width="90%" align="center">
	<tr bgcolor="#0066CC">
	<td align="center"><strong><font color="#FFFFFF"><font color="#ffffff">N°</font></strong></td>
	<td align="center"><strong><font color="#FFFFFF"><font color="#ffffff">Tipo Doc</font></strong></td>
	<td align="center"><strong><font color="#FFFFFF"><font color="#ffffff">Serie</font></strong></td>
	<td align="center"><strong><font color="#FFFFFF"><font color="#ffffff">Numero</font></strong></td>
	<td align="center"><strong><font color="#FFFFFF"><font color="#ffffff">Fecha Emision</font></strong></td>
	<td align="center"><strong><font color="#FFFFFF"><font color="#ffffff">Cantidad de Galones</font></strong></td>
	<td align="center"><strong><font color="#FFFFFF">Modificar</font></strong></td>
	<td align="center"><strong><font color="#FFFFFF">Eliminar</font></strong></td>

	</tr>
<?php
	 $togalones=0;
     $cont=0;
	while($rowEmp = mysql_fetch_assoc($resEmp))
	  {
	      $cor=($cont%2==0)?"#f0f0f0":"#ffffff";
	  
//	echo "<tr><td bgcolor=\"#999999\"><font color=\"white\">".$rowEmp['ruc_provee']."</td>";
	
    $cont++;
	$cod=$rowEmp['linea'];
	$ano=$rowEmp['ano_orden'];
	$norden=$rowEmp['norden'];
	$togalones=$togalones + $rowEmp['importe'];	
	echo"<tr bgcolor=$cor><td>".$cont."</td>";
	echo "<td>".$rowEmp['nombredoc']."</td>";
	echo"<td>".$rowEmp['serie']."</td>";
	echo"<td>".$rowEmp['nrecibo']."</td>";
	echo"<td>".$rowEmp['fecha_emision']."</td>";
	echo"<td>".$rowEmp['importe']."</td>";
	echo "<td align=\"center\"><a href=\"modifica_facturasoc.php?cod=$cod &norden=$norden &ano=$ano\"><img src=\"../img/modificar.png\" border=\"0\"></td>";?>
	<td><a href="#" onClick="confirma(<?=$cod?>,'<?=$norden?>','<?=$ano?>');"><?php echo "<align=\"center\"><img src=\"../img/eliminar.png\" border=\"0\"></td></tr>";
	      //$cont++;
		}
echo"</table>";
if ($enlaces > 10) 
	  {
  			$i=0;
		  	$j=1; 
			print "<center><font size=2 face='Verdana, Arial, Helvetica, sans-serif' color='#FF0000'>P&aacute;ginas: ";
		  while ($i < $enlaces) 
		  { ?>
		      <a href="ver_facturas.php?numi=<?php echo $i;?> &norden=<?php echo $norden ?>&ano=<?php echo $ano ?>"><?php echo $j; ?></a>
			 <?php $j++; 
			 $i=$i+10; 
		   }
		}
}

echo "Totales =>".$togalones;

  echo "<center><td align=\"center\"><a href=\"ingreso_facturasoc.php?norden=$norden&ano=$ano\"><img src=\"../img/obotonagregar.jpg\" border=\"0\"></td>";

?>
             <div align="center"> <img src="../img/botoncerrar.jpg" width="70" height="22" onClick="window.close()" border="1" onMouseOver="style.cursor=cursor"> </div>
	