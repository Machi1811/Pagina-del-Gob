<?php
session_start();
$perfil = isset($_SESSION['nivel']) ? $_SESSION['nivel'] : '';
?>
<style type="text/css">
<!--
.Estilo12 {color: #C4E1FF}
.Estilo13 {
	color: #C4E1FF;
	font-weight: bold;
}
.Estilo14 {color: #C4E1FF}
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

<link type="text/css" rel="stylesheet"  href="../js/css/jquery-ui-1.8.4.custom.css" />
<script type="text/javascript" src="../js/jquery-1.4.2.min.js"></script>
<script type="text/javascript" src="../js/jquery-ui-1.8.4.custom.min.js"></script>
<script type="text/javascript">
  $ (function(){
      $('#almacen').autocomplete({
	    source : 'autoalmacen.php'
	  });
  });

</script>

<link type="text/css" rel="stylesheet"  href="../js/css/jquery-ui-1.8.4.custom.css" />
<script type="text/javascript" src="../js/jquery-1.4.2.min.js"></script>
<script type="text/javascript" src="../js/jquery-ui-1.8.4.custom.min.js"></script>
<script type="text/javascript">
  $ (function(){
      $('#oficina').autocomplete({
	    source : 'autooficina.php'
	  });
  });

</script>
<body bgcolor="#C4E1FF">
<?php
include ("../conexion.php");
 $result = mysql_query("SELECT * FROM anos  ORDER BY ano ASC ") or die( "Error en query:".mysql_error() ); 			

$cadena_busqueda = isset($_GET["cadena_busqueda"]) ? $_GET["cadena_busqueda"] : "";

if ($cadena_busqueda<>"") {
	$array_cadena_busqueda=split("~",$cadena_busqueda);
	$almacen=$array_cadena_busqueda[1];
	$oficina=$array_cadena_busqueda[2];
	$norden=$array_cadena_busqueda[3];
	$cboEstados=$array_cadena_busqueda[4];
	$fechainicio=$array_cadena_busqueda[5];
	$fechafin=$array_cadena_busqueda[6];
	$ano=$array_cadena_busqueda[7];
} else {
	$almacen="";
	$oficina="";
	$norden="";
	$cboEstados="";
	$fechainicio="";
	$fechafin="";
	$ano=date ("Y"); 
}
?>
<html>
	<head>
		<title>PECOSAS</title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
<script type="text/javascript">
function ponerCeros(nrecibo) {
  while (norden.value.length<8)
    norden.value = '0'+norden.value;
}
</script>				
		
		<script language="javascript">
		var cursor;
		if (document.all) {
		// Est� utilizando EXPLORER
		cursor='hand';
		} else {
		// Est� utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		function inicio() {
			document.getElementById("form_busqueda").submit();
		}


 
function pon_prefijo(cat) {
	parent.opener.document.formulario.ano.value=cat;
	parent.window.close();
}


		
		function nueva_factura() {
  		 	location.href="nueva_pecosa.php";
			
		}
		
		function buscar() {
			var cadena;
			cadena=hacer_cadena_busqueda();
			document.getElementById("cadena_busqueda").value=cadena;
			if (document.getElementById("iniciopagina").value=="") {
				document.getElementById("iniciopagina").value=1;
			} else {
				document.getElementById("iniciopagina").value=document.getElementById("paginas").value;
			}
			document.getElementById("form_busqueda").submit();
		}
		
		function paginar() {
			document.getElementById("iniciopagina").value=document.getElementById("paginas").value;
			document.getElementById("form_busqueda").submit();
		}
		
		function hacer_cadena_busqueda() {
			var almacen=document.getElementById("almacen").value;
			var oficina=document.getElementById("oficina").value;
			var norden=document.getElementById("norden").value;			
			var cboEstados=document.getElementById("cboEstados").value;
			var fechainicio=document.getElementById("fechainicio").value;
			var fechafin=document.getElementById("fechafin").value;
			var ano=document.getElementById("ano").value;
			var cadena="";
			cadena="~"+almacen+"~"+oficina+"~"+norden+"~"+cboEstados+"~"+fechainicio+"~"+fechafin+"~"+ano+"~";
			return cadena;
			}
		
		function limpiar() {
			document.getElementById("form_busqueda").reset();
		}
		
		function abreVentana(){
			miPopup = window.open("ventana_proveedores.php","miwin","width=700,height=380,scrollbars=yes");
			miPopup.focus();
		}
		
		
		</script>
	    <style type="text/css">
<!--
.Estilo2 {font-size: 10pt}
-->
        </style>
		
</head>
	<body onLoad="inicio()">
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
				<div class="mensajeminimo" id="tituloForm">Consulta de Pecosas Combustible </div>
				<div id="frmBusqueda">
				<form id="form_busqueda" name="form_busqueda" method="post" action="rejilla.php" target="frame_rejilla">
					<table style="
    -moz-border-radius: 6px;
 -webkit-border-radius: 6px;-webkit-box-shadow: 4px 4px 5px #000; -moz-boz-shadow: 4px 4px 4px #000;
 "  class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>					
						<tr>
						  <td>Periodo:</td>
						  <td><select name="ano" size="1" id="ano">
                              <?php 

							while($row = mysql_fetch_array($result)) 
								{ 
								$cat = $row['ano'];
				
								?>
                              <option value="<?=$cat?>" <?php if($cat == $ano) echo "selected"; ?>>
                              <?=$cat?>
                              </option>
                              <?php 
								
				
								} 
								?>
                          </select></td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td align="right"></td>
					  </tr>
						<tr>
							<td width="16%">Almac&eacute;n de Salida </td>
							<td width="68%"><input NAME="almacen" type="text" id="almacen" style="text-transform:uppercase" class="cajaGrande"  value="<? echo $almacen?>" size="40" maxlength="60" autocomplete="off">						  </td>
							<td width="5%">&nbsp;</td>
							<td width="5%">&nbsp;</td>
							<td width="6%" align="right"></td>
						</tr>
						<tr>
							<td>Dependencia Solicitante</td>
							<td><input name="oficina" type="text" id="oficina" class="cajaGrande"  value="<? echo $oficina?>" size="40" maxlength="60" autocomplete="off"></td>
							<td>&nbsp;</td>
							<td>&nbsp;</td>
						</tr>
						<tr>
						  <td>Num. PECOSA </td>
						  <td><input id="norden" type="text" class="cajaPequena" NAME="norden" onBlur="ponerCeros(this)"maxlength="15" value="<? echo $norden?>"></td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
					  </tr>
						<tr>
							<td>Estado</td>
							<td><select id="cboEstados" name="cboEstados" class="comboMedio">
								<option value="0" selected>Todos los estados</option>
								<option value="1">Normal</option>
								<option value="2">Anulada</option>			
								</select></td>
					    </tr>
					  <tr>
						  <td>Fecha de inicio</td>
						  <td><input id="fechainicio" type="text" class="cajaPequena" NAME="fechainicio" maxlength="10" value="<? echo $fechainicio?>" readonly><img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0" id="Image1" onMouseOver="this.style.cursor='pointer'">
        <script type="text/javascript">
					Calendar.setup(
					  {
					inputField : "fechainicio",
					ifFormat   : "%d/%m/%Y",
					button     : "Image1"
					  }
					);
		</script>	</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
					  </tr>
						<tr>
						  <td>Fecha de fin</td>
						  <td><input id="fechafin" type="text" class="cajaPequena" NAME="fechafin" maxlength="10" value="<? echo $fechafin?>" readonly><img src="../img/calendario.png" name="Image2" id="Image2" width="16" height="16" border="0" id="Image2" onMouseOver="this.style.cursor='pointer'">
        <script type="text/javascript">
					Calendar.setup(
					  {
					inputField : "fechafin",
					ifFormat   : "%d/%m/%Y",
					button     : "Image2"
					  }
					);
		</script></td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
					  </tr>
						<tr>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
					  </tr>
						
						<tr>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
					  </tr>
					</table>
			  </div>
			 	<div id="botonBusqueda">
				<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor">
			    <img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar()" onMouseOver="style.cursor=cursor">
				<img src="../img/botonagregar.jpg" width="69" height="22" border="1" onClick="nueva_factura()" onMouseOver="style.cursor=cursor">					
				</div>
			  <div id="lineaResultado">
			  <table class="fuente8" width="80%" cellspacing=0 cellpadding=3 border=1>
			  	<tr>
				<td width="50%" align="left">N de PECOSAS encontradas 
				  <input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly></td>
				<td width="50%" align="right">Mostrados <select name="paginas" id="paginas" onChange="paginar()">
		          </select></td>
			  </table>
				</div>
				<div id="cabeceraResultado" class="mensajeminimo">
					Relaci&oacute;n de PECOSAS Combustible</div>
				<div id="frmResultado">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">
						<tr class="cabeceraTabla">
							<td width="8%" class="totalResultado">item</td>
							<td width="8%" class="totalResultado">Numero.de PECOSA </td>
							<td width="38%" class="totalResultado">REFERENCIA</td>							
							<td width="8%" class="totalResultado">IMPORTE</td>
							<td width="10%" class="totalResultado">FECHA</td>
							<td width="10%" class="totalResultado">ESTADO</td>
							<td width="6%" class="totalResultado">Modifica</td>
							<td width="6%" class="totalResultado">Imprime</td>
							<td width="6%" class="totalResultado">Anula</td>
						</tr>
				</table>
				</div>
				<input type="hidden" id="iniciopagina" name="iniciopagina">
				<input type="hidden" id="cadena_busqueda" name="cadena_busqueda">
				
			</form>
				<div id="lineaResultado">
					<iframe width="100%" height="250" id="frame_rejilla" name="frame_rejilla" frameborder="0">
						<ilayer width="100%" height="250" id="frame_rejilla" name="frame_rejilla"></ilayer>
					</iframe>
					<iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
					<ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
					</iframe>
				</div>
			</div>
		  </div>			
		</div>
</body>
</html>
