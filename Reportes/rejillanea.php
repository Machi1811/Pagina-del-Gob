<?php
include ("../conexion.php");
//include ("../funciones/fechas.php");
$total=0;
$fechainicio=$_POST["fechainicio"];
$ano=$_POST["ano"];
$proveedor=$_POST["proveedor"];
$almacen=substr($_POST["almacen"],0,3);

if ($fechainicio<>"") { $fechainicio=$fechainicio; }
$fechafin=$_POST["fechafin"];
if ($fechafin<>"") { $fechafin=$fechafin; }

$cadena_busqueda=$_POST["cadena_busqueda"];
$where="";
//if ($partida <> "") { $where.=" AND partidas.codigo_partida='$partida' AND partidas.ano_partida='$ano'"; }
if ($ano <> "") { $where=" AND movineas.ano_ordencom='$ano' ORDER BY fecha_orden,norden DESC"; }
if ($fechainicio != "" and $fechafin != "" and $proveedor == "" and $almacen == "") {
	$where=" AND (DATE_FORMAT(STR_TO_DATE(movineas.fecha_orden,'%d/%m/%Y'), '%Y/%m/%d') >=DATE_FORMAT(STR_TO_DATE('".$fechainicio."','%d/%m/%Y'), '%Y/%m/%d') AND DATE_FORMAT(STR_TO_DATE(movineas.fecha_orden,'%d/%m/%Y'), '%Y/%m/%d') <=DATE_FORMAT(STR_TO_DATE('".$fechafin."','%d/%m/%Y'), '%Y/%m/%d') ) ORDER BY fecha_orden,norden DESC";
} else {
	if ($fechainicio<>"" and $proveedor == "" and $almacen == "") {
		$where=" AND (DATE_FORMAT(STR_TO_DATE(movineas.fecha_orden,'%d/%m/%Y'), '%Y/%m/%d') >=DATE_FORMAT(STR_TO_DATE('".$fechainicio."','%d/%m/%Y'), '%Y/%m/%d')ORDER BY fecha_orden,norden DESC";
	} else {
		if ($fechafin<>"" and $proveedor == "" and $almacen == "") {
			$where=" AND (DATE_FORMAT(STR_TO_DATE(movineas.fecha_orden,'%d/%m/%Y'), '%Y/%m/%d') <=DATE_FORMAT(STR_TO_DATE('".$fechafin."','%d/%m/%Y'), '%Y/%m/%d')ORDER BY fecha_orden,norden DESC";
		}
	}
	if ($fechainicio != "" and $fechafin != "" and $proveedor != "" and $almacen == ""){
   	$where=" AND (DATE_FORMAT(STR_TO_DATE(movineas.fecha_orden,'%d/%m/%Y'), '%Y/%m/%d') >=DATE_FORMAT(STR_TO_DATE('".$fechainicio."','%d/%m/%Y'), '%Y/%m/%d') AND DATE_FORMAT(STR_TO_DATE(movineas.fecha_orden,'%d/%m/%Y'), '%Y/%m/%d') <=DATE_FORMAT(STR_TO_DATE('".$fechafin."','%d/%m/%Y'), '%Y/%m/%d') ) AND movineas.proveedor_ordencom='$proveedor' ORDER BY fecha_orden,norden DESC";
	}else{
	  if ($fechainicio != "" and $fechafin != "" and $proveedor == "" and $almacen != ""){
   	$where=" AND (DATE_FORMAT(STR_TO_DATE(movineas.fecha_orden,'%d/%m/%Y'), '%Y/%m/%d') >=DATE_FORMAT(STR_TO_DATE('".$fechainicio."','%d/%m/%Y'), '%Y/%m/%d') AND DATE_FORMAT(STR_TO_DATE(movineas.fecha_orden,'%d/%m/%Y'), '%Y/%m/%d') <=DATE_FORMAT(STR_TO_DATE('".$fechafin."','%d/%m/%Y'), '%Y/%m/%d') ) AND movineas.almacen_ordencom='$almacen' ORDER BY fecha_orden,norden DESC";
	   
	}
   }
}	

