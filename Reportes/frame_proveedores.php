<?php
header('Cache-Control: no-cache');
header('Pragma: no-cache'); 

?>
<html>
<head>
<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
<style type="text/css">
<!--
.Estilo2 {font-weight: bold}
-->
</style>
</head>
<script language="javascript">

function pon_prefijo(pref,nombre,direccion) {
	parent.opener.document.form_busqueda.proveedor.value=pref;
	parent.opener.document.form_busqueda.nombre.value=nombre;
	//parent.opener.document.formulario.direccion.value=direccion;
	parent.window.close();
}

</script>
<? //include ("../conexion.php"); ?>
<?php
include("../conexion.php");
if(isset($_POST['buscar'])){
		$nomape=strtoupper($_POST['nomape']);
		$queEmp="SELECT * FROM proveedores WHERE nombre_provee like '%".$nomape."%'OR ruc_provee like '%".$nomape."%' ";
		$consulta="SELECT * FROM proveedores WHERE nombre_provee like '%".$nomape."%' OR ruc_provee like '%".$nomape."%' ";
		$rs_tabla = mysql_query($consulta);
		$nrs=mysql_num_rows($rs_tabla);
		
}
else
{
		$queEmp="SELECT * FROM proveedores ORDER BY nombre_provee ASC";

		$consulta="SELECT * FROM proveedores ORDER BY nombre_provee ASC";
		$rs_tabla = mysql_query($consulta);
		$nrs=mysql_num_rows($rs_tabla);

}

?>
<body>
<form method="post" action="frame_proveedores.php">
<table width="51%" border="1" align="center">
  <tr bgcolor="#0066CC">
    <td height="24" colspan="3" bgcolor="#0066CC"><div align="center"><strong><font color="#FFFFFF"> Ayuda de  C&oacute;digos de  Proveedores </font> </strong></div></td>
  </tr>
  <tr>
    <td width="100%" height="26" bgcolor="#C4E1FF"><div align="left"><font color="#333333"><strong>Ingresa Nombre del Proveedor a Buscar :
            <input style="text-transform:uppercase" name="nomape" type="text" size="80" maxlength="80">
    </strong></font></div></td>
    <td width="13%"><div align="left">
      <input type="submit" name="buscar" value="Buscar">
    </div></td>
    <td width="18%"><div align="left">
      <input type="submit" name="mostrar" value="Mostrar Todos">
    </div></td>
	<?php echo "<center><td align=\"center\">Agregar<a href=\"ocingreso_Proveedor.php\"><img src=\"../img/generate.gif\" border=\"0\" title=\"Agregar Proveedor\"></td>";?> 
  </tr>
</table>
</form>
<div align="center">
  <?php

	
if($totEmp==0 && isset($_POST['buscar'])){
echo "No Existe Ningun Registro Con Esa Descripón";
}
?>
  <?

	
//	$consulta="SELECT * FROM proveedores ORDER BY nombre_provee ASC";
//	$rs_tabla = mysql_query($consulta);
//	$nrs=mysql_num_rows($rs_tabla);
?>
<div class="header Estilo2" id="tituloForm2">

<form id="form1" name="form1">
<div align="center">
  <? if ($nrs>0) { ?>
  <table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=1>
    <tr bgcolor="#2B92F2">
      <td width="10%"><div align="center">RUC</div></td>
	      <td width="60%"><div align="center">PROVEEDOR</div></td>
	      <td width="20%"><div align="center">DIRECCION</div></td>
	      <td width="20%"><div align="center">SELECCIONAR</div></td>
	      <td width="20%"><div align="center">Modifica</div></td>
	      <td width="10%"><div align="center"></td>
        </tr>
    <?php
			$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
			for ($i = 0; $i < mysql_num_rows($rs_tabla); $i++) {
  			     $cod=mysql_result($rs_tabla,$i,"ruc_provee");
				$proveedor=mysql_result($rs_tabla,$i,"ruc_provee");
				$nombre=mysql_result($rs_tabla,$i,"nombre_provee");
				//$direccion=mysql_result($rs_tabla,$i,"direccion_provee");
				 if ($i % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
    <tr class="<?php echo $fondolinea?>">
      <td>
        <div align="center"><?php echo $proveedor;?></div></td>
	      <td>
          <div align="left"><?php echo utf8_encode($nombre);?></div></td>
	      <td><div align="center"><?php echo utf8_encode($direccion);?></div></td>
	      <td align="center"><div align="center"><a href="javascript:pon_prefijo('<?php echo utf8_encode($proveedor)?>','<?php echo utf8_encode($nombre)?>')"><img src="../img/convertir.png" border="0" title="Seleccionar"></a></div></td>					
    <?php	echo "<td align=\"center\"><a href=\"ocmodifica_proveedor.php?cod=$cod\"><img src=\"../img/modificar.png\" border=\"0\" title=\"Modificar\"></td></tr>";?>
      </tr>
    <?php }
		?>
      </table>
  <?php 
		}  
		
		?>
</div>
<iframe id="frame_datos" name="frame_datos" width="0%" height="0" frameborder="0">
	<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
</iframe>
<div align="center">
  <input type="hidden" id="accion" name="accion">
</div>
</form>
</div>
</body>
</html>
