<?php
include_once '../pecosa/autoalmacen.class.php';

$almacen = new almacen();

echo json_encode($almacen->buscaralmacen($_GET['term']));
