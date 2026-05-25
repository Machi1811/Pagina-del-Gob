<script type="text/javascript">
function confirma (linea,id,ano_orden)
 {
   res= window.confirm('¿Estas seguro de Eliminar La Afectacion '+linea);
    if (res)
	 {
	    window.location ="aceptar_eliminar_afectacionoc.php?cod="+ linea+"&norden="+ norden+"&ano="+ano_orden+"";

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
$docu='02';
$norden=$id;

//if(isset($_POST['buscar'])){
//		$nomape=strtoupper($_POST['nomape']);
//		$queEmp="SELECT * FROM facturas WHERE docu=4docu and norden= like '%".$nomape."%' ";
//}
//else
//{
		$queEmp="SELECT * FROM afecta WHERE docu='$docu' AND norden='$norden' AND ano_orden='$ano'";
        $resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
//}
?>
<form method="post" action="afectacionoc.php">
  <table width="64%" border="1" align="center">
  <tr bgcolor="#0066CC">
    <td height="24" colspan="3" bgcolor="#0066CC"><div align="center"><strong><font color="#FFFFFF"> Ingreso de Afectacion Presupuestal </font> </strong></div></td>
  </tr>
  <tr>
    <td width="100%" height="26" bgcolor="#C4E1FF"><div align="left"><font color="#333333"><strong>Num.Orden de Compra:
            <input name="norden" type="text" id="norden" style="text-transform:uppercase" value="<?php echo stripslashes($norden);?>" size="8" maxlength="10" readonly="yes">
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
	
	$queEmp=$queEmp." limit $numi,5";
	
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


	<table border="1" cellpadding="0" cellspacing="0" width="110%" align="center">
	<tr bgcolor="#0066CC">
	<td align="center"><strong><font color="#FFFFFF"><font color="#ffffff">Meta Presupuestal</font></strong></td>
	<td align="center"><strong><font color="#FFFFFF"><font color="#ffffff">Fte/Rubro</font></strong></td>
	<td align="center"><strong><font color="#FFFFFF"><font color="#ffffff">Partida</font></strong></td>
	<td align="center"><strong><font color="#FFFFFF"><font color="#ffffff">Monto</font></strong></td>
	<td align="center"><strong><font color="#FFFFFF">Modif</font></strong></td>
	<td align="center"><strong><font color="#FFFFFF">Elim</font></strong></td>

	</tr>
<?php
     $cont=0;
	while($rowEmp = mysql_fetch_assoc($resEmp))
	  {
	      $cor=($cont%2==0)?"#f0f0f0":"#ffffff";
	  
    echo "<tr bgcolor=$cor><td>".$rowEmp['nombremeta']."</td>";
	$cod=$rowEmp['linea'];
	$ano=$rowEmp['ano_orden'];
	$norden=$rowEmp['norden'];
//	echo"<td>".$rowEmp['nombredoc']."</td>";
	echo"<td align=\"center\">".$rowEmp['fuente']."</td>";
	echo"<td>".$rowEmp['partida']."</td>";
	echo"<td>".$rowEmp['monto']."</td>";
	echo "<td align=\"center\"><a href=\"modifica_afectacionoc.php?cod=$cod &norden=$norden &ano=$ano\"><img src=\"../img/modificar.png\" border=\"0\"></td>";?>
	<td><a href="#" onClick="confirma(<?=$cod?>,'<?=$norden?>','<?=$ano?>');"><?php echo "<align=\"center\"><img src=\"../img/eliminar.png\" border=\"0\"></td></tr>";
	      $cont++;
		}
echo"</table>";
if ($enlaces>5) 
	  {
  			$i=0;
		  	$j=1; 
			print "<center><font size=2 face='Verdana, Arial, Helvetica, sans-serif' color='#FF0000'>P&aacute;ginas: ";
		  while ($i<$enlaces) 
		  { ?>
		      <a href="afactacionoc.php?numi=<?php echo $i; ?>"><?php echo $j; ?></a>
			 <?php $j++; 
			 $i=$i+5; 
		   }
		}
}
  echo "<center><td align=\"center\"><a href=\"ingreso_afectacionoc.php?norden=$norden&ano=$ano\"><img src=\"../img/obotonagregar.jpg\" border=\"0\"></td>";

?>
             <table width="100%" border="0">
               <tr>
                 <td><div align="center"> <img src="../img/botoncerrar.jpg" width="70" height="22" onClick="window.close()" border="1" onMouseOver="style.cursor=cursor"> </div></td>
               </tr>
             </table>
	