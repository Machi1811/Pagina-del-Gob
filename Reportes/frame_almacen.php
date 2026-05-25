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

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>ceros izq</title>

<script language="javascript">
 
function pon_prefijo(almacen,nombrealmacen) {
	parent.opener.document.form_busqueda.almacen.value=almacen;
	parent.opener.document.form_busqueda.nombrealma.value=nombrealmacen;
	//parent.opener.document.formulario.direccionalma.value=direccionalmacen;
	parent.window.close();
}

</script>


<? //include ("../conexion.php"); ?>
<?php
$almacen="00".$almacen;
$posicion=strlen($almacen)-3;
$almacen=substr($almacen,$posicion,3);
?>

<?php
include("../conexion.php");
if(isset($_POST['buscar'])){
		$nomape=strtoupper($_POST['nomape']);
		$queEmp="SELECT * FROM almacen WHERE nombre_almacen like '%".$nomape."%' OR codigo_almacen like '%".$nomape."%' ";
		$consulta="SELECT * FROM almacen WHERE nombre_almacen like '%".$nomape."%' OR codigo_almacen like '%".$nomape."%' ";
		$rs_tabla = mysql_query($consulta);
		$nrs=mysql_num_rows($rs_tabla);
		
}
else
{
		$queEmp="SELECT * FROM almacen ORDER BY codigo_almacen ASC";

		$consulta="SELECT * FROM almacen ORDER BY codigo_almacen ASC";
		$rs_tabla = mysql_query($consulta);
		$nrs=mysql_num_rows($rs_tabla);

}

?>
<body>
<form method="post" action="frame_almacen.php">
<table width="51%" border="1" align="center">
  <tr bgcolor="#0066CC">
    <td height="24" colspan="3" bgcolor="#0066CC"><div align="center"><strong><font color="#FFFFFF"> Ayuda de  C&oacute;digos de  Almacen </font> </strong></div></td>
  </tr>
  <tr>
    <td width="100%" height="26" bgcolor="#C4E1FF"><div align="left"><font color="#333333"><strong>Ingresa Nombre del Almacen a Buscar :
            <input style="text-transform:uppercase" name="nomape" type="text" size="80" maxlength="80">
    </strong></font></div></td>
    <td width="13%"><div align="left">
      <input type="submit" name="buscar" value="Buscar">
    </div></td>
    <td width="18%"><div align="left">
      <input type="submit" name="mostrar" value="Mostrar Todos">
    </div></td>
<?php echo "<center><td align=\"center\">Agregar<a href=\"ocingreso_almacen.php\"><img src=\"../img/generate.gif\" border=\"0\" title=\"Agregar Almacen\"></td>";?> 
  </tr>
 
</table>
 </form>
<div align="center">
  <?php
	
if($totEmp==0 && isset($_POST['buscar'])){
echo "No Existe Ningun Registro Con Esa Descripón";
}

//Hace un recorrido de $resEmp y muestra los registros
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
      <td width="10%"><div align="center">CODIGO</div></td>
        <td width="60%"><div align="center">ALMACEN</div></td>
        <td width="20%"><div align="center">DIRECCION</div></td>
        <td width="20%"><div align="center">SELECCIONAR</div></td>
        <td width="20%"><div align="center">Modifica</div></td>
	      <td width="10%"><div align="center"></td>
      </tr>
    <?php
			$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
			for ($i = 0; $i < mysql_num_rows($rs_tabla); $i++) {
  			     $cod=mysql_result($rs_tabla,$i,"codigo_almacen");			 
				$almacen=mysql_result($rs_tabla,$i,"codigo_almacen");
				$nombrealmacen=mysql_result($rs_tabla,$i,"nombre_almacen");
				$direccionalmacen=mysql_result($rs_tabla,$i,"direccion");					
				
				 if ($i % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
    <tr class="<?php echo $fondolinea?>">
      <td>
        <div align="center"><?php echo utf8_encode($almacen);?></div></td>
	      <td>
          <div align="left"><?php echo utf8_encode($nombrealmacen);?></div></td>
	      <td><div align="center"><?php echo utf8_encode($direccionalmacen);?></div></td>
	      <td align="center"><div align="center"><a href="javascript:pon_prefijo('<?php echo $almacen?>','<?php echo $nombrealmacen?>')"><img src="../img/convertir.png" border="0" title="Seleccionar"></a></div></td>					
    <?php	echo "<td align=\"center\"><a href=\"ocmodifica_almacen.php?cod=$cod\"><img src=\"../img/modificar.png\" border=\"0\" title=\"Modificar\"></td></tr>";?></div>
      </tr>
    <?php }
		?>
    </table>
		<?php 
		}  ?>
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
