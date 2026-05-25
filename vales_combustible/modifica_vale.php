<style type="text/css">
<!--
.Estilo1 {font-weight: bold}
-->
</style>
<body bgcolor="#C4E1FF">
<?php 
$norden=$_REQUEST['norden'];
$ano=$_REQUEST['ano'];

include ("../conexion.php"); 

$queEmp="DELETE FROM ordenlineatmpvales WHERE norden='$norden' AND ano_orden='$ano'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());

	$query_tmp="SELECT * FROM ordenlineavalescombus WHERE norden='$norden' AND ano_orden='$ano'  ORDER BY numlinea ASC";
	$rs_tmp=mysql_query($query_tmp);
	$contador=0;

	while ($contador < mysql_num_rows($rs_tmp)) {
		$ano=mysql_result($rs_tmp,$contador,"ano_orden");
		$numlinea=mysql_result($rs_tmp,$contador,"numlinea");
		$articulo=mysql_result($rs_tmp,$contador,"articulo");
		//echo 'esto es :'.$articulo;
		$desarticulo=mysql_result($rs_tmp,$contador,"desarticulo");
		$medida=mysql_result($rs_tmp,$contador,"medida");
		$cantidad=mysql_result($rs_tmp,$contador,"cantidad");
		$precio=mysql_result($rs_tmp,$contador,"precio");
		$importe=mysql_result($rs_tmp,$contador,"importe");		
		$observa=mysql_result($rs_tmp,$contador,"observa");
		$total=$total+$importe;
		$sel_insertar="INSERT INTO ordenlineatmpvales (id,norden,ano_orden,numlinea,articulo,desarticulo,medida,cantidad,precio,importe,nguia,tipodoc_refe,numero_refe,serie_arti,marca_arti,estado_arti,procedencia,almacen,oficina,proveedor,observa) VALUES ('','$norden','$ano','$numlinea', '$articulo','$desarticulo','$medida','$cantidad','$precio','$importe','','','','','','','','','','','$observa')";
		$rs_insertar=mysql_query($sel_insertar);		
      $contador++;
  }  
  
$queEmp="SELECT * FROM movivales where ano_ordencom = '$ano' AND norden='$norden'";
$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
$row=mysql_fetch_array($resEmp);
$norden="0000000".$norden;
$posicion=strlen($norden)-8;
$norden=substr($norden,$posicion,8);	
	

$codfacturatmp=$norden;

?>
<script language="javascript" src="scriptt.js"></script>
<html>
	<head>
		<title>Modifica Vales </title>



<script type="text/javascript">
function pepe(obj) {
  frm = obj.form;
//  frm.norden2.style.display = (obj.checked) ? 'block' : 'none';
  frm.norden2.value = frm.norden.value;
  }
</script>


	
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
		
<script type="text/javascript">
function ponerCeros(articulo) {
  while (articulo.value.length<8)
    articulo.value = '0'+articulo.value;
}
</script>

<script type="text/javascript">
function ponerCeros3(almacen) {
  while (almacen.value.length<3)
    almacen.value = '0'+almacen.value;
}
</script>


<script language="javascript" src="scriptt.js"></script>

<script type="text/javascript" src="../js/jquery-1.2.6.js"></script>

