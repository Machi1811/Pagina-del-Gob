<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Autenticacion PHP</title>
<style type="text/css">
<!--
.Estilo1 {font-family: Calibri}
.Estilo2 {
	color: #FFFFFF;
	font-weight: bold;
}
.Estilo3 {
	font-family: Calibri;
	color: #FFFFFF;
	font-weight: bold;
}
.Estilo5 {color: #000000; font-weight: bold; }
-->
</style>
<body bgcolor="#C4E1FF">
<?php
$ano=date ("Y"); 
include ("../conexion.php");
 $result = mysql_query("SELECT * FROM anos  ORDER BY ano ASC ") or die( "Error en query:".mysql_error() ); 	
 ?>
</head>

<body>

<form method="post" action="procesa_stock.php">
  <table width="358" border="1" align="center">
    <tr>
      <td colspan="2" align="center"
	  bgcolor=#006699 class="Estilo1" ><span class="Estilo2">Proceso de Existencia de Productos</span>
      <div class="Estilo3">Actualiza Stock </div></td>
    </tr>
    <tr>
      <td width="145"><span class="Estilo5">Periodo</span></td>
      <td width="197"><select name="ano" size="1" id="ano">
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
    </tr>    
    <tr>
      <td height="36" colspan="2"><div align="center" class="Estilo1">
        <input name="proceso" type="submit" id="proceso" value="Proceso Stock" />				
		<a href="../principal.php" face="Calibri"> [Salir]</a>	
      </div></td>	  
    </tr>	
  </table>
</form>
</body>
</html>
