<body bgcolor="#C4E1FF">
<?php
//ESTABLECE LA CONEXION AL SERVIDOR
//mysql_connecte(servidor,usuario,contraseña)
include("../conexion.php");


			$id=utf8_decode(strtoupper($_POST['id']));
			$ano=utf8_decode(strtoupper($_POST['ano']));
			$norden=utf8_decode(strtoupper($_POST['norden']));
			$meta=utf8_decode(strtoupper($_POST['meta']));		
			$nombremeta=utf8_decode(strtoupper($_POST['meta']));
			$fuente=utf8_decode(strtoupper($_POST['fuente']));
			$nombrefuente=utf8_decode(strtoupper($_POST['fuente']));
			$partida=utf8_decode(strtoupper($_POST['partida']));
			$nombrepartida=utf8_decode(strtoupper($_POST['partida']));		
		    $monto=utf8_decode($_POST['monto']);
			
			//selecciona la base de datos
			
			//asigna a la variable $queEmp la instruccion SQL
			$queEmp="update afecta  set meta='$meta', nombremeta='$nombremeta',fuente='$fuente',nombrefuente='$nombrefuente',partida='$partida',nombrepartida='$nombrepartida',monto='$monto' where linea='$id'";

			//mysql_query ejecuta la instruccion SQL y die muestra un mensaje de error
			$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());
			//Asigna el total de registros a la variable $totEmp
			//$totEmp=mysql_num_rows($resEmp);		
			/*echo "Los datos fueron guardados con exito<br>";*/
?>			
	
 	 <script language="javascript">
		   var norden="<? echo $norden;?>";
		   var ano="<? echo $ano;?>";
		   alert("Se Guardaron Los Cambios");
		   window.location="afectacionocMo.php?norden="+norden+"&ano="+ano+"";
	   </script><?php