<script language="javascript">
$( document ).ready( function() {
    $("a[rel='pop-up']").click(function () {
        var caracteristicas = "height=300,width=700,scrollTo,resizable=1,scrollbars=1,location=0";
        nueva=window.open(this.href, 'Popup', caracteristicas);
        return false;
		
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


		
		<link href="../estilos/estilos.css" type="text/css" rel="stylesheet">
		<link href="../calendario/calendar-blue.css" rel="stylesheet" type="text/css">
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/lang/calendar-sp.js"></script>
		<script type="text/JavaScript" language="javascript" src="../calendario/calendar-setup.js"></script>
		<script language="javascript">
		var cursor;
		if (document.all) {
		// Está utilizando EXPLORER
		cursor='hand';
		} else {
		// Está utilizando MOZILLA/NETSCAPE
		cursor='pointer';
		}
		
		var miPopup
		function abreVentana(){
			miPopup = window.open("ver_proveedores.php","miwin","width=900,height=380,scrollbars=yes");

			miPopup.focus();
		}

		function inicio() {
					document.getElementById("modif").value=1;
					document.formulario_lineas.submit();
					document.getElementById("modif").value=0;
				}
		function abrefacturas(norden,ano){
            mipopup=window.open("ver_facturasMo.php?norden="+norden+"&ano="+ano+"","miwin","toolbars=0,width=900,height=380,scrollbars=yes");
			miPopup.focus();
		}
		function abreafecta(norden,ano){
            mipopup=window.open("afectacionoc.php?norden="+norden+"&ano="+ano+"","miwin","toolbars=0,width=1000,height=380,scrollbars=yes");
			miPopup.focus();
		}		

		function abreorden(){
			miPopup = window.open("ver_orden.php","miwin","width=900,height=380,scrollbars=yes");
			miPopup.focus();
		}
		function abrealmacen(){
			miPopup = window.open("ver_almacen.php","miwin","width=900,height=380,scrollbars=yes");
			miPopup.focus();
		}
		
		function ventanaArticulos(){
			var codigo=document.getElementById("nombresoli").value;
			if (codigo=="") {
				alert ("Debe introducir el Nombre");
			} else {
				miPopup = window.open("ver_articulos.php","miwin","width=1000,height=500,scrollbars=yes");
				miPopup.focus();
			}
		}
		
		function actualizar(norden,ano) {
			location.href="actulizalinea.php?norden="+norden+"&ano="+ano+"";
		}
		function cancelar() {
			location.href="vale.php";
		}

		function validarorden(){
			//var numerodoc=document.getElementById("numerodoc").value;
			var ano=document.getElementById("ano").value;
			var norden=document.getElementById("norden").value;
			
					//document.getElementById("modif").value=1;
				if (numerodoc=="00000000")	{
 				   alert ("Debe introducir el numero de la Nota de Entrada");
				   document.formulario_lineas.numerodoc.value="";
				 } else { 
					miPopup = window.open("comprobarorden.php?numerodoc="+numerodoc+"&ano="+ano+"&norden="+norden,"frame_datos","width=700,height=80,scrollbars=yes");
					
				    document.formulario_lineas.numerodoc.value="";
				
				}	
					//document.getElementById("modif").value=0;
		}		
		
		function limpiarcaja() {
			document.getElementById("nombresoli").value="";
			document.getElementById("placa").value="";
		}
		
		function actualizar_importe()
			{
				var precio=document.getElementById("precio").value;
				var cantidad=document.getElementById("cantidad").value;
				total=precio*cantidad;
				total=total;
				var original=parseFloat(total);
				var result=Math.round(original*100)/100 ;
				document.getElementById("importe").value=result;
			}

		
			
		function validar_cabecera()
			{
				var mensaje="";
				if (document.getElementById("nombresoli").value=="") mensaje+="  - Nombre\n";
				if (document.getElementById("fecha").value=="") mensaje+="  - Fecha\n";
				if (mensaje!="") {
					alert("Atencion, se han detectado las siguientes incorrecciones:\n\n"+mensaje);
				} else {
					document.getElementById("formulario").submit();
				}
			}	
		
		function validar() 
			{

				var mensaje="";
				var entero=0;
				var enteroo=0;

				if (document.getElementById("articulo").value=="") mensaje="  - Codigo Articulo\n";
				if (document.getElementById("desarticulo").value=="") mensaje+="  - Descripcion\n";
				if (document.getElementById("medida").value=="") mensaje+="  - Unidad de Medida\n";
				if (document.getElementById("precio").value=="") { 
							mensaje+="  - Falta el precio\n"; 
						} else {
							if (isNaN(document.getElementById("precio").value)==true) {
								mensaje+="  - El precio debe ser numerico\n";
							}
						}
				if (document.getElementById("cantidad").value=="") 
						{ 
						mensaje+="  - Falta la cantidad\n";
						} else {
							enteroo=parseFloat(document.getElementById("cantidad").value);
							if (isNaN(enteroo)==true) {
								mensaje+="  - La cantidad debe ser numerica\n";
							} else {
									document.getElementById("cantidad").value=enteroo;
								}
						}
//						} 
				if (mensaje!="") {
					alert("Atencion, se han detectado las siguientes incorrecciones:\n\n"+mensaje);
				} else {
  			            var original=parseFloat(document.getElementById("cantidad").value)*parseFloat(document.getElementById("precio").value);
						var original2=Math.round(original*100)/100 ;

 		                document.getElementById("preciototal").value=parseFloat(document.getElementById("preciototal").value) + parseFloat(original2);	
					
					calcula_igv();

					document.getElementById("formulario_lineas").submit();
					document.getElementById("articulo").value="";
					document.getElementById("desarticulo").value="";
					document.getElementById("medida").value="";
					document.getElementById("precio").value="";
					document.getElementById("cantidad").value=1;
				

				}
			}
			
		function calcula_igv() {
		    var porcen1=parseFloat(document.getElementById("igv").value)/100;
			var porcen2=1+porcen1;
			var calculo1=parseFloat(document.getElementById("preciototal").value)*porcen1;
			var tigv= calculo1/porcen2
			var subtotal=parseFloat(document.getElementById("preciototal").value)-tigv
			var result1=Math.round(subtotal*100)/100 ;
			var result2=Math.round(tigv*100)/100 ;
			document.getElementById("baseimponible").value=result1;
			document.getElementById("baseimpuestos").value=result2;
		}	
		</script>
	    <style type="text/css">
<!--
.Estilo1 {font-size: 24pt}
-->
        </style>
</head>

	<body onLoad="inicio()">
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
				<div class="ui-widget-header Estilo1" id="tituloForm">MODIFICA VALES DE COMBUSTIBLE</div>
				<div id="frmBusqueda">
				
				<form id="formulario" name="formulario" method="post" action="guardar_orden.php">
		          <table width="98%" border=0 cellpadding=3 cellspacing=0 class="fuente8">
                    <tr>
                      <td width="5%">Periodo:</td>
                      <td><input name="ano2" type="text" id="ano2" size="3" value="<?php echo $ano?>" maxlength="2" readonly="yes">
                        No.  Vale :
                        <input NAME="norden2" type="text" id="norden2" onBlur="ponerCeros(this)" onKeyPress="return tabular(event,this)" size="9"  onclick="validarorden()"  maxlength="10" value="<?php echo $norden ?>" readonly="yes" ></td>
                      <?php $hoy=date("d/m/Y"); ?>
                      <td>Fecha</td>
                      <td><input NAME="fecha" type="text" id="fecha" size="10" onKeyPress="return tabular(event,this)" maxlength="10" value="<?php echo $hoy?>" readonly="yes"  >
                          <img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0" id="Image1" onMouseOver="this.style.cursor='pointer'"></td>
                      <script type="text/javascript">
					Calendar.setup(
					  {
					inputField : "fecha",
					ifFormat   : "%d/%m/%Y",
					button     : "Image1"
					  }
					);
		          </script>
                    </tr>
  <?php
    $consulta = "Select * from movivales where norden='$norden' AND ano_ordencom='$ano'";
	$resultado = mysql_query($consulta, $conexion);
	$lafila=mysql_fetch_array($resultado);
      $observa=mysql_result($resultado,0,"observa_ordencom");

?>					
                    <tr>
                      <td><p>Unidad : </p></td>
                      <td><input name="nunidad" type="text" onKeyPress="return tabular(event,this)" id="nunidad" value="<?php echo $row[22];?>" style="text-transform:uppercase" size="30" maxlength="150"></td>
                      <td>N&deg; Placa:</td>
                      <td><input name="placa" type="text" id="placa" size="32" onKeyPress="return tabular(event,this)" value="<?php echo $row[23];?>" style="text-transform:uppercase" maxlength="50"></td>
                    </tr>
                    <tr>
                      <td>Nombre:</td>
                      <td colspan="3"><input name="nombresoli" type="text" style="text-transform:uppercase" id="nombresoli" value="<?php echo $row[21];?>" onKeyPress="return tabular(event,this)" size="80" maxlength="200">
                        D.N.I:
                        <label>
        <input name="dni" type="text" id="dni" size="10" onKeyPress="return tabular(event,this)" value="<?php echo $row[24];?>" maxlength="10">
      </label></td>
                    </tr>
                    <tr>
                      <td height="70"><p>&nbsp;</p>
                          <p>Observacion</p></td>
                      <td width="19%"><textarea name="observa" style="text-transform:uppercase" cols="35" id="observa"><?php echo $observa;?></textarea></td>
                      <td width="3%">IGV:
                        <input name="igv" type="text" onKeyPress="return tabular(event,this)" class="cajaPequena" id="igv" size="4" maxlength="4" value="18">
%</td>
                      </td>
                       </tr>
                  </table>
	            </div>

              <input id="norden" name="norden" type="hidden" value="<?php echo $norden?>">
			  <input id="ano" name="ano" type="hidden" value="<?php echo $ano?>" >	
			  <input id="accion" name="accion" value="modificar" type="hidden">			  			  
 </form>		  
 
     
			    <br>
			  <div id="frmBusqueda">
				<form id="formulario_lineas" name="formulario_lineas" method="post" action="frame_lineas2.php" target="frame_lineas">
                  <?php
			//	$modif=0;
				?>
                  <table class="fuente8" width="92%" cellspacing=0 cellpadding=3 border=0>
                    <tr>
                      <td width="7%"><div align="center"><strong>Codigo </strong></div></td>
                      <td width="62%"><div align="center"><strong>Descripcion del Articulo </strong></div></td>
                      <td width="6%"><div align="center"><strong>Unid.Med</strong></div></td>
                      <td width="6%"><div align="center"><strong>Cantidad</strong></div></td>
                      <td width="5%"><div align="center"><strong>Precio</strong></div></td>
                      <td width="14%">&nbsp;</td>
                    </tr>
                    <tr>
                      <td colspan="2"><input  type="text"  onkeypress="return tabular(event,this)" name="articulo" id="articulo" size="6"  maxlength="8"  readonly="yes">
                          <img src="../img/ver.png" width="16" height="16"  onClick="ventanaArticulos()" onMouseOver="style.cursor=cursor" title="Buscar articulos">
                          <input name="desarticulo" type="text" onKeyPress="return tabular(event,this)" id="desarticulo" size="35" maxlength="100" readonly="yes"></td>
                      <td><input NAME="medida" type="text" onKeyPress="return tabular(event,this)" id="medida" size="5" maxlength="10" readonly="yes"></td>
                      <td><input NAME="cantidad" type="text" onKeyPress="return tabular(event,this)"id="cantidad"  size="4" maxlength="10" value="1" onChange="actualizar_importe()"></td>
                      <td><input NAME="precio" type="text" onKeyPress="return tabular(event,this)" id="precio" size="5" maxlength="10" onChange="actualizar_importe()"></td>
                      <td><img src="../img/botonagregar.jpg" width="72" height="22" border="1" onClick="validar()" onMouseOver="style.cursor=cursor" title="Agregar articulo"></td>
                    </tr>
                  </table>
                  <?php
				$modif=0;
				?>
                  </div>
                  <br>
				<div id="frmBusqueda">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">

						<tr class="cabeceraTabla">
							<td width="5%" class="ui-widget-header">ITEM</td>
							<td width="14%" class="ui-widget-header">CODIGO</td>
							<td width="41%" class="ui-widget-header">DESCRIPCION</td>
							<td width="9%" class="ui-widget-header">und.med.</td>
							<td width="13%" class="ui-widget-header">CANTIDAD</td>
							<td width="9%" class="ui-widget-header">PRECIO Unitario </td>
							<td width="8%" class="ui-widget-header">IMPORTE S/.. </td>
							<td width="1%" class="ui-widget-header">&nbsp;</td>
						</tr>
				</table>
				<div id="lineaResultado">
				  <iframe width="100%" height="250" id="frame_lineas" name="frame_lineas" frameborder="0">
                  <ilayer width="100%" height="250" id="frame_lineas" name="frame_lineas"></ilayer>
				  </iframe>
				</div>					
			  </div>
			  <div id="frmBusqueda">
			
		        <div align="right">
		          <table width="25%" border=0 align="right" cellpadding=3 cellspacing=0 class="fuente8">
		            <tr>
		              <td width="27%" class="busqueda"></td>
				    <td width="73%" align="right"><div align="center">
				     
				      <input name="baseimponible" type="hidden" class="cajaTotales" id="baseimponible" value=0 size="12" readonly align="right">			
				      </div></td>
			      </tr>
		            <tr>
		              <td class="busqueda"></td>
				    <td align="right"><div align="center">
				      
				     
				      <input name="baseimpuestos" type="hidden" class="cajaTotales" id="baseimpuestos" value=0 size="12" readonly align="right">
				      </div></td>
			      </tr>
		            <tr>
		              <td class="busqueda"></td>
				    <td align="right"><div align="center">
				      
				      <input name="preciototal" type="hidden" class="cajaTotales" id="preciototal" value=0 size="12" readonly align="right">
				      </div></td>
			      </tr>
                  </table>
		        </div>
			  </div>
				<div id="botonBusqueda">					
			      <div align="center"><img src="../img/botonaceptar.jpg" width="85" height="22" onClick="validar_cabecera()" border="1" onMouseOver="style.cursor=cursor"><img src="../img/botoncerrar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
			        <input id="norden" name="norden" type="hidden" value="<?php echo $norden?>">
			        <input id="ano" name="ano" type="hidden" value="<?php echo $ano?>" >
					<input id="accion" name="accion" value="modificar" type="hidden">	
					<input id="modif" name="modif" value="0" type="hidden">	
				</div>
				</div>
		  		  <iframe id="frame_datos" name="frame_datos" width="0" height="0" frameborder="0">
                  <ilayer width="0" height="0" id="frame_datos" name="frame_datos"></ilayer>
		  		  </iframe>
				</form>
		  </div>
		  </div>
		</div>
	</body>
</html>
