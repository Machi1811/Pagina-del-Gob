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
/*'<?php echo $fechainicio;?>','<?php echo $fechafin;?>','<?php echo $ano;?>'*/
include ("../conexion.php");
 $result = mysql_query("SELECT * FROM anos  ORDER BY ano ASC ") or die( "Error en query:".mysql_error() ); 			

$cadena_busqueda = isset($_GET["cadena_busqueda"]) ? $_GET["cadena_busqueda"] : "";

if ($cadena_busqueda<>"") {
	$array_cadena_busqueda=split("~",$cadena_busqueda);
	$fechainicio=$array_cadena_busqueda[1];
	$fechafin=$array_cadena_busqueda[2];
	$ano=$array_cadena_busqueda[3];
	$oficina=$array_cadena_busqueda[4];
	$almacen=$array_cadena_busqueda[5];

} else {
	$fechainicio=date("d/m/Y");
	$fechafin=date("d/m/Y");
	$ano=date ("Y");
	$oficina="";
	$almacen="";
	//$despartida="";
	//$fuente="";
	//$tipodoc="02"; 
}


?>
<html>
	<head>
		<title>Reporte de Pecosas</title>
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


		
		function imprime_parte(fechainicio,fechafin,ano,almacen,oficina) {
			var fechainicio=document.getElementById("fechainicio").value;
			var fechafin=document.getElementById("fechafin").value;
			var ano=document.getElementById("ano").value;
			var oficina=document.getElementById("oficina").value;
			var almacen=document.getElementById("almacen").value;
			
		   if (oficina ==""){
		        if (almacen =="") {
		    	    window.open("../fpdf/listado_pecosas.php?fechainicio="+fechainicio+"&fechafin="+fechafin+"&ano="+ano+"");
				}	
		  }
           
           if (almacen !=""){
			   if (oficina ==""){
			      window.open("../fpdf/listado_pecosas.php?fechainicio="+fechainicio+"&fechafin="+fechafin+"&ano="+ano+"&almacen="+almacen+"");
			  }
		}

           if (oficina !=""){
			   if (almacen ==""){
			      window.open("../fpdf/listado_pecosas.php?fechainicio="+fechainicio+"&fechafin="+fechafin+"&ano="+ano+"&oficina="+oficina+"");
			  }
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
			var fechainicio=document.getElementById("fechainicio").value;
			var oficina=document.getElementById("oficina").value;
			var fechafin=document.getElementById("fechafin").value;
			var ano=document.getElementById("ano").value;
			var almacen=document.getElementById("almacen").value;
			var cadena="";
			cadena="~"+almacen+"~"+oficina+"~"+fechainicio+"~"+fechafin+"~"+ano+"~";

			return cadena;
			}
		
         function limpiar() {
			document.getElementById("form_busqueda").reset();
		}
		
		function abreVentana(){
			miPopup = window.open("ver_proveedores.php","miwin","width=2000,height=600,scrollbars=yes");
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
				<div class="mensajeminimo" id="tituloForm">Reporte de Pecosas </div>
				<div id="frmBusqueda">
				<form id="form_busqueda" name="form_busqueda" method="post" action="rejillapecosa.php" target="frame_rejilla">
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
					    <td>&nbsp;</td>
				      </tr>
					  <tr>
						  <td width="16%">Fecha de inicio</td>
						  <td width="68%"><input id="fechainicio" type="text" class="cajaPequena" NAME="fechainicio" maxlength="10" value="<? echo $fechainicio?>" readonly><img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0" id="Image1" onMouseOver="this.style.cursor='pointer'">
        <script type="text/javascript">
					Calendar.setup(
					  {
					inputField : "fechainicio",
					ifFormat   : "%d/%m/%Y",
					button     : "Image1"
					  }
					);
		</script>	</td>
						  <td width="5%">&nbsp;</td>
						  <td width="5%">&nbsp;</td>
						  <td width="6%">&nbsp;</td>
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
						  <td>Dependencia Solicitante</td>
						  <td colspan="2"><input name="oficina" type="text" id="oficina" class="cajaGrande"  value="<? echo $oficina?>" size="40" maxlength="60" autocomplete="off"></td>
						  <td>&nbsp;</td>
						  <td>&nbsp;</td>
					  </tr>
						<tr>
						  <td>Almacen:</td>
						  <td><input name="almacen" type="text" id="almacen" size="50" maxlength="100"></td>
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
				<td width="50%" align="left">N de Pecosas Encontradas 
				  <input id="filas" type="text" class="cajaPequena" NAME="filas" maxlength="5" readonly>
				<td width="50%" align="right">Mostrados 
				  <select name="paginas" id="paginas" onChange="paginar()">
		          </select></td>
			  </table>
				</div>
				<div id="cabeceraResultado" class="mensajeminimo">
					Relaci&oacute;n de Pecosas Emitidas </div>
				<div id="frmResultado">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">
						<tr class="cabeceraTabla">
							<td width="8%" class="totalResultado">item</td>
							<td width="8%" class="totalResultado">N.Pecosas</td>
							<td width="38%" class="totalResultado">REFERENCIA</td>							
							<td width="8%" class="totalResultado">IMPORTE</td>
							<td width="10%" class="totalResultado">FECHA</td>
							<td width="10%" class="totalResultado">ESTADO</td>
	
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
