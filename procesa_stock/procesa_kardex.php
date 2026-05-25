<?php 
ini_set('max_execution_time',30000);
include ("../conexion.php"); 
$ano=$_REQUEST['ano'];
//echo "año Es ".$ano;
$consulta = "DELETE FROM kardex WHERE ano='".$ano."'";
$rs_consulta = mysql_query($consulta);
$estadito='1';
$contador=0;
$query_tmp="SELECT * FROM  ordenlineanea WHERE ano_orden='$ano' and estado_arti='$estadito'  ORDER BY ano_orden,norden,almacen,articulo ASC";
	$rs_tmp=mysql_query($query_tmp);
	//$contador=0;
	$total=0;
	//echo " hola";
	while ($contador < mysql_num_rows($rs_tmp)) {
//		echo " estoy aqui ";
	  $total=0;
	  $almacen=mysql_result($rs_tmp,$contador,"almacen");
	  $articulo=mysql_result($rs_tmp,$contador,"articulo");
	  $desarticulo=mysql_result($rs_tmp,$contador,"desarticulo");
	  $medida=mysql_result($rs_tmp,$contador,"medida");
	  $cantidading=mysql_result($rs_tmp,$contador,"cantidad");
	  $marca=mysql_result($rs_tmp,$contador,"marca_arti");
	  $serie=mysql_result($rs_tmp,$contador,"serie_arti");
	  $estado=mysql_result($rs_tmp,$contador,"estado_arti");
	  $precio=mysql_result($rs_tmp,$contador,"precio");
	  $norden=mysql_result($rs_tmp,$contador,"norden");
	  $cantidadsalida=0;
	  $tipodoc="03";
	  $saldo=0;
	  $destipo="NEA";

      		$queEmpbuscado="select * from movineas where ano_ordencom='$ano' AND norden='$norden'";
			$resEmpbuscado=mysql_query($queEmpbuscado, $conexion)or die(mysql_error());
		    $fecha=mysql_result($resEmpbuscado,0,"fecha_orden");
//echo "la Fecha es ".$fecha;
			$queEmpbus="select * from kardex where ano='$ano' AND tipodoc='$tipodoc' AND numero='$norden' AND articulo='$articulo' AND almacen='$almacen'";
			$resEmpbus=mysql_query($queEmpbus, $conexion)or die(mysql_error());
			$enlace=mysql_num_rows($resEmpbus);
//			 if ($enlace=mysql_field_seek($resEmpbus,0)){
//			 if ($enlace=mysql_fetch_array($resEmpbus)){
			if ($enlace==0){
			
					$sel_insertar="INSERT INTO  kardex(ano,fecha,tipodoc,destipodoc,numero,almacen,articulo,desarticulo,medida,cantidading,cantidadsal,saldo,marca,serie,estado,preciopromedio,importetotal) VALUES ('$ano','$fecha','$tipodoc','$destipo','$norden','$almacen','$articulo','$desarticulo','$medida','$cantidading','$cantidadsalida','$saldo','$marca','$serie','$estado','$precio','$total')";
					$rs_insertar=mysql_query($sel_insertar);		
			
			
				}else{
			
				$queEmpMo="update kardex set cantidading=(cantidading + '$cantidading'), preciopromedio='$precio' where numero='$norden' AND tipodoc='$tipodoc' AND ano='$ano' AND articulo='$articulo' and almacen='$almacen'";
				$resEmpMo=mysql_query($queEmpMo, $conexion)or die(mysql_error());
			
			
				   }

//Actualiza Saldo

$queEmpMosaldo="update kardex set saldo=(cantidading - cantidadsal) where numero='$norden' AND ano='$ano' AND articulo='$articulo' and almacen='$almacen'";
				$resEmpMosaldo=mysql_query($queEmpMosaldo, $conexion)or die(mysql_error());
				   
      $contador++;

}

