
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
<body bgcolor="#C4E1FF">
<?php
include("../conexion.php");
$queEmp="SELECT * FROM almacen";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
$enlaces=mysql_num_rows($resEmp);
$codigo=$enlaces+1;
$codigo="00".$codigo;
$posicion=strlen($codigo)-3;
$codigo=substr($codigo,$posicion,3);
?>
<script language="javascript" src="scriptt.js"></script>

<html>
<head>
<title>Documento sin t&iacute;tulo</title>

</head>

<body>
<form name="form1" method="post" action="ocaceptar_ingreso_almacen.php">
<br >
</div></p>
</center>

   <table width="312" border="1" align="center">
    <tr bgcolor="#0033FF">
      <td width="210"><div align="center" class="Estilo1 Estilo13"><span class="Estilo6">REGISTRO DE ALMACEN </span></div></td>
    </tr>
  </table>
  <p align="center" class="Estilo4">&nbsp;</p>
  <table width="489" border="1" align="center">
    <tr bgcolor="#66CCFF">
      <td width="164" bgcolor="#0000FF" class="Estilo10"><span class="Estilo11 Estilo14"><strong>Codigo</strong></span>:</td>
      <td width="309" bgcolor="#C4E1FF"><input name="cod" type="text" value="<?php echo $codigo ?>" id="cod" size="4" maxlength="3" readonly="yes"></td>
    </tr>
    <tr bgcolor="#C4E1FF">
      <td bgcolor="#0000FF" class="Estilo1"><span class="Estilo13">Descripci&oacute;n</span><strong>:</strong></td>
      <td bgcolor="#C4E1FF"><input style="text-transform:uppercase" name="nom" onKeyPress="return tabular(event,this)" type="text" id="nom" size="80" maxlength="200"></td>
    </tr>
    <tr bgcolor="#C4E1FF">
      <td bgcolor="#0000FF"><span class="Estilo12"><span class="Estilo13">Direcci&oacute;n</span>:</span></td>
      <td bgcolor="#C4E1FF"><input style="text-transform:uppercase" name="direccion" onKeyPress="return tabular(event,this)" type="text" id="direccion" size="100" maxlength="200"></td>
    </tr>
    <tr bgcolor="#C4E1FF">
      <td bgcolor="#0000FF">&nbsp;</td>
      <td bgcolor="#C4E1FF">
	  
        <input name="guardar" type="submit" id="guardar" value="Guardar">
      <input name="limpiar" type="reset" id="limpiar" value="Cancelar"></td>
    </tr>
  </table>
</form>
<?php echo "<center><td align=\"center\"><a href=\"frame_almacen.php\"><img src=\"../img/obotoncerrar.jpg\" border=\"0\"></td>";
?>




