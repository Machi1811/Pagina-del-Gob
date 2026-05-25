<?php
//session_start();
////$perfil=$_SESSION['perfil'];
//if ($_SESSION['nivel']!= "al"){
?>
<?php
date_default_timezone_set('America/Lima');
?>
<body bgcolor="#C4E1FF">
<?php 
$ano=date ("Y"); 
$modif=0 ;
include ("conexion.php"); 
//$queEmp="SELECT * FROM moviservicios where ano_ordencom like '%".$ano."%'";
//$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
//$enlaces=mysql_num_rows($resEmp);

$tipodoc="02";
//$consulta="SELECT * FROM numero where ano = '$ano' AND tipo='$tipodoc'";
//$resultado=mysql_query($consulta, $conexion);
//$lafila=mysql_fetch_array($resultado);
//$enlaces=$lafila["numero"];	

//$norden=$enlaces+1;
//$norden="0000000".$norden;
$norden="00000000";
$posicion=strlen($norden)-8;
$norden=substr($norden,$posicion,8);
$hoy=date("d/m/Y"); 
$queEmpmovi="SELECT * FROM controlos";
$resEmpmovi=mysql_query($queEmpmovi, $conexion)or die(mysql_error());
$enlacesmovi=mysql_num_rows($resEmpmovi);
$id=$enlacesmovi+1;

$fec=date("d/m/Y");
$sel_fact="INSERT INTO controlos (id,fecha) VALUE ('$id','$fec')";
$rs_fact=mysql_query($sel_fact);
$ides=mysql_insert_id();

$codfacturatmp=$norden;