$query_tmp2="SELECT * FROM ordenlineapecosa WHERE ano_orden='$ano' and estado_arti='$estadito' ORDER BY ano_orden,norden,almacen,articulo ASC";
	$rs_tmp2=mysql_query($query_tmp2);
	$contador2=0;
	$cantidadsalida=0;
	$cantidading=0;	
	while ($contador2 < mysql_num_rows($rs_tmp2)) {

	  $almacen=mysql_result($rs_tmp2,$contador2,"almacen");
	  $articulo=mysql_result($rs_tmp2,$contador2,"articulo");
	  $desarticulo=mysql_result($rs_tmp2,$contador2,"desarticulo");
	  $medida=mysql_result($rs_tmp2,$contador2,"medida");
	  $cantidading=0;
	  $marca=mysql_result($rs_tmp2,$contador2,"marca_arti");
	  $serie=mysql_result($rs_tmp2,$contador2,"serie_arti");
	  $estado=mysql_result($rs_tmp2,$contador2,"estado_arti");
	  $precio=mysql_result($rs_tmp2,$contador2,"precio");
	  $cantidadsalida=mysql_result($rs_tmp2,$contador2,"cantidad");
 	  
	  $norden=mysql_result($rs_tmp2,$contador2,"norden");
	  $tipodoc="04";
	  $saldo=0;
	  $destipo="PECOSA";

	  $saldo=0;

      $queEmpbuscado2="select * from movipecosa where ano_ordencom='$ano' AND norden='$norden'";
			$resEmpbuscado2=mysql_query($queEmpbuscado2, $conexion)or die(mysql_error());
		    $fecha=mysql_result($resEmpbuscado2,0,"fecha_orden");


			$queEmpbus2="select * from kardex where ano='$ano' AND tipodoc='$tipodoc' AND numero='$norden' AND articulo='$articulo' and almacen='$almacen'";
			$resEmpbus2=mysql_query($queEmpbus2, $conexion)or die(mysql_error());
			$enlace2=mysql_num_rows($resEmpbus2);
			if ($enlace2==0)
			  {
			
					$sel_insertar2="INSERT INTO  kardex(ano,fecha,tipodoc,destipodoc,numero,almacen,articulo,desarticulo,medida,cantidading,cantidadsal,saldo,marca,serie,estado,preciopromedio,importetotal) VALUES ('$ano','$fecha','$tipodoc','$destipo','$norden','$almacen','$articulo','$desarticulo','$medida','$cantidading','$cantidadsalida','$saldo','$marca','$serie','$estado','$precio','$total')";
					$rs_insertar2=mysql_query($sel_insertar2);		
			
			
				}else{
			
				$queEmpMo2="update kardex set cantidadsal=(cantidadsal + '$cantidadsalida'), preciopromedio='$precio' where numero='$norden' AND tipodoc='$tipodoc' AND ano='$ano' AND articulo='$articulo' and almacen='$almacen'";
				$resEmpMo2=mysql_query($queEmpMo2, $conexion)or die(mysql_error());
					
				   }
		//Actualiza Saldo

$queEmpMosaldo="update kardex set saldo=(cantidading - cantidadsal) where numero='$norden' AND tipodoc='$tipodoc' AND ano='$ano' AND articulo='$articulo' and almacen='$almacen'";
				$resEmpMosaldo=mysql_query($queEmpMosaldo, $conexion)or die(mysql_error());

      $contador2++;

  }  

/////actualiza pecosas combustibles


$query_tmp3="SELECT * FROM ordenlineapecosacombus WHERE ano_orden='$ano' and estado_arti='$estadito' ORDER BY ano_orden,almacen,articulo ASC";
	$rs_tmp3=mysql_query($query_tmp3);
	$contador3=0;
	$cantidadsalida=0;
	$cantidading=0;	
	while ($contador3 < mysql_num_rows($rs_tmp3)) {

	  $almacen=mysql_result($rs_tmp3,$contador3,"almacen");
	  $articulo=mysql_result($rs_tmp3,$contador3,"articulo");
	  $desarticulo=mysql_result($rs_tmp3,$contador3,"desarticulo");
	  $medida=mysql_result($rs_tmp3,$contador3,"medida");
	  $cantidading=0;
	  $marca=mysql_result($rs_tmp3,$contador3,"marca_arti");
	  $serie=mysql_result($rs_tmp3,$contador3,"serie_arti");
	  $estado=mysql_result($rs_tmp3,$contador3,"estado_arti");
	  $precio=mysql_result($rs_tmp3,$contador3,"precio");
	  $cantidadsalida=mysql_result($rs_tmp3,$contador3,"cantidad");
   	  
	  $norden=mysql_result($rs_tmp3,$contador3,"norden");
	  $tipodoc="05";
	  $destipo="PECOSA-COMB";
	  $saldo=0;

      $queEmpbuscado3="select * from movipecosacombus where ano_ordencom='$ano' AND norden='$norden'";
			$resEmpbuscado3=mysql_query($queEmpbuscado3, $conexion)or die(mysql_error());
		    $fecha=mysql_result($resEmpbuscado3,0,"fecha_orden");



			$queEmpbus3="select * from kardex where ano='$ano' AND tipodoc='$tipodoc' AND numero='$norden' AND tipodoc='$tipodoc' AND articulo='$articulo' and almacen='$almacen'";
			$resEmpbus3=mysql_query($queEmpbus3, $conexion)or die(mysql_error());
			$enlace3=mysql_num_rows($resEmpbus3);
			if ($enlace3==0)
			  {
			
					$sel_insertar3="INSERT INTO  kardex(ano,fecha,tipodoc,destipodoc,numero,almacen,articulo,desarticulo,medida,cantidading,cantidadsal,saldo,marca,serie,estado,preciopromedio,importetotal) VALUES ('$ano','$fecha','$tipodoc','$destipo','$norden','$almacen','$articulo','$desarticulo','$medida','$cantidading','$cantidadsalida','$saldo','$marca','$serie','$estado','$precio','$total')";
					$rs_insertar3=mysql_query($sel_insertar3);		
			
			
				}else{
			
				$queEmpMo3="update kardex set cantidadsal=(cantidadsal + '$cantidadsalida'), preciopromedio='$precio' where ano='$ano' AND numero='$norden' AND tipodoc='$tipodoc' AND articulo='$articulo' and almacen='$almacen'";
				$resEmpMo3=mysql_query($queEmpMo3, $conexion)or die(mysql_error());
					
				   }

//Actualiza Saldo

$queEmpMosaldo="update kardex set saldo=(cantidading - cantidadsal) where ano='$ano' AND numero='$norden' AND tipodoc='$tipodoc' AND articulo='$articulo' and almacen='$almacen'";
				$resEmpMosaldo=mysql_query($queEmpMosaldo, $conexion)or die(mysql_error());

		
      $contador3++;

  }  



//Actualiza Saldo
//echo "esto almacen  :".$almacen;
//echo "Articulo : ".$articulo;
			
?>
	  <script language="javascript">
	   alert("El Proceso Termino Satisfactoriamente");
	   window.close;
	   window.location='../principal.php';
	   </script>



