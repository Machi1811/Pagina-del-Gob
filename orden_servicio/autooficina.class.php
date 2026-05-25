<?php
include ("../conexion.php"); 

class oficinas
{
   public function buscaroficina($nombreoficina) {
    
	$datos = array();
	
	$sql="select * from oficinas 
	                WHERE nombre_oficina like '%$nombreoficina%' 
	                OR codigo_oficina like '%$nombreoficina%'";
	
	$resultado = mysql_query($sql);
		while ($row = mysql_fetch_array($resultado, MYSQL_ASSOC)){
            $datos[] = array("value" => $row['codigo_oficina'] . ' ' .
                                        $row['nombre_oficina']);
        }

        return $datos;

  
   }
 

}


