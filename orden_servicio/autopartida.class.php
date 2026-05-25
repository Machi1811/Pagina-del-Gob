<?php
include ("../conexion.php"); 
 $ano=$_REQUEST['ano'];
class partida
{
   public function buscarpartida($nombrepartida) {
     $ano=$_REQUEST['ano'];
	$datos = array();
	
	$sql="select * from partidas 
	                WHERE ano_partida='$ano' AND nombre_partida like '%$nombrepartida%' 
	                OR ano_partida='$ano' AND codigo_partida like '%$nombrepartida%'";
	
	$resultado = mysql_query($sql);
		while ($row = mysql_fetch_array($resultado, MYSQL_ASSOC)){
            $datos[] = array("value" => $row['codigo_partida'] . '     ' .
                                        $row['nombre_partida']);
        }

        return $datos;

  
   }
 

}