$query_busqueda="SELECT count(*) as filas FROM movineas,proveedores WHERE movineas.proveedor_ordencom=proveedores.ruc_provee AND movineas.ano_ordencom='$ano' ".$where;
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
		
		function modificar_factura(nrecibo,ano,tipodoc) {
				parent.location.href="modificar_factura.php?nrecibo="+nrecibo+"&ano="+ano+"&tipodoc="+tipodoc+"";

		}
		
		function eliminar_factura(nrecibo,tipo_doc) {
			if (confirm("Atencion va a proceder a la Anulacion de una Orden de Compra. Desea continuar?")) {
				parent.location.href="eliminar_orden.php?norden=" + norden + "&ano="+ano+"&cadena_busqueda=<? echo $cadena_busqueda?>";
			}
		}

		function imprimir(nrecibo,ano,tipodoc) {
 		    
			window.open("../fpdf/imprimir_recibo.php?nrecibo="+nrecibo+"&ano="+ano+"&tipodoc="+tipodoc+"");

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
			//parent.document.form_busqueda.total.value=total;
			parent.document.form_busqueda.paginas.innerHTML="";		
			while (contador<=numfilas) {
				texto=contador + "-" + parseInt(contador+9);
				if (indi==contador) {
					parent.document.form_busqueda.paginas.options[indice]=new Option (texto,contador);
					parent.document.form_busqueda.paginas.options[indice].selected=true;
					//parent.document.form_busqueda.total.options[indice].new Option (texto,total);
				} else {
					parent.document.form_busqueda.paginas.options[indice]=new Option (texto,contador);
					//parent.document.form_busqueda.total.options[indice].new Option (texto,total);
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
			<input type="hidden" name="numfilas" id="numfilas" value="<? echo $filas?>">		
			<input type="hidden" name="fechainicio" id="fechainicio" value="<? echo $fechainicio?>">
			<input type="hidden" name="fechafin" id="fechafin" value="<? echo $fechafin?>">
			<input type="hidden" name="proveedor" id="proveedor" value="<? echo $proveedor?>">
			<input type="hidden" name="almacen" id="almacen" value="<? echo $almacen?>">
			
				<? $iniciopagina=$_POST["iniciopagina"];
				if (empty($iniciopagina)) { $iniciopagina=$_GET["iniciopagina"]; } else { $iniciopagina=$iniciopagina-1;}
				if (empty($iniciopagina)) { $iniciopagina=0; }
				if ($iniciopagina>$filas) { $iniciopagina=0; }
					if ($filas > 0) { ?>
						<? $sel_resultado="SELECT norden,proveedores.nombre_provee as nombre, movineas.fecha_orden as fecha,total_ordencom,estado_ordencom, ano_ordencom FROM movineas,proveedores WHERE  movineas.proveedor_ordencom=proveedores.ruc_provee AND movineas.ano_ordencom='$ano' ".$where;
						   $sel_resultado=$sel_resultado."  limit ".$iniciopagina.",10";
						   $res_resultado=mysql_query($sel_resultado);
						   $contador=0;
						   $marcaestado=0;						   
						   while ($contador < mysql_num_rows($res_resultado)) { 

 							      $nrecibo=mysql_result($res_resultado,$contador,"norden");
							      $ano=mysql_result($res_resultado,$contador,"ano_ordencom");								  
				    		 	  $marcaestado=mysql_result($res_resultado,$contador,"estado_ordencom");

								if (mysql_result($res_resultado,$contador,"estado_ordencom") == 1) { $estado="Normal"; } else { $estado="Anulada"; } 
								if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>										
						    <tr class="<? echo $fondolinea?>">
							<td class="aCentro" width="8%"><? echo $contador+1;?></td>
							<td width="10%"><div align="center"><? echo mysql_result($res_resultado,$contador,"norden")?></div></td>
							<td width="30%"><div align="left"><? echo mysql_result($res_resultado,$contador,"nombre")?></div></td>							
							<td width="8%"><div align="right"><? echo number_format(mysql_result($res_resultado,$contador,"total_ordencom"),2,".",",")?></div></td>
							<td class="aDerecha" width="10%"><div align="center"><? echo mysql_result($res_resultado,$contador,"fecha")?></div></td>
							<td class="aDerecha" width="10%"><div align="center"><? echo $estado?></div></td>
						</tr>
						<? $contador++;
							}
						?>			
					</table>
					<? } else { ?>
					<table class="fuente8" width="87%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="100%" bgcolor="#C4E1FF" class="mensajeminimo"><?php echo "No hay ningun Documento de Ingresos que cumpla con los criterios de b&uacute;squeda";?></td>
					    </tr>
					</table>					
					<? } ?>					
				</div>
			</div>
		  </div>			
		</div>
	</body>
</html>
