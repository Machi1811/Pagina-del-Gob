<?php
include ('../conexion.php');
class rubros
{
   public function buscarrubros($nombrerubro) {
    
	$datos = array();
	
	$sql="select * from rubro 
	                WHERE nombre_rubro like '%$nombrerubro%' 
	                OR codigo_rubro like '%$nombrerubro%'";
	
	$resultado = mysql_query($sql);
		while ($row = mysql_fetch_array($resultado, MYSQL_ASSOC)){
            $datos[] = array("value" => $row['codigo_rubro'] . ' ' .
                                        $row['nombre_rubro']);
        }

        return $datos;

  
   }
 

}


