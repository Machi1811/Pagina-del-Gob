<?php
include ("../conexion.php");
//include ("../funciones/fechas.php");
$total=0;
$ano=$_POST["ano"];
$articulo=$_POST["articulo"];

  $fechainicio=$_POST["fechainicio"];
if ($fechainicio<>"") { $fechainicio=$fechainicio; }
      $fechafin=$_POST["fechafin"];
if ($fechafin<>"") { $fechafin=$fechafin; }

$cadena_busqueda=$_POST["cadena_busqueda"];
$where="";
//if ($ctacte <> "") { $where=" AND depositos.desctacte='$ctacte' ORDER BY fecha_deposito,numero_deposito DESC"; }
if ($articulo != "" and $fechainicio != "" and $fechafin != "" ) { $where="  AND kardex.articulo='$articulo' AND (DATE_FORMAT(STR_TO_DATE(kardex.fecha,'%d/%m/%Y'), '%Y/%m/%d') >=DATE_FORMAT(STR_TO_DATE('".$fechainicio."','%d/%m/%Y'), '%Y/%m/%d') AND DATE_FORMAT(STR_TO_DATE(kardex.fecha,'%d/%m/%Y'), '%Y/%m/%d') <=DATE_FORMAT(STR_TO_DATE('".$fechafin."','%d/%m/%Y'), '%Y/%m/%d'))ORDER BY STR_TO_DATE(fecha,'%d/%m/%Y') ASC"; }

if ($articulo == "" and $fechainicio != "" and $fechafin != "" ) { $where=" AND (DATE_FORMAT(STR_TO_DATE(kardex.fecha,'%d/%m/%Y'), '%Y/%m/%d') >=DATE_FORMAT(STR_TO_DATE('".$fechainicio."','%d/%m/%Y'), '%Y/%m/%d') AND DATE_FORMAT(STR_TO_DATE(kardex.fecha,'%d/%m/%Y'), '%Y/%m/%d') <=DATE_FORMAT(STR_TO_DATE('".$fechafin."','%d/%m/%Y'), '%Y/%m/%d') )ORDER BY STR_TO_DATE(fecha,'%d/%m/%Y') DESC"; }
if ($ano <> "" and $articulo=="") { $where=" AND kardex.ano='$ano' ORDER BY STR_TO_DATE(fecha,'%d/%m/%Y') ASC"; }
if ($articulo == "" and $fechainicio != "" and $fechafin != "") {
	$where=" AND (DATE_FORMAT(STR_TO_DATE(kardex.fecha,'%d/%m/%Y'), '%Y/%m/%d') >=DATE_FORMAT(STR_TO_DATE('".$fechainicio."','%d/%m/%Y'), '%Y/%m/%d') AND DATE_FORMAT(STR_TO_DATE(kardex.fecha,'%d/%m/%Y'), '%Y/%m/%d') <=DATE_FORMAT(STR_TO_DATE('".$fechafin."','%d/%m/%Y'), '%Y/%m/%d') ) ORDER BY STR_TO_DATE(fecha,'%d/%m/%Y') ASC";
} 

$query_busqueda="SELECT count(*) as filas FROM kardex WHERE  ano='$ano' ".$where;
$rs_busqueda=mysql_query($query_busqueda);
$filas=mysql_result($rs_busqueda,0,"filas");

?> 
<html>
	<head>
		<title>Proveedores</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<script language="javascript">
		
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
			<input type="hidden" name="partida" id="partida" value="<? echo $articulo?>">
			
				<? $iniciopagina=$_POST["iniciopagina"];
				if (empty($iniciopagina)) { $iniciopagina=$_GET["iniciopagina"]; } else { $iniciopagina=$iniciopagina-1;}
				if (empty($iniciopagina)) { $iniciopagina=0; }
				if ($iniciopagina>$filas) { $iniciopagina=0; }
					if ($filas > 0) { ?>
						<? $sel_resultado="SELECT ano,numero,fecha,articulo,desarticulo,cantidading,cantidadsal,estado,destipodoc,medida FROM kardex WHERE ano='$ano' ".$where;
						   $sel_resultado=$sel_resultado."  limit ".$iniciopagina.",10";
						   $res_resultado=mysql_query($sel_resultado);
						   $contador=0;
						   $marcaestado=0;
						   $saldo=0;						   
						   while ($contador < mysql_num_rows($res_resultado)) { 

 							      $numero=mysql_result($res_resultado,$contador,"numero");
							      $ano=mysql_result($res_resultado,$contador,"ano");
								  $ingreso=mysql_result($res_resultado,$contador,"cantidading");								  
								  $salida=mysql_result($res_resultado,$contador,"cantidadsal");								  
						          $saldo=$saldo+($ingreso-$salida);
								$marcaestado=mysql_result($res_resultado,$contador,"estado");
								if (mysql_result($res_resultado,$contador,"estado") == 1) { $estado="Normal"; } else { $estado="Anulada"; } 
								if ($contador % 2) { $fondolinea="itemParTabla"; } else { $fondolinea="itemImparTabla"; }?>
						<tr class="<?php echo $fondolinea?>">
							<td class="aCentro" width="6%"><? echo $contador+1;?></td>
							<td width="8%"><div align="left"><? echo mysql_result($res_resultado,$contador,"numero")?></div></td>							
							<td width="7%"><div align="left"><? echo substr(mysql_result($res_resultado,$contador,"destipodoc"),0,11)?></div></td>		
							<td width="8%"><div align="center"><? echo mysql_result($res_resultado,$contador,"fecha")?></div></td>				
							<td width="9%"><div align="center"><? echo mysql_result($res_resultado,$contador,"articulo")?></div></td>
							<td width="20%"><div align="left"><? echo substr(mysql_result($res_resultado,$contador,"desarticulo"),0,35)?></div></td>							
							<td width="5%"><div align="center"><? echo substr(utf8_decode(strtoupper(mysql_result($res_resultado,$contador,"medida"))),0,10)?></div></td>							
							<td width="9%"><div align="right"><? echo number_format(mysql_result($res_resultado,$contador,"cantidading"),2,".",",")?></div></td>
							<td width="8%"><div align="right"><? echo number_format(mysql_result($res_resultado,$contador,"cantidadsal"),2,".",",")?></div></td>
						<td class="aDerecha" width="9%"><div align="center"><? echo $saldo?></div></td>
							
						</tr>
						<? $contador++;
							}
						?>			
					</table>
					<? } else { ?>
					<table class="fuente8" width="87%" cellspacing=0 cellpadding=3 border=0>
						<tr>
							<td width="100%" bgcolor="#C4E1FF" class="mensajeminimo"><?php echo "No hay ningun Documento que cumpla con los criterios de b&uacute;squeda";?></td>
					    </tr>
					</table>					
					<? } ?>					
				</div>
			</div>
		  </div>			
		</div>
	</body>
</html>
