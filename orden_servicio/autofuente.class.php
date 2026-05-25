<?php
include ("../conexion.php"); 
    $ano=$_REQUEST['ano'];
class fuente
{
   public function buscarfuente($nombrefuente) {
	$ano=$_REQUEST['ano'];
	$datos = array();
	
	$sql="select * from fuente 
	                WHERE ano_fuente='$ano' AND nombre_fuente like '%$nombrefuente%' 
	                OR  ano_fuente='$ano' AND codigo_fuente like '%$nombrefuente%' ";
	
	$resultado = mysql_query($sql);
		while ($row = mysql_fetch_array($resultado, MYSQL_ASSOC)){
            $datos[] = array("value" => $row['codigo_fuente'] . ' ' .
                                        $row['nombre_fuente']);
        }

        return $datos;

  
   }
 

}


