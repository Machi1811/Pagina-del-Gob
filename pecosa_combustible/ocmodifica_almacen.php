<style type="text/css">
<!--
.Estilo1 {
	color: #FF0000;
	font-weight: bold;
}
.Estilo2 {color: #0099CC}
.Estilo5 {color: #FFFFFF; font-weight: bold; }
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
$codigo=$_GET['cod'];
$queEmp = "SELECT * FROM almacen where codigo_almacen='$codigo'";
$resEmp = mysql_query($queEmp, $conexion) or die(mysql_error());
$row=mysql_fetch_array($resEmp);
?>
<form name="form1" method="post" action="ocaceptar_modifica_almacen.php">
  <p align="center" class="Estilo1">&nbsp;</p>
	<table width="350" border="1" align="center">
      <tr>
        <td width="417" bgcolor="#0066CC"><div align="center"><span class="Estilo5">MODIFICA DATOS DE ALMACEN</span></div></td>
      </tr>
    </table>
	<div align="center">
	  <table width="489" border="1">
	    <tr>
	      <td width="164" bgcolor="#0066CC"><span class="Estilo5">C&oacute;digo:</span></td>
          <td width="309" bgcolor="#C4E1FF"><input name="cod" type="text" id="cod" value="<?php echo $codigo;?>" size="5" maxlength="3" readonly="yes"></td>
        </tr>
	    <tr>
	      <td bgcolor="#0066CC"><span class="Estilo5">Descripci&oacute;n:</span></td>
          <td bgcolor="#C4E1FF"><input <input style="text-transform:uppercase" name="nom" type="text" onKeyPress="return tabular(event,this)" id="nom" value="<?php echo $row[1];?>" size="80" maxlength="80"></td>
        </tr>
	    <tr>
	      <td bgcolor="#0066CC"><span class="Estilo5">Direcci&oacute;n:</span></td>
	      <td bgcolor="#C4E1FF"><input <input style="text-transform:uppercase" name="direccion" type="text" onKeyPress="return tabular(event,this)" id="direccion" value="<?php echo $row[2];?>" size="100" maxlength="100"></td>
        </tr>
	    <tr>
	      <td bgcolor="#0066CC">&nbsp;</td>
          <td bgcolor="#C4E1FF">
            <span class="Estilo2">
            <input name="guardar" type="submit" id="guardar" value="Guardar">
            <input name="limpiar" type="reset" id="limpiar" value="Cancelar">
          </span></td>
        </tr>
      </table>
  </div>
	<p>&nbsp;</p>
</form>
<left>
<?php echo "<center><td align=\"center\"><a href=\"frame_almacen.php\"><img src=\"../img/obotoncerrar.jpg\" border=\"0\"></td>";
?>

