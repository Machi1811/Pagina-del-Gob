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
$codigo=$_GET['cod'];
$queEmp="SELECT * FROM proveedores where ruc_provee='$codigo'";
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
  
      $('#rubro').autocomplete({
	    source : 'autorubro.php'   
	  });
  });
      
</script> 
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

<title>Registro de Proveedores</title>


</head>




<body>

<form name="form1" method="post" action="aceptar_modifica_proveedor.php">
<br >
</div></p>
</center>
<table width="359" border="1" align="center">
  <tr bgcolor="#0033FF">
    <td width="349"><div align="center" class="Estilo1 Estilo13"><span class="Estilo6">MODIFICA PROVEEDORES </span></div></td>
  </tr>
</table>
<table width="979" height="242" border="1" align="center">
  <tr bgcolor="#66CCFF">
    <td width="116" bgcolor="#0000FF" class="Estilo10"><span class="Estilo11 Estilo14"><strong>RUC</strong></span>:</td>
    <td width="149" bgcolor="#C4E1FF"><input name="cod" type="text" onKeyPress="return tabular(event,this)"  id="cod" value="<?php echo $codigo;?>"size="13" maxlength="11"readonly="yes"></td>
    <td width="160" bgcolor="#0000FF"><span class="Estilo13">Nombre/Razon Soc. Proveedor</span></td>
    <td bgcolor="#C4E1FF"><input name="nom" type="text" id="nom" onKeyPress="return tabular(event,this)" style="text-transform:uppercase" value="<?php echo $row[1];?>"size="80" maxlength="200"></td>
  </tr>
  <tr bgcolor="#C4E1FF">
    <td bgcolor="#0000FF" class="Estilo1"><span class="Estilo13">Direcci&oacute;n Proveedor:</span></td>
    <td colspan="3" bgcolor="#C4E1FF"><input style="text-transform:uppercase" name="direccion" type="text" onKeyPress="return tabular(event,this)" id="direccion" value="<?php echo $row[2];?>" size="120" maxlength="200"></td>
  </tr>
  <tr bgcolor="#C4E1FF">
    <td bgcolor="#0000FF"><span class="Estilo12"><span class="Estilo13">Tipo Proveedor: </span>:</span></td>
    <td bgcolor="#C4E1FF"><select name="tipo" onKeyPress="return tabular(event,this)" id="tipo" value="<?php echo $row[3];?>">

	<?php
	 if ($row[3]=="1")
	  { 
	  ?>	 
   	     <option>1 Persona Natural</option>
		 <option>2 Persona Juridica</option>
 		<?php	 
		} 
	  else {
	  ?>
	    <option>2 Persona Juridica</option>
	    <option>1 Persona Natural</option>
 		<?php	 
		}
	?>	 
         
		
	
    </select></td>
    <td bgcolor="#0000FF"><span class="Estilo13">N&ordm; RNP Bienes/Servicios: </span></td>
    <td width="526" bgcolor="#C4E1FF"><input name="registro" style="text-transform:uppercase" type="text" onKeyPress="return tabular(event,this)" id="registro" value="<?php echo $row[11];?>"size="50" maxlength="50"></td>
  </tr>
  <tr bgcolor="#C4E1FF">
    <td bgcolor="#0000FF"><span class="Estilo13">Rubro del Proveedor: </span></td>
    <td colspan="2" bgcolor="#C4E1FF"><input style="text-transform:uppercase" name="rubro" type="text" onKeyPress="return tabular(event,this)" id="rubro" value="<?php echo $row[10];?>"size="55"   autocomplete="on" maxlength="200"> 
    <left> <a href="..\enlaces\ayuda_rubro.php\"rel="pop-up"><?php echo "<img src=\"../img/generate.gif\">"?>  </td> 
    <td bgcolor="#C4E1FF"><p><strong>Telefono :</strong>
        <input name="telefono" type="text" id="telefono" onKeyPress="return tabular(event,this)" value="<?php echo $row[4];?>" size="20" maxlength="25"> 
        <strong>Fax.......:</strong>
        <input name="fax" type="text" id="fax" onKeyPress="return tabular(event,this)" style="text-transform:uppercase" value="<?php echo $row[5];?>" size="20" maxlength="25">
      
        </p>
      <p><strong>Celular.</strong>.. :
        <input name="celular" type="text" onKeyPress="return tabular(event,this)" id="celular" style="text-transform:uppercase" value="<?php echo $row[6];?>"size="20" maxlength="25">
          <strong>RPM/C :           </strong>
          <input name="rpm" type="text" onKeyPress="return tabular(event,this)" id="rpm" style="text-transform:uppercase" value="<?php echo $row[7];?>"size="20" maxlength="25">
        </p></td>
  </tr>
  <tr bgcolor="#C4E1FF">
    <td bgcolor="#0000FF"><span class="Estilo13">Representante Legal:</span></td>
    <td colspan="2" bgcolor="#C4E1FF"><input style="text-transform:uppercase" name="representante" type="text" onKeyPress="return tabular(event,this)" id="representante" value="<?php echo $row[8];?>" size="60" maxlength="200"></td>
    <td bgcolor="#C4E1FF"><strong>D.N.I.......:</strong>
      <input style="text-transform:uppercase" name="dni" type="text" id="dni" onKeyPress="return tabular(event,this)" value="<?php echo $row[9];?>"size="15" maxlength="20"></td>
  </tr>
  <tr bgcolor="#C4E1FF">
    <td bgcolor="#0000FF">&nbsp;</td>
    <td colspan="3" bgcolor="#C4E1FF"><input name="guardar" type="submit"  id="guardar" value="Guardar">
        <input name="limpiar" type="reset" id="limpiar" value="Cancelar"></td>
  </tr>
</table>
<p>&nbsp;</p>
<p align="center" class="Estilo4">&nbsp;</p>
</form>
<?php echo "<center><td align=\"center\"><a href=\"frame_proveedores.php\"><img src=\"../img/obotoncerrar.jpg\" border=\"0\"></td>";
?>




