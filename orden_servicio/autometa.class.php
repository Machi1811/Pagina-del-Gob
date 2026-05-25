<?php
include ("../conexion.php"); 
 $ano=$_REQUEST['ano'];
class meta
{
   public function buscarmeta($nombremeta) {
     $ano=$_REQUEST['ano'];
	$datos = array();
	
	$sql="select * from metas 
	                WHERE ano_meta='$ano' AND nombre_meta like '%$nombremeta%' 
	                OR ano_meta='$ano' AND codigo_meta like '%$nombremeta%'";
	
	$resultado = mysql_query($sql);
		while ($row = mysql_fetch_array($resultado, MYSQL_ASSOC)){
            $datos[] = array("value" => $row['codigo_meta'] . ' ' .
                                        $row['cadena_meta']. ' ' .
										$row['nombre_meta']);
        }

        return $datos;

  
   }
 

}


