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
<body bgcolor="#C4E1FF">

<?php
/*'<?php echo $fechainicio;?>','<?php echo $fechafin;?>','<?php echo $ano;?>'*/
include ("../conexion.php");
 $result = mysql_query("SELECT * FROM anos  ORDER BY ano ASC ") or die( "Error en query:".mysql_error() ); 			

$cadena_busqueda = isset($_GET["cadena_busqueda"]) ? $_GET["cadena_busqueda"] : "";

if ($cadena_busqueda<>"") {
	$array_cadena_busqueda=split("~",$cadena_busqueda);
	$ano=$array_cadena_busqueda[1];	
	$articulo=$array_cadena_busqueda[2];
	$fechainicio=$array_cadena_busqueda[3];
	$fechafin=$array_cadena_busqueda[4];


} else {


	$ano=date ("Y");
	$articulo="";
	$nombre="";
	$fechainicio=date("d/m/Y");
	$fechafin=date("d/m/Y");

	//$tipodoc="02"; 
}


?>
<html>
	<head>
		<title>Reporte de Kardex de Productos </title>
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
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

	function abrealmacen(){
			miPopup = window.open("ver_almacen.php","miwin","width=900,height=380,scrollbars=yes");
			miPopup.focus();
		}
		
		function imprime_parte() {
			var ano=document.getElementById("ano").value;
			var articulo=document.getElementById("articulo").value;
			var fechainicio=document.getElementById("fechainicio").value;
			var fechafin=document.getElementById("fechafin").value;			
		   if (articulo=="")  {		 	 	 
 			    window.open("../fpdf/reportekardex.php?ano="+ano+"&fechainicio="+fechainicio+"&fechafin="+fechafin+"");			 
		  } 
 		
	       if (articulo!=""){		   				 
				  window.open("../fpdf/reportekardex.php?articulo="+articulo+"&fechainicio="+fechainicio+"&fechafin="+fechafin+"&ano="+ano+"");			
			}
		 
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
			var ano=document.getElementById("ano").value;			
			var articulo=document.getElementById("articulo").value;
 		    var fechainicio=document.getElementById("fechainicio").value;
			var fechafin=document.getElementById("fechafin").value;			
			var cadena="";
			if (articulo=="") {
				cadena="~"+fechainicio+"~"+fechafin+"~"+ano+"~";
			}
			if (articulo!="") {	
 			   cadena="~"+articulo+"~"+fechainicio+"~"+fechafin+"~"+ano+"~";
			}	
			return cadena;
			}
		
         function limpiar() {
			document.getElementById("form_busqueda").reset();
		}
		
		function abreVentana(){
			miPopup = window.open("ver_articulos.php","miwin","width=2000,height=600,scrollbars=yes");
			miPopup.focus();			
		}
		

		function ventanaPartidas(){
//			var codigo=document.getElementById("proveedor").value;
//			if (codigo=="") {
//				alert ("Debe introducir el codigo del proveedor");
//			} else {
				miPopup = window.open("ver_partidas.php","miwin","width=1000,height=500,scrollbars=yes");
				miPopup.focus();
//			}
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
				<div class="mensajeminimo" id="tituloForm">Reporte de Kardex De Productos </div>
				<div id="frmBusqueda">
				<form id="form_busqueda" name="form_busqueda" method="post" action="rejillakardex.php" target="frame_rejilla">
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
                          </select>                        </td>
						  <td width="5%">&nbsp;</td>
						  <td width="5%">&nbsp;</td>
						  <td width="6%">&nbsp;</td>
					  </tr>
						<tr>
						  <td>Articulo</td>
						  <td colspan="2"><input  type="text"   name="articulo" id="articulo" size="8"  maxlength="20"  readonly="yes">
                              <img src="../img/filefind.gif" width="16" height="16"  onClick="abreVentana()" onMouseOver="style.cursor=cursor" title="Buscar Articulo">
                              <input name="nombre" type="text" id="nombre" size="60" maxlength="100" readonly="yes"></td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
					  </tr>
						
						<tr>
						  <td width="16%">Fecha de inicio</td>
						  <td width="68%"><input id="fechainicio" type="text" class="cajaPequena" NAME="fechainicio" maxlength="10" value="<? echo $fechainicio?>" >
						      <img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0" id="Image1" onMouseOver="this.style.cursor='pointer'">
                              <script type="text/javascript">
					Calendar.setup(
					  {
					inputField : "fechainicio",
					ifFormat   : "%d/%m/%Y",
					button     : "Image1"
					  }
					);
		                    </script>                          </td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
					  </tr>
						<tr>
						  <td>Fecha de fin</td>
						  <td><input id="fechafin" type="text" class="cajaPequena" NAME="fechafin" maxlength="10" value="<? echo $fechafin?>" >
						      <img src="../img/calendario.png" name="Image2" id="Image2" width="16" height="16" border="0" id="Image2" onMouseOver="this.style.cursor='pointer'">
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
  <script type="text/javascript">
	$fechainicio==document.getElementById("fechainicio").value;
	$fechafin=fechafin.value()
</script>

			 	<div id="botonBusqueda">
				<img src="../img/botonbuscar.jpg" width="69" height="22" border="1" onClick="buscar()" onMouseOver="style.cursor=cursor">
			    <img src="../img/botonlimpiar.jpg" width="69" height="22" border="1" onClick="limpiar()" onMouseOver="style.cursor=cursor">
				<img src="../img/botonimprimir.jpg" width="69" height="22" border="1" onClick="imprime_parte()" onMouseOver="style.cursor=cursor"></div>
			  <div id="lineaResultado">
			  <table class="fuente8" width="80%" cellspacing=0 cellpadding=3 border=1>
			  	<tr>
				<td width="50%" align="left">N de Registros Encontradas 
				  <input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly>
				<td width="50%" align="right">Mostrados 
				  <select name="paginas" id="paginas" onChange="paginar()">
		          </select></td>
			  </table>
				</div>
				<div id="cabeceraResultado" class="mensajeminimo">
					Relaci&oacute;n de Kardex Encontrados </div>
				<div id="frmResultado">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">
						<tr class="cabeceraTabla">
							<td width="5%" class="totalResultado">item</td>
							<td width="9%" class="totalResultado"><div align="center">Num.Doc</div></td>
							<td width="9%" class="totalResultado"><div align="center">Tipo Doc.</div></td>
							<td width="7%" class="totalResultado"><div align="center">Fecha</div></td>
							<td width="9%" class="totalResultado">C&oacute;digo</td>
							<td width="27%" class="totalResultado"><div align="center">Articulo</div></td>							
							<td width="7%" class="totalResultado">U.Medida</td>
							<td width="6%" class="totalResultado">Ingresos</td>
							<td width="7%" class="totalResultado">Salidas</td>
							<td width="14%" class="totalResultado">Saldo</td>
						</tr>
				</table>
				</div>
				<input type="hidden" id="iniciopagina" name="iniciopagina">
				<input type="hidden" id="cadena_busqueda" name="cadena_busqueda">
				<input type="hidden" id="total" name="total">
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
