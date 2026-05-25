<style type="text/css">
<!--
.Estilo12 {color: #FF0000}
.Estilo13 {
	color: #FFFFFF;
	font-weight: bold;
}
.Estilo14 {color: #FFFFFF}
-->
</style>

<body bgcolor="#C4E1FF">

<?php
include("../conexion.php");
$id=$_REQUEST['cod'];
$ano=$_REQUEST['ano'];
$norden=$_REQUEST['norden'];

$queEmp="SELECT * FROM vales  where linea='$id' and norden='$norden' and ano_orden='$ano'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
$row=mysql_fetch_array($resEmp);

?>

<script> 
function tabular(e,obj) { 
  tecla=(document.all) ? e.keyCode : e.which; 
  if(tecla!=13) return; 
  frm=obj.form; 
  for(i=0;i<frm.elements.length;i++) 
    if(frm.elements[i]==obj) { 
      if (i==frm.elements.length-1) i=-1; 
      break } 
  frm.elements[i+1].focus(); 
  return false; 
} 		
</script>		
<script type="text/javascript">
function ponerCeros4(serie) {
  while (serie.value.length<4)
    serie.value = '0'+serie.value;
}
</script>

<link type="text/css" rel="stylesheet"  href="../js/css/jquery-ui-1.8.4.custom.css" />
<script type="text/javascript" src="../js/jquery-1.4.2.min.js"></script>
<script type="text/javascript" src="../js/jquery-ui-1.8.4.custom.min.js"></script>

<script type="text/javascript">
  $ (function(){
  
      $('#documento').autocomplete({
	    source : 'autodocumento.php'   
	  });
  });
      
</script> 


<script language="javascript" src="scriptt.js"></script>

<html>
<head>
<title>Documento sin t&iacute;tulo</title>

</head>

<body>
<form name="form1" method="post" action="aceptar_modifica_facturasocMo.php">
<br >
</div></p>
</center>

   <table width="502" border="1" align="center">
    <tr bgcolor="#0033FF">
      <td width="492"><div align="center" class="Estilo1 Estilo13"><span class="Estilo6">MODIFICA VALES DE COMBUSTIBLES</span></div></td>
    </tr>
  </table>
  <p align="center" class="Estilo4">&nbsp;</p>
  <table width="808" border="1" align="center">
    <tr bgcolor="#66CCFF">
      <td width="96" bgcolor="#0000FF" class="Estilo10"><span class="Estilo11 Estilo14"><strong>ID</strong></span>:</td>
      <td bgcolor="#C4E1FF"><input name="id" type="text" value="<?php echo $id ?>" id="id" size="10" maxlength="10" readonly="yes"></td>
      <td bgcolor="#0000FF"><span class="Estilo14"><strong>Periodo</strong>:</span></td>
      <td bgcolor="#C4E1FF"><input name="ano" type="text" autocomplete="off" value= "<?php echo $ano ?>"id="ano" size="5" maxlength="4" readonly="yes"></td>
      <td width="100" bgcolor="#0000FF"><span class="Estilo14"><strong>N&ordm; Pecosa: </strong></span></td>
      <td colspan="3" bgcolor="#C4E1FF"><input name="norden" type="text" autocomplete="off" value= "<?php echo $norden ?>"id="norden" size="10" maxlength="10" readonly="yes"></td>
    </tr>
    
    <tr bgcolor="#C4E1FF">
      <td bgcolor="#0000FF"><span class="Estilo13">Documento:</span></td>
      <td colspan="7" bgcolor="#C4E1FF"><input name="documento" type="text" onKeyPress="return tabular(event,this)" id="documento"  style="text-transform:uppercase" value="<?php echo $row[6];?>" size="80" autocomplete="off" maxlength="100"></td>
    </tr>
    <tr bgcolor="#C4E1FF">
      <td bgcolor="#0000FF"><span class="Estilo1"><span class="Estilo13">Serie : </span><strong></strong></span></td>
      <td width="60" bgcolor="#C4E1FF"><input style="text-transform:uppercase" onBlur="ponerCeros4(this)" onKeyPress="return tabular(event,this)" name="serie" type="text"  autocomplete="off" id="serie" value="<?php echo $row[7];?>" size="4" maxlength="4"></td>
      <td width="74" bgcolor="#0000FF"><span class="Estilo1"><span class="Estilo13">Numero: </span><strong></strong></span></td>
      <td width="86" bgcolor="#C4E1FF"><input style="text-transform:uppercase" name="nrecibo" onKeyPress="return tabular(event,this)" type="text"  autocomplete="off" id="nrecibo" value="<?php echo $row[8];?>" size="10" maxlength="10"></td>
      <td bgcolor="#0000FF"><span class="Estilo13">Fecha Emision </span></td>
      <td width="72" bgcolor="#C4E1FF"><input style="text-transform:uppercase" name="fechaemision" onKeyPress="return tabular(event,this)" type="text"  autocomplete="off" id="fechaemision" value="<?php echo $row[9];?>" size="10" maxlength="10"></td>
      <td width="97" bgcolor="#0000FF"><span class="Estilo13">Cantidad Galones:</span></td>
      <td width="171" bgcolor="#C4E1FF"><input style="text-transform:uppercase" name="importe" type="text" onKeyPress="return tabular(event,this)" autocomplete="off" id="importe" value="<?php echo $row[10];?>" size="10" maxlength="10"></td>
    </tr>
    
    <tr bgcolor="#C4E1FF">
      <td bgcolor="#0000FF">&nbsp;</td>
      <td colspan="7" bgcolor="#C4E1FF">
	      <input name="guardar" type="submit" id="guardar" value="Guardar">
          <input name="limpiar" type="reset" id="limpiar" value="Cancelar">
          </td>
    </tr>
  </table>
</form>
<?php echo "<center><td align=\"center\"><a href=\"ver_facturasMo.php?norden=$norden&ano=$ano\"><img src=\"../img/obotoncerrar.jpg\" border=\"0\"></td>";
?>
