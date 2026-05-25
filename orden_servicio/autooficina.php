<?php
include_once '../orden_compra/autooficina.class.php';

$oficinal = new oficinas();

echo json_encode($oficinal->buscaroficina($_GET['term']));

