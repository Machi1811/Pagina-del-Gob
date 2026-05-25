<?php
include ("../conexion.php");
include ("../funciones/fechas.php");


$proveedor=$_POST["proveedor"];
$nombre=$_POST["nombre"];
$norden=$_POST["norden"];
$estado=$_POST["cboEstados"];
$fechainicio=$_POST["fechainicio"];
$ano=$_POST["ano"];
if ($fechainicio<>"") { $fechainicio=$fechainicio; }
$fechafin=$_POST["fechafin"];
if ($fechafin<>"") { $fechafin=$fechafin; }
$cadena_busqueda=$_POST["cadena_busqueda"];
$where="";
if ($ano <> "") { $where=" AND moviservicios.ano_ordencom='$ano' ORDER BY norden DESC"; }
if ($proveedor <> "") { $where=" AND moviservicios.proveedor_ordencom='$proveedor' ORDER BY norden DESC"; }
if ($nombre <> "") { $where=" AND proveedores.nombre_provee like '%".$nombre."%' ORDER BY norden DESC"; }
if ($norden <> "") { $where=" AND moviservicios.norden='$norden' ORDER BY norden DESC"; }
if ($estado > "0") { $where=" AND moviservicios.estado_ordencom='$estado' ORDER BY norden DESC"; }
if (($fechainicio!="") and ($fechafin!="")) {
	$where=" AND (DATE_FORMAT(STR_TO_DATE(moviservicios.fecha_orden,'%d/%m/%Y'), '%Y/%m/%d') >=DATE_FORMAT(STR_TO_DATE('".$fechainicio."','%d/%m/%Y'), '%Y/%m/%d') AND DATE_FORMAT(STR_TO_DATE(moviservicios.fecha_orden,'%d/%m/%Y'), '%Y/%m/%d') <=DATE_FORMAT(STR_TO_DATE('".$fechafin."','%d/%m/%Y'), '%Y/%m/%d') ) ORDER BY norden DESC";
} else {
	if ($fechainicio<>"") {
		$where=" AND (DATE_FORMAT(STR_TO_DATE(moviservicios.fecha_orden,'%d/%m/%Y'), '%Y/%m/%d') >=DATE_FORMAT(STR_TO_DATE('".$fechainicio."','%d/%m/%Y'), '%Y/%m/%d')ORDER BY norden DESC";
	} else {
		if ($fechafin<>"") {
			$where=" AND (DATE_FORMAT(STR_TO_DATE(moviservicios.fecha_orden,'%d/%m/%Y'), '%Y/%m/%d') <=DATE_FORMAT(STR_TO_DATE('".$fechafin."','%d/%m/%Y'), '%Y/%m/%d')ORDER BY norden DESC";
		}
	}
}

//$where.=" ORDER BY norden DESC";
$query_busqueda="SELECT count(*) as filas FROM moviservicios,proveedores WHERE moviservicios.proveedor_ordencom=proveedores.ruc_provee AND moviservicios.ano_ordencom='$ano'".$where;
$rs_busqueda=mysql_query($query_busqueda);
$filas=mysql_result($rs_busqueda,0,"filas");

