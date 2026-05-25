<?php
include ("../conexion.php");
//include ("../funciones/fechas.php");
$total=0;
$almacen=substr($_POST["almacen"],0,3);
$ano=$_POST["ano"];
$articulo=$_POST["articulo"];

$cadena_busqueda=$_POST["cadena_busqueda"];
$where="";
//if ($partida <> "") { $where.=" AND partidas.codigo_partida='$partida' AND partidas.ano_partida='$ano'"; }
if ($ano <> "") { $where=" AND stock.ano='$ano' ORDER BY almacen,articulo DESC"; }
if ($articulo != "" and $almacen != "") {
	$where=" AND (stock.articulo='$articulo' and stock.almacen='$almacen' ) ORDER BY almacen,articulo DESC";
} else {
	if ($articulo!="" and $almacen == "") {
		$where=" AND (stock.articulo='$articulo' ) ORDER BY almacen,articulo DESC";
	} else {
		if ($articulo=="" and $almacen != "") {
			$where=" AND (stock.almacen='$almacen' ) ORDER BY almacen,articulo DESC";
		}
	}
}	


$query_busqueda="SELECT count(*) as filas FROM stock,productos,almacen WHERE stock.articulo=productos.codigo_producto AND stock.ano ='$ano' AND stock.almacen=almacen.codigo_almacen ".$where;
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
			<input type="hidden" name="articulo" id="articulo" value="<? echo $articulo?>">
			<input type="hidden" name="almacen" id="almacen" value="<? echo $almacen?>">
			
				<? $iniciopagina=$_POST["iniciopagina"];
				if (empty($iniciopagina)) { $iniciopagina=$_GET["iniciopagina"]; } else { $iniciopagina=$iniciopagina-1;}
				if (empty($iniciopagina)) { $iniciopagina=0; }
				if ($iniciopagina>$filas) { $iniciopagina=0; }
					if ($filas > 0) { ?>
						<? $sel_resultado="SELECT articulo,productos.nombre_producto as nombre,cantidading,cantidadsal,medida,saldo,ano,estado FROM stock,productos WHERE  stock.articulo=productos.codigo_producto AND stock.ano='$ano' ".$where;
						   $sel_resultado=$sel_resultado."  limit ".$iniciopagina.",10";
						   $res_resultado=mysql_query($sel_resultado);
						   $contador=0;
						   $marcaestado=0;						   
						   while ($contador < mysql_num_rows($res_resultado)) { 

 							      $articulo=mysql_result($res_resultado,$contador,"articulo");
							      $ano=mysql_result($res_resultado,$contador,"ano");								  
				    		 	  $marcaestado=mysql_result($res_resultado,$contador,"estado");

								if (mysql_result($res_resultado,$contador,"estado") == 1) { $estado="Normal"; } else { $estado="Anulada"; } 
								if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>										
						    <tr class="<? echo $fondolinea?>">
							<td class="aCentro" width="8%"><? echo $contador+1;?></td>
							<td width="15%"><div align="center"><? echo mysql_result($res_resultado,$contador,"articulo")?></div></td>
							<td width="40%"><div align="left"><? echo mysql_result($res_resultado,$contador,"nombre")?></div></td>							
							<td width="6%"><div align="left"><? echo substr(mysql_result($res_resultado,$contador,"medida"),0,10)?></div></td>							
							<td width="10%"><div align="right"><? echo number_format(mysql_result($res_resultado,$contador,"cantidading"),2,".",",")?></div></td>
							<td class="aDerecha" width="10%"><div align="right"><? echo number_format(mysql_result($res_resultado,$contador,"cantidadsal"),2,".",",")?></div></td>

<td class="aDerecha" width="10%"><div align="right"><? echo number_format(mysql_result($res_resultado,$contador,"saldo"),2,".",",")?></div></td>
														
							
						</tr>
						<? $contador++;
							}
						?>			
					</table>
					<? } else { ?>
					<table class="fuente8" width="87%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="100%" bgcolor="#C4E1FF" class="mensajeminimo"><?php echo "No hay ningun Registro que cumpla con los criterios de b&uacute;squeda";?></td>
					    </tr>
					</table>					
					<? } ?>					
				</div>
			</div>
		  </div>			
		</div>
	</body>
</html>
