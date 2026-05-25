<?php
include ("../conexion.php"); 

class almacen
{
   public function buscaralmacen($nombrealmacen) {
    
	$datos = array();
	
	$sql="select * from almacen 
	                WHERE nombre_almacen like '%$nombrealmacen%' 
	                OR codigo_almacen like '%$nombrealmacen%'";
	
	$resultado = mysql_query($sql);
		while ($row = mysql_fetch_array($resultado, MYSQL_ASSOC)){
            $datos[] = array("value" => $row['codigo_almacen'] . ' ' .
                                        $row['nombre_almacen']);
        }

        return $datos;

  
   }
 

}