?>
<html>
	<head>
		<title>Proveedores</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
		function ver_factura(codfactura) {
			parent.location.href="ver_factura.php?codfactura=" + codfactura + "&cadena_busqueda=<? echo $cadena_busqueda?>";
		}
		
		function modificar_factura(norden,ano) {
				parent.location.href="modificar_ordenservicio.php?norden="+norden+"&ano="+ano+"";

		}
		
		function eliminar_factura(norden,ano,marcaestado) {
		  if (marcaestado==1){
			if (confirm("Atencion va a proceder a la Anulacion de una Orden de Servicios. Desea continuar?")) {
				parent.location.href="anula_orden.php?norden="+norden+"&ano="+ano+"";
			}
			  }else{
		  alert("La Orden Ya Esta Anulada");
		  }		
		}

		function imprimir(norden,ano) {
 		    
			window.open("../fpdf/imprimir_ordenservicio.php?norden="+norden+"&ano="+ano+"");

		 }

		function inicio() {
			var numfilas=document.getElementById("numfilas").value;
			var indi=parent.document.getElementById("iniciopagina").value;
			var contador=1;
			var indice=0;
			if (indi>numfilas) { 
				indi=1; 
			}
			parent.document.form_busqueda.filas.value=numfilas;
			parent.document.form_busqueda.paginas.innerHTML="";		
			while (contador<=numfilas) {
				texto=contador + "-" + parseInt(contador+9);
				if (indi==contador) {
					parent.document.form_busqueda.paginas.options[indice]=new Option (texto,contador);
					parent.document.form_busqueda.paginas.options[indice].selected=true;
				} else {
					parent.document.form_busqueda.paginas.options[indice]=new Option (texto,contador);
				}
				indice++;
				contador=contador+10;
			}
		}
		</script>
	</head>

	<body onload=inicio()>	
		<div id="pagina">
			<div id="zonaContenido">
			<div align="center">
			<table class="fuente8" width="87%" cellspacing=0 cellpadding=3 border=0 ID="Table1">
			<input type="hidden" name="numfilas" id="numfilas" value="<?php echo $filas?>">
				<?php
				$iniciopagina = isset($_POST["iniciopagina"]) ? $_POST["iniciopagina"] : '';
				if (empty($iniciopagina)) { $iniciopagina = isset($_GET["iniciopagina"]) ? $_GET["iniciopagina"] : 0; } else { $iniciopagina = $iniciopagina - 1; }
				if (empty($iniciopagina)) { $iniciopagina = 0; }
				if ($iniciopagina > $filas) { $iniciopagina = 0; }
				if ($filas > 0) {
					$sel_resultado = "SELECT norden,proveedores.nombre_provee as nombre,moviservicios.fecha_orden as fecha,total_ordencom,estado_ordencom, ano_ordencom FROM moviservicios,proveedores WHERE moviservicios.proveedor_ordencom=proveedores.ruc_provee AND moviservicios.ano_ordencom='$ano'" . $where;
					$sel_resultado = $sel_resultado . "  limit " . $iniciopagina . ",10";
					$res_resultado = mysql_query($sel_resultado);
					$contador = 0;
					$marcaestado = 0;
					while ($contador < mysql_num_rows($res_resultado)) {
						$norden      = mysql_result($res_resultado, $contador, "norden");
						$ano_res     = mysql_result($res_resultado, $contador, "ano_ordencom");
						$marcaestado = mysql_result($res_resultado, $contador, "estado_ordencom");
						$estado      = ($marcaestado == 1) ? "Normal" : "Anulada";
						$fondolinea  = ($contador % 2) ? "itemParTabla" : "itemImparTabla";
						$nombre_res  = mysql_result($res_resultado, $contador, "nombre");
						$fecha_res   = mysql_result($res_resultado, $contador, "fecha");
						$total_res   = number_format(mysql_result($res_resultado, $contador, "total_ordencom"), 2, ".", ",");
				?>
						<tr class="<?php echo $fondolinea?>">
							<td class="aCentro" width="8%"><?php echo $contador+1;?></td>
							<td width="12%"><div align="center"><?php echo $norden?></div></td>
							<td width="30%"><div align="left"><?php echo $nombre_res?></div></td>
							<td width="8%"><div align="right"><?php echo $total_res?></div></td>
							<td class="aDerecha" width="10%"><div align="center"><?php echo $fecha_res?></div></td>
							<td class="aDerecha" width="10%"><div align="center"><?php echo $estado?></div></td>
							<td width="6%"><div align="center"><a href="#"><img src="../img/modificar.png" width="16" height="16" border="0" onClick="modificar_factura('<?php echo $norden?>','<?php echo $ano_res?>')" title="Modificar"></a></div></td>
							<td width="6%"><div align="center"><a href="#"><img src="../img/print.png" width="16" height="16" border="0" onClick="imprimir('<?php echo $norden?>','<?php echo $ano_res?>')" title="Imprimir Orden"></a></div></td>
							<td width="6%"><div align="center"><a href="#"><img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar_factura('<?php echo $norden?>','<?php echo $ano_res?>','<?php echo $marcaestado?>')" title="Anular"></a></div></td>
						</tr>
				<?php
						$contador++;
					}
				} else { ?>
					</table>
					<table class="fuente8" width="87%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="100%" bgcolor="#C4E1FF" class="mensajeminimo"><?php echo "No hay ninguna Orden de Servicio que cumpla con los criterios de b&uacute;squeda";?></td>
						</tr>
					</table>
				<?php } ?>					
				</div>
			</div>
		  </div>			
		</div>
	</body>
</html>
