<?php
include ("../conexion.php");
class medidas
{
   public function buscarmedida($nombremedida) {
    
	$datos = array();
	
	$sql="select * from medida 
	                WHERE nombre_medida like '%$nombremedida%' 
	                OR codigo_medida like '%$nombremedida%'";
	
	$resultado = mysql_query($sql);
		while ($row = mysql_fetch_array($resultado, MYSQL_ASSOC)){
            $datos[] = array("value" => $row['nombre_medida']);

        }

        return $datos;

  
   }
 

}


