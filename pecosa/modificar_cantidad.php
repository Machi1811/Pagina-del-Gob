<?php
include ("../conexion.php"); 
include ("../funciones/fechas.php"); 

if(!empty($_POST['enviar'])){
		$b=0;
		$codigo=$_POST['code'];
		$cantidadx=$_POST['cantidadx'];
		$idf=$_POST['idf'];
		$preci=$_POST['preci'];
			 #ARMO EL FILTRO
				 	$id=$_POST['idxa'];
					$anh=$_POST['anhoa'];
					$filtro=1;
				 #FIN FILTRO	
		$n=count($codigo);
		while($b<$n){
 $sql=mysql_query("UPDATE ordenlineatmpeco SET cantidad='".$cantidadx[$b]."' , importe=($cantidadx[$b]*$preci[$b]) WHERE numero_refe='".$idf."'AND articulo='".$codigo[$b]."'");
		$b++;
		}
?>
		<script language="javascript">       
 window.parent.document.getElementById("frame_lineas").src="frame_lineas.php?idx=<?php echo $id;?>&anox=<?php echo $anh; ?>&filtro=<?php echo $filtro; ?>";
		</script>
<?php		
}
?>