?>
<script language="javascript" src="scriptt.js"></script>
<html>
	<head>
		<title>Ingreso de Ordenes de Servicio</title>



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
			miPopup = window.open("ver_proveedores.php","miwin","width=2000,height=600,scrollbars=yes");

			miPopup.focus();
		}

		function abrefacturas(id,ano){		 
            mipopup=window.open("ver_facturas.php?id="+id+"&ano="+ano+"","miwin","toolbars=0,width=900,height=380,scrollbars=yes");
			miPopup.focus();
		}
		function abreafecta(id,ano){
            mipopup=window.open("afectacionoc.php?id="+id+"&ano="+ano+"","miwin","toolbars=0,width=1000,height=380,scrollbars=yes");
			miPopup.focus();
		}		
		function abrealmacen(){
			miPopup = window.open("ver_almacen.php","miwin","width=900,height=380,scrollbars=yes");
			miPopup.focus();
		}
		
		function ventanaArticulos(){
			var codigo=document.getElementById("proveedor").value;
			if (codigo=="") {
				alert ("Debe introducir el codigo del proveedor");
			} else {
				miPopup = window.open("ver_articulos.php","miwin","width=1000,height=500,scrollbars=yes");
				miPopup.focus();
			}
		}
		
		function actualizar(norden,ano) {
			location.href="actulizalinea.php?norden="+norden+"&ano="+ano+"";
		}
		function cancelar() {
			location.href="ordenservicio.php";
		}

		function validarorden() {
            parent.opener.document.formulario_lineas.orden2.value=formulario.norden.text;
		}
		
		function limpiarcaja() {
			document.getElementById("nombre").value="";
			document.getElementById("direccion").value="";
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
				if (document.getElementById("nombre").value=="") mensaje+="  - Nombre\n";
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

	<body>
		<div id="pagina">
			<div id="zonaContenido">
				<div align="center">
				<div class="ui-widget-header Estilo1" id="tituloForm">Orden de Servicio </div>
				<div id="frmBusqueda">
				<form id="formulario" name="formulario" method="post" action="guardar_orden.php">
					<table class="fuente8" width="98%" cellspacing=0 cellpadding=3 border=0>
						<tr>

							<td width="5%">Periodo:</td>
				            <td colspan="2"><input name="ano" type="text" id="ano" size="3" value="<?php echo $ano?>" maxlength="2" readonly="yes">

				            No. de Orden: 
			              <input NAME="norden" type="text" id="norden" onBlur="ponerCeros(this)" onKeyPress="return tabular(event,this)" size="9"  onclick="validarorden()"  maxlength="10" value="<? echo $norden ?>" readonly="yes" ></td><?php $hoy=date("d/m/Y"); ?>										
						  <td>Fecha</td>
						  <td colspan="5"><input NAME="fecha" type="text" id="fecha" size="10" onKeyPress="return tabular(event,this)" maxlength="10" value="<?php echo $hoy?>" readonly="yes"  >				       
				          <img src="../img/calendario.png" name="Image1" id="Image1" width="16" height="16" border="0" id="Image1" onMouseOver="this.style.cursor='pointer'"></td><script type="text/javascript">
					Calendar.setup(
					  {
					inputField : "fecha",
					ifFormat   : "%d/%m/%Y",
					button     : "Image1"
					  }
					);
		</script>					
						</tr>
						<tr>
							<td width="5%">Proveedor:</td>
					      <td colspan="8"><input NAME="proveedor" style="text-transform:uppercase" type="text" id="proveedor" size="12" autocomplete="off" maxlength="11" readonly="yes">
					        <img src="../img/cliente.png" width="16" height="16" onClick="abreVentana()" title="Buscar Proveedor" onMouseOver="style.cursor=cursor">
					        <input name="nombre" type="text" id="nombre" size="70" readonly="yes" maxlength="200"></td>
			            </tr>
						<tr>
						  <td>Direccion</td>
				          <td colspan="8"><input name="direccion" type="text" id="direccion" size="90" readonly="yes" maxlength="200"></td>
					  </tr>
						
						<tr>
							<td width="5%"><p>Oficina Solicitante </p>						    </td>
					      <td width="19%" colspan="2">
		  <input name="oficina" type="text" onKeyPress="return tabular(event,this)" id="oficina"  style="text-transform:uppercase" size="40" autocomplete="off" maxlength="100">
		  <a href="ayuda_oficinas.php\"rel="pop-up"><?php echo "<img src=\"../img/generate.gif\">"?></td>
					      <td width="3%">No. Requer.</td>
				            <td colspan="5"><input name="nreque" type="text" onKeyPress="return tabular(event,this)" id="nreque" style="text-transform:uppercase" size="30" maxlength="50"></td>
						</tr>
						<tr>
						  <td>Plazo de Entrega:</td>
					      <td width="9%"><input name="plazo" type="text" onKeyPress="return tabular(event,this)" id="plazo" style="text-transform:uppercase" size="15" maxlength="50"></td>
					      <td width="10%">Num Certificacion:
                            <input name="certificado" type="text" onKeyPress="return tabular(event,this)" onBlur="ponerCeros(this)"id="certificado" size="12" maxlength="12">
                            <?php echo "<img src=\"../img/generate.gif\">"?></td>
					      <td width="3%">Garantia:</td>
					      <td colspan="5"><input name="garantia" type="text" onKeyPress="return tabular(event,this)" id="garantia" style="text-transform:uppercase" size="15" maxlength="50"></td>
					  </tr>
						<tr>
						  <td height="70"><p>&nbsp;</p>
					      <p>Observacion</p></td>
					      <td width="19%" colspan="2"><textarea name="observa" style="text-transform:uppercase" cols="35" id="observa"></textarea></td>
						  <td width="3%">Tipo Documento </td>
					      <td width="2%"><a href="javascript:abrefacturas('<?php echo $id;?>','<?php echo $ano;?>')"><img src="../img/factura.ico" width="40" height="40" title="Ingreso de Documentos" onMouseOver="style.cursor=cursor"></td>
					      <td width="4%">Afectacion Presupuestal </td>
					      <td width="3%"><a href="javascript:abreafecta('<?php echo $id;?>','<?php echo $ano;?>')"><img src="../img/compras.ico" width="36" height="36" title="Afectacion Presupuestal" onMouseOver="style.cursor=cursor"></td>
					      <td width="4%">IGV</td>
					      <td width="60%"><input name="igv" type="text" onKeyPress="return tabular(event,this)" class="cajaPequena" id="igv" size="4" maxlength="4" value="18">
				          %</td>
					  </tr>
					</table>										
		          </div>

              <input id="norden" name="norden" type="hidden" value="<?php echo $norden?>">
			  <input id="ano" name="ano" type="hidden" value="<?php echo $ano?>" >	
			  <input id="modif" name="modif" type="hidden" value="<?php echo $modif?>" >
			  <input id="id" name="id" type="hidden" value="<?php echo $id?>" >	
			  <input id="accion" name="accion" value="alta" type="hidden">			  			  
 </form>		  
 
     
			    <br>
			  <div id="frmBusqueda">
				<form id="formulario_lineas" name="formulario_lineas" method="post" action="frame_lineas.php" target="frame_lineas"> 				
				<?php
				$modif=0;
				?>
				<table class="fuente8" width="92%" cellspacing=0 cellpadding=3 border=0>
				  
				  <tr>
					<td width="7%"><div align="center"><strong>Codigo </strong></div></td>
					<td width="62%"><div align="center"><strong>Descripcion del Servicio </strong></div></td>
					<td width="6%"><div align="center"><strong>Unid.Med</strong></div></td>
					<td width="6%"><div align="center"><strong>Cantidad</strong></div></td>
					<td width="5%"><div align="center"><strong>Precio</strong></div></td>
					<td width="14%">&nbsp;</td>
				  </tr>
				  <tr>
				    <td colspan="2"><input  type="text"  onkeypress="return tabular(event,this)" name="articulo" id="articulo" size="6"  maxlength="8"  readonly="yes">
			         <img src="../img/ver.png" width="16" height="16"  onClick="ventanaArticulos()" onMouseOver="style.cursor=cursor" title="Buscar articulos"> <input name="desarticulo" type="text" onKeyPress="return tabular(event,this)" id="desarticulo" size="35" maxlength="100" readonly="yes"></td>
				    <td><input NAME="medida" type="text" onKeyPress="return tabular(event,this)" id="medida" size="5" maxlength="10" readonly="yes"></td>
				    <td><input NAME="cantidad" type="text" onKeyPress="return tabular(event,this)"id="cantidad"  size="4" maxlength="10" value="1" onChange="actualizar_importe()"></td>
				    <td><input NAME="precio" type="text" onKeyPress="return tabular(event,this)" id="precio" size="7" maxlength="20" onChange="actualizar_importe()"></td>
				    <td><img src="../img/botonagregar.jpg" width="72" height="22" border="1" onClick="validar()" onMouseOver="style.cursor=cursor" title="Agregar articulo"></td>
				
				  </tr>
				</table>
				</div>
				
				<br>
				<div id="frmBusqueda">
				<table class="fuente8" width="100%" cellspacing=0 cellpadding=3 border=1 ID="Table1">
						<tr class="cabeceraTabla">
							<td width="5%" class="ui-widget-header">ITEM</td>
							<td width="14%" class="ui-widget-header">CODIGO</td>
							<td width="41%" class="ui-widget-header">DESCRIPCION DEL SERVICIO </td>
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
		              <td width="27%" class="busqueda">Sub-total</td>
				    <td width="73%" align="right"><div align="center">
				      S/.
				      <input name="baseimponible" type="text" class="cajaTotales" id="baseimponible" value=0 size="12" readonly align="right">			
				      </div></td>
			      </tr>
		            <tr>
		              <td class="busqueda">IGV</td>
				    <td align="right"><div align="center">
				      
				      S/.
				      <input name="baseimpuestos" type="text" class="cajaTotales" id="baseimpuestos" value=0 size="12" readonly align="right">
				      </div></td>
			      </tr>
		            <tr>
		              <td class="busqueda">Monto Total</td>
				    <td align="right"><div align="center">
				      S/.
				      <input name="preciototal" type="text" class="cajaTotales" id="preciototal" value=0 size="12" readonly align="right">
				      </div></td>
			      </tr>
	                      </table>
		        </div>
			  </div>
				<div id="botonBusqueda">					
			      <div align="center"><img src="../img/botonaceptar.jpg" width="85" height="22" onClick="validar_cabecera()" border="1" onMouseOver="style.cursor=cursor"><img src="../img/botoncerrar.jpg" width="85" height="22" onClick="cancelar()" border="1" onMouseOver="style.cursor=cursor">
			        <input id="norden" name="norden" type="hidden" value="<?php echo $norden?>">
			        <input id="ano" name="ano" type="hidden" value="<?php echo $ano?>" >	
					<input id="id" name="id" type="hidden" value="<?php echo $id?>" >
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
