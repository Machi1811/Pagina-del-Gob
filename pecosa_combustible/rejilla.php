<?php
include ("../conexion.php");
include ("../funciones/fechas.php");


$almacen=substr($_POST["almacen"],0,3);
$oficina=substr($_POST["oficina"],0,3);
$norden=$_POST["norden"];
$estado=$_POST["cboEstados"];
$fechainicio=$_POST["fechainicio"];
$ano=$_POST["ano"];
if ($fechainicio<>"") { $fechainicio=$fechainicio; }
$fechafin=$_POST["fechafin"];
if ($fechafin<>"") { $fechafin=$fechafin; }
$cadena_busqueda=$_POST["cadena_busqueda"];
$where="";
if ($ano <> "") { $where=" AND movipecosacombus.ano_ordencom='$ano' ORDER BY norden DESC"; }
if ($almacen <> "") { $where=" AND movipecosacombus.almacen_ordencom='$almacen' ORDER BY norden DESC"; }
if ($oficina <> "") { $where=" AND movipecosacombus.oficina_ordencom='$oficina' ORDER BY norden DESC"; }
if ($norden <> "") { $where=" AND movipecosacombus.norden='$norden' ORDER BY norden DESC"; }
if ($estado > "0") { $where=" AND movipecosacombus.estado_ordencom='$estado' ORDER BY norden DESC"; }
if (($fechainicio!="") and ($fechafin!="")) {
     $where=" AND (DATE_FORMAT(STR_TO_DATE(movipecosacombus.fecha_orden,'%d/%m/%Y'), '%Y/%m/%d') >=DATE_FORMAT(STR_TO_DATE('".$fechainicio."','%d/%m/%Y'), '%Y/%m/%d') AND DATE_FORMAT(STR_TO_DATE(movipecosacombus.fecha_orden,'%d/%m/%Y'), '%Y/%m/%d') <=DATE_FORMAT(STR_TO_DATE('".$fechafin."','%d/%m/%Y'), '%Y/%m/%d') ) ORDER BY norden DESC";
} else {
	if ($fechainicio<>"") {
		$where=" AND (DATE_FORMAT(STR_TO_DATE(movipecosacombus.fecha_orden,'%d/%m/%Y'), '%Y/%m/%d') >=DATE_FORMAT(STR_TO_DATE('".$fechainicio."','%d/%m/%Y'), '%Y/%m/%d')ORDER BY norden DESC";
	} else {
		if ($fechafin<>"") {
			$where=" AND (DATE_FORMAT(STR_TO_DATE(movipecosacombus.fecha_orden,'%d/%m/%Y'), '%Y/%m/%d') <=DATE_FORMAT(STR_TO_DATE('".$fechafin."','%d/%m/%Y'), '%Y/%m/%d')ORDER BY norden DESC";
		}
	}
}

//$where.=" ORDER BY norden DESC";
$query_busqueda="SELECT count(*) as filas FROM movipecosacombus,oficinas,almacen WHERE movipecosacombus.almacen_ordencom=almacen.codigo_almacen AND movipecosacombus.oficina_ordencom=oficinas.codigo_oficina AND movipecosacombus.ano_ordencom='$ano' ".$where;
$rs_busqueda=mysql_query($query_busqueda);
$filas=mysql_result($rs_busqueda,0,"filas");
?>
<html>
	<head>
		<title>Pecosas</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
		function ver_factura(codfactura) {
			parent.location.href="ver_factura.php?codfactura=" + codfactura + "&cadena_busqueda=<? echo $cadena_busqueda?>";
		}
		
		function modificar_factura(norden,ano) {
				parent.location.href="modifica_pecosa.php?norden="+norden+"&ano="+ano+"";

		}
		
		function eliminar_factura(norden,ano,marcaestado) {
		  if (marcaestado==1){
			if (confirm("Atencion va a proceder a la Anulacion de una PECOSA Desea continuar?")) {
				parent.location.href="anula_orden.php?norden="+norden+"&ano="+ano+"";
			 }
		  }else{
		  alert("La PECOSA Ya Esta Anulada");
		  }		
		}


		function imprimir(norden,ano) {
 		    
			window.open("../fpdf/imprime_pecosa_combus.php?norden="+norden+"&ano="+ano+"");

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
					$sel_resultado = "SELECT norden,oficinas.nombre_oficina as nombre,movipecosacombus.fecha_orden as fecha, total_ordencom, estado_ordencom, ano_ordencom FROM movipecosacombus,oficinas WHERE movipecosacombus.oficina_ordencom=oficinas.codigo_oficina AND movipecosacombus.ano_ordencom='$ano' " . $where;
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
							<td width="6%"><div align="center"><a href="#"><img src="../img/print.png" width="16" height="16" border="0" onClick="imprimir('<?php echo $norden?>','<?php echo $ano_res?>')" title="Imprimir PECOSA Combustible"></a></div></td>
							<td width="6%"><div align="center"><a href="#"><img src="../img/eliminar.png" width="16" height="16" border="0" onClick="eliminar_factura('<?php echo $norden?>','<?php echo $ano_res?>','<?php echo $marcaestado?>')" title="Anular"></a></div></td>
						</tr>
				<?php
						$contador++;
					}
				} else { ?>
					</table>
					<table class="fuente8" width="87%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="100%" bgcolor="#C4E1FF" class="mensajeminimo"><?php echo "No hay ninguna PECOSA Combustible que cumpla con los criterios de b&uacute;squeda";?></td>
						</tr>
					</table>
				<?php } ?>					
				</div>
			</div>
		  </div>			
		</div>
	</body>
</html>
