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
$codigo=$_GET['cod'];
$queEmp="SELECT * FROM productos where codigo_producto='$codigo'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
$row=mysql_fetch_array($resEmp);
?>

<script language="javascript" src="scriptt.js"></script>

<script type="text/javascript" src="../js/jquery-1.2.6.js"></script>

<script language="javascript">
$( document ).ready( function() {
    $("a[rel='pop-up']").click(function () {
        var caracteristicas = "height=300,width=700,scrollTo,resizable=1,scrollbars=1,location=0";
        nueva=window.open(this.href, 'Popup', caracteristicas);
        return false;
		
 });
});
</script>


<html>
<head>
<link type="text/css" rel="stylesheet"  href="../js/css/jquery-ui-1.8.4.custom.css" />
<script type="text/javascript" src="../js/jquery-1.4.2.min.js"></script>
<script type="text/javascript" src="../js/jquery-ui-1.8.4.custom.min.js"></script>

<script type="text/javascript">
  $ (function(){
  
      $('#medida').autocomplete({
	    source : 'automedida.php'   
	  });
  });
      
</script> 


<title>Registro de Productos</title>


</head>




<body>

<form name="form1" method="post" action="aceptar_modifica_productos.php">

<br >
</div></p>
</center>
<table width="359" border="1" align="center">
  <tr bgcolor="#0033FF">
    <td width="349"><div align="center" class="Estilo1 Estilo13"><span class="Estilo6">MODIFICA REGISTRO DE PRODUCTOS </span></div></td>
  </tr>
</table>
<table width="943" height="186" border="1" align="center">
  <tr bgcolor="#66CCFF">
    <td width="116" height="44" bgcolor="#0000FF" class="Estilo10"><span class="Estilo11 Estilo14"><strong>Codigo</strong></span>:</td>
    <td width="47" bgcolor="#C4E1FF"><input name="cod" type="text" value="<?php echo $codigo ?>" id="cod" size="6" maxlength="5" readonly="yes"></td>

    <td width="151" bgcolor="#0000FF"><span class="Estilo13">Descripción del Bien/Producto:</span></td>
    <td width="601" bgcolor="#C4E1FF"><input name="nom" type="text" id="nom" onKeyPress="return tabular(event,this)" style="text-transform:uppercase" value="<?php echo $row[1];?>" size="95" maxlength="200"></td>
  </tr>
  <tr bgcolor="#C4E1FF">
    <td height="88" bgcolor="#0000FF"><span class="Estilo13">Unidad de Medida: </span></td>
    <td colspan="2" bgcolor="#C4E1FF"><input style="text-transform:uppercase" name="medida" onKeyPress="return tabular(event,this)" type="text" id="medida" value="<?php echo $row[2];?>" size="28"   autocomplete="on" maxlength="50"> 
    <left> <a href="..\enlaces\ayuda_ingreso_medida.php\"rel="pop-up"><?php echo "<img src=\"../img/generate.gif\">"?>  </td> 
	
    <td bgcolor="#C4E1FF"><p><strong>SBN........... :</strong>
        <input name="sbn" type="text" id="sbn" style="text-transform:uppercase" onKeyPress="return tabular(event,this)" value="<?php echo $row[5];?>" size="20" maxlength="25"> 
        <strong>Partida Gasto.:</strong>
        <input name="partida" type="text" id="partida" style="text-transform:uppercase" onKeyPress="return tabular(event,this)" value="<?php echo $row[3];?>" size="20" maxlength="25">
      
        </p>
      <p><strong>Cta Gastos</strong>. :
        <input name="ctagasto" type="text" id="ctagasto" onKeyPress="return tabular(event,this)" style="text-transform:uppercase" value="<?php echo $row[6];?>" size="20" maxlength="25">
          <strong>Cta Existencia:           </strong>
          <input name="ctaexiste" type="text" id="ctaexiste" onKeyPress="return tabular(event,this)" style="text-transform:uppercase" value="<?php echo $row[4];?>" size="20" maxlength="25">
        </p></td>
  </tr>
  <tr bgcolor="#C4E1FF">
    <td bgcolor="#0000FF">&nbsp;</td>
    <td colspan="3" bgcolor="#C4E1FF"><input name="guardar" type="submit" id="guardar" value="Guardar">
        <input name="limpiar" type="reset" id="limpiar" value="Cancelar"></td>
  </tr>
</table>
<p>&nbsp;</p>
<p align="center" class="Estilo4">&nbsp;</p>
</form>
<?php echo "<center><td align=\"center\"><a href=\"ver_articulos.php\"><img src=\"../img/obotoncerrar.jpg\" border=\"0\"></td>";
?>




