<?php
include_once '../orden_compra/autofuente.class.php';

$fuentes = new fuente();

echo json_encode($fuentes->buscarfuente($_GET['term']));

