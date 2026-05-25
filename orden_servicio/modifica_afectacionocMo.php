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


$queEmp="SELECT * FROM afecta where linea='$id'";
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
function ponerCeros2(fuente) {
  while (fuente.value.length<2)
    fuente.value = '0'+fuente.value;
}

</script>

<link type="text/css" rel="stylesheet"  href="../js/css/jquery-ui-1.8.4.custom.css" />
<script type="text/javascript" src="../js/jquery-1.4.2.min.js"></script>
<script type="text/javascript" src="../js/jquery-ui-1.8.4.custom.min.js"></script>
<script type="text/javascript">
 $  (function(){
      var ano="<? echo $ano;?>";
      $('#fuente').autocomplete({
	    source : "autofuente.php?ano="+ano+""   
	  });
  });


  $ (function(){
     var ano="<? echo $ano;?>";
      $('#meta').autocomplete({
	    source : "autometa.php?ano="+ano+""      
	  });
  });
  $ (function(){
      var ano="<? echo $ano;?>";
      $('#partida').autocomplete({
	    source : "autopartida.php?ano="+ano+""      
	  });
  });
      
</script> 

<script language="javascript" src="scriptt.js"></script>

<html>
<head>
<title>Modifica de Afectacion Presupuestal </title>

</head>

<body>
<form name="form1" method="post" action="aceptar_modifica_afectacionocMo.php">
<br >
</div></p>
</center>

   <table width="502" border="1" align="center">
    <tr bgcolor="#0033FF">
      <td width="492"><div align="center" class="Estilo1 Estilo13"><span class="Estilo6">MODIFICA AFECTACION PRESUPUESTAL </span></div></td>
    </tr>
  </table>
  <p align="center" class="Estilo4">&nbsp;</p>
  <table width="850" border="1" align="center">
    <tr bgcolor="#66CCFF">
      <td width="96" bgcolor="#0000FF" class="Estilo10"><span class="Estilo11 Estilo14"><strong>ID</strong></span>:</td>
      <td width="107" bgcolor="#C4E1FF"><input name="id" type="text" value="<?php echo $id ?>" id="id" size="10" maxlength="10" readonly="yes"></td>
      <td width="120" bgcolor="#0000FF"><span class="Estilo14"><strong>Periodo</strong>:</span></td>
      <td width="140" bgcolor="#C4E1FF"><input name="ano" type="text" autocomplete="off" value= "<?php echo $ano ?>"id="ano" size="5" maxlength="4" readonly="yes"></td>
      <td width="164" bgcolor="#0000FF"><span class="Estilo14"><strong>N&ordm; Orden: </strong></span></td>
      <td width="183" colspan="3" bgcolor="#C4E1FF"><input name="norden" type="text" autocomplete="off" value= "<?php echo $norden ?>"id="norden" size="10" maxlength="10" readonly="yes"></td>
    </tr>
    
    <tr bgcolor="#C4E1FF">
      <td bgcolor="#0000FF"><span class="Estilo13">Meta Presup.:</span></td>
      <td colspan="7" bgcolor="#C4E1FF"><input name="meta" type="text" onKeyPress="return tabular(event,this)" id="meta"  style="text-transform:uppercase" value="<?php echo $row[5];?>" size="120" autocomplete="off" maxlength="150"></td>
    </tr>
    <tr bgcolor="#C4E1FF">
      <td bgcolor="#0000FF"><span class="Estilo1"><span class="Estilo13">Fte/Rubro : </span><strong></strong></span></td>
      <td colspan="7" bgcolor="#C4E1FF"><input style="text-transform:uppercase" onBlur="ponerCeros2(this)" onKeyPress="return tabular(event,this)" name="fuente" type="text" value="<?php echo $row[7];?>" autocomplete="off" id="fuente" size="80" maxlength="60"><span class="Estilo1"><strong></strong></span></td>
    </tr>
    
    <tr bgcolor="#C4E1FF">
      <td bgcolor="#0000FF"><span class="Estilo13">Partida Presupuestal:</span></td>
      <td colspan="7" bgcolor="#C4E1FF"><input style="text-transform:uppercase" name="partida" onKeyPress="return tabular(event,this)" type="text" value="<?php echo $row[9];?>" autocomplete="off" id="partida" size="100" maxlength="120"></td>
    </tr>
    <tr bgcolor="#C4E1FF">
      <td bgcolor="#0000FF"><span class="Estilo13">Monto S/.:</span></td>
      <td colspan="7" bgcolor="#C4E1FF"><input style="text-transform:uppercase" name="monto" type="text" onKeyPress="return tabular(event,this)" autocomplete="off" id="monto" value="<?php echo $row[10];?>" size="15" maxlength="15"></td>
    </tr>
    <tr bgcolor="#C4E1FF">
      <td bgcolor="#0000FF">&nbsp;</td>
      <td colspan="7" bgcolor="#C4E1FF">
	      <input name="guardar" type="submit" id="guardar" value="Guardar">
          <input name="limpiar" type="reset" id="limpiar" value="Cancelar">          </td>
    </tr>
  </table>
</form>
<?php echo "<center><td align=\"center\"><a href=\"afectacionocMo.php?norden=$norden&ano=$ano\"><img src=\"../img/obotoncerrar.jpg\" border=\"0\"></td>";
?>
