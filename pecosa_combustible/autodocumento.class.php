<?php
include ("../conexion.php"); 

class documento
{
   public function buscardocumento($nombredocumento) {
    
	$datos = array();
	
	$sql="select * from documentos 
	                WHERE nombre_docu like '%$nombredocumento%' 
	                OR codigo_docu like '%$nombredocumento%'";
	
	$resultado = mysql_query($sql);
		while ($row = mysql_fetch_array($resultado, MYSQL_ASSOC)){
            $datos[] = array("value" => $row['codigo_docu'] . ' ' .
                                        $row['nombre_docu']);
        }

        return $datos;

  
   }
 

}


