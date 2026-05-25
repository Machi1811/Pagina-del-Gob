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
$queEmp="SELECT * FROM proveedores";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
$enlaces=mysql_num_rows($resEmp);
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


<title>Registro de Proveedores</title>


</head>




<body>

<?php
if(!empty($_POST['aceptar'])){
	

	$ruc=$_POST['cod'];
	#$xml=simplexml_load_file('http://www.miasoftware.net/consultaruc/consultar.php?ruc='.$ruc.'');
	$xml=simplexml_load_file('http://webservice.miasoftware.net/service/sunat/test_ruc.php?ruc='.$ruc.'');
	 $ru=$xml->ruc;
	 $razon=$xml->alias;
	 $direccion=$xml->direccion;

}
?>
<?php

if(!empty($_POST['guardar'])){

$proveedor=$_POST['nom'];
$queEmp="select * from proveedores where nombre_provee='$proveedor'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
$enlace=mysql_num_rows($resEmp);
if ($enlace==0)
  {
			$codigo=strtoupper($_POST['cod']);
			$proveedor=utf8_decode(strtoupper($_POST['nom']));
			$direccion=utf8_decode(strtoupper($_POST['direccion']));
			#$persona=utf8_decode(strtoupper($_POST['tipo']));
			$registro=utf8_decode(strtoupper($_POST['registro']));
			$rubro=utf8_decode(strtoupper($_POST['rubro']));
			$telefono=utf8_decode(strtoupper($_POST['telefono']));
			$fax=utf8_decode(strtoupper($_POST['fax']));
			$celular=utf8_decode(strtoupper($_POST['celular']));
			$rpm=utf8_decode(strtoupper($_POST['rpm']));
			$representante=utf8_decode(strtoupper($_POST['representante']));
			$dni=utf8_decode(strtoupper($_POST['dni']));
		
 $dato=substr($codigo,0,2);

if($dato=='10'){
$persona='1';
}elseif($dato=='99'){
$persona='1';
}else{
$persona='2';
}		
			$queEmp="insert into proveedores values('$codigo','$proveedor','$direccion','$persona','$telefono','$fax','$celular','$rpm','$representante','$dni','$rubro','$registro')";
		
			$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
		
			echo"<script type=\"text/javascript\">alert('Los Datos Fueron Guardados con Exito');           window.location='ver_proveedores.php';</script>";  


	}
	else
	{
	?>
	
	  <script language="javascript">
	   alert("El Proveedor ya ha sido registrado");
	   window.location='ocingreso_proveedor.php';
	   </script>
	   <?php
	
	   }
}
  ?>



<form name="form1" method="post" action="">
<br >
</div></p>
</center>
<table  style="
    -moz-border-radius: 6px;
 -webkit-border-radius: 6px;-webkit-box-shadow: 4px 4px 5px #000; -moz-boz-shadow: 4px 4px 4px #000;
 " width="359" border="1" align="center">
  <tr bgcolor="#0033FF">
    <td width="349"><div align="center" class="Estilo1 Estilo13"><span class="Estilo6">REGISTRO DE PROVEEDORES </span></div></td>
  </tr>
</table>
<table  style="
    -moz-border-radius: 6px;
 -webkit-border-radius: 6px;-webkit-box-shadow: 4px 4px 5px #000; -moz-boz-shadow: 4px 4px 4px #000;
 " width="979" height="242" border="1" align="center">
  <tr bgcolor="#66CCFF">
    <td width="116" bgcolor="#0000FF" class="Estilo10"><span class="Estilo11 Estilo14"><strong>RUC</strong></span>:</td>
    <td width="149" bgcolor="#C4E1FF"><input name="cod"  value="<?php if(!isset($_POST['cod'])){ echo ""; }else { echo $ru;} ?>"type="text" onKeyPress="return tabular(event,this)"  id="cod" size="13" maxlength="11"><input type="submit" name="aceptar"  value="+"></td>
    <td width="160" bgcolor="#0000FF"><span class="Estilo13">Nombre/Razon Soc. Proveedor</span></td>
    <td bgcolor="#C4E1FF"><input name="nom" type="text" value="<?php  if(!isset($_POST['nom'])){ echo ""; }else { echo $razon; }  ?>" onKeyPress="return tabular(event,this)" id="nom" style="text-transform:uppercase" size="80" maxlength="200"></td>
  </tr>
  <tr bgcolor="#C4E1FF">
    <td bgcolor="#0000FF" class="Estilo1"><span class="Estilo13">Direcci&oacute;n Proveedor:</span></td>
    <td colspan="3" bgcolor="#C4E1FF"><input style="text-transform:uppercase" value="<?php  if(!isset($_POST['direccion'])){ echo ""; }else { echo $direccion; }  ?>"  name="direccion" type="text" onKeyPress="return tabular(event,this)" id="direccion" size="120" maxlength="200"></td>
  </tr>
  <tr bgcolor="#C4E1FF">
    <td bgcolor="#0000FF"><span class="Estilo12"><span class="Estilo13">Tipo Proveedor: </span>:</span></td>
    <td bgcolor="#C4E1FF"><select >
      <option>1 Persona Natural</option>
      <option>2 Persona Juridica</option>
    </select></td>
    <td bgcolor="#0000FF"><span class="Estilo13">N&ordm; RNP Bienes/Servicios: </span></td>
    <td width="526" bgcolor="#C4E1FF"><input name="registro"  style="text-transform:uppercase" type="text" id="registro" onKeyPress="return tabular(event,this)"size="50" maxlength="50"></td>
  </tr>
  <tr bgcolor="#C4E1FF">
    <td bgcolor="#0000FF"><span class="Estilo13">Rubro del Proveedor: </span></td>
    <td colspan="2" bgcolor="#C4E1FF"><input style="text-transform:uppercase" name="rubro" type="text" id="rubro" onKeyPress="return tabular(event,this)" size="55"   autocomplete="on" maxlength="200"> 
    <left> <a href="..\enlaces\ayuda_rubro.php\"rel="pop-up"><?php echo "<img src=\"../img/generate.gif\">"?>  </td> 
    <td bgcolor="#C4E1FF"><p><strong>Telefono :</strong>
        <input name="telefono" type="text" id="telefono" size="20" onKeyPress="return tabular(event,this)" maxlength="25"> 
        <strong>Fax.......:</strong>
        <input name="fax" type="text" id="fax" style="text-transform:uppercase" size="20" onKeyPress="return tabular(event,this)" maxlength="25">
      
        </p>
      <p><strong>Celular.</strong>.. :
        <input name="celular" type="text" id="celular" style="text-transform:uppercase" size="20" onKeyPress="return tabular(event,this)" maxlength="25">
          <strong>RPM/C :           </strong>
          <input name="rpm" type="text" id="rpm" style="text-transform:uppercase" size="20" onKeyPress="return tabular(event,this)" maxlength="25">
        </p></td>
  </tr>
  <tr bgcolor="#C4E1FF">
    <td bgcolor="#0000FF"><span class="Estilo13">Representante Legal:</span></td>
    <td colspan="2" bgcolor="#C4E1FF"><input style="text-transform:uppercase" name="representante" type="text" id="representante" onKeyPress="return tabular(event,this)" size="60" maxlength="200"></td>
    <td bgcolor="#C4E1FF"><strong>D.N.I.......:</strong>
      <input name="dni" type="text" id="dni" size="15" onKeyPress="return tabular(event,this)" maxlength="20"></td>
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

<?php echo "<center><td align=\"center\"><a href=\"frame_proveedores.php\"><img src=\"../img/obotoncerrar.jpg\" border=\"0\"></td>";
?>




