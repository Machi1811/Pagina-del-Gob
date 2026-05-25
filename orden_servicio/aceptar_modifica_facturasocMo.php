<body bgcolor="#C4E1FF">
<?php
//ESTABLECE LA CONEXION AL SERVIDOR
//mysql_connecte(servidor,usuario,contraseña)
include("../conexion.php");

			$id=utf8_decode(strtoupper($_POST['id']));
			$ano=utf8_decode(strtoupper($_POST['ano']));
			$norden=utf8_decode(strtoupper($_POST['norden']));
			$tipodoc=utf8_decode(strtoupper($_POST['documento']));		
			$serie=utf8_decode(strtoupper($_POST['serie']));
			$nrecibo=utf8_decode(strtoupper($_POST['nrecibo']));
			$fechaemision=utf8_decode(strtoupper($_POST['fechaemision']));
		    $importe=utf8_decode($_POST['importe']);
			$proveedor=utf8_decode(strtoupper($_POST['proveedor']));
			$nombredoc=utf8_decode(strtoupper($_POST['documento']));
     
			//selecciona la base de datos
			
			//asigna a la variable $queEmp la instruccion SQL
			$queEmp="update facturas set proveedor='$proveedor', tipodoc='$tipodoc',nombredoc='$nombredoc',serie='$serie',nrecibo='$nrecibo',fecha_emision='$fechaemision',importe='$importe' where linea='$id'";
			//mysql_query ejecuta la instruccion SQL y die muestra un mensaje de error
			$resEmp=mysql_query($queEmp, $conexion)or die(mysql_error());

	?>
	
 	 <script language="javascript">
		   var norden="<? echo $norden;?>";
		   var ano="<? echo $ano;?>";
		   alert("Se Guardaron Los Cambios");
		   window.location="ver_facturasMo.php?norden="+norden+"&ano="+ano+"";
	   </script>