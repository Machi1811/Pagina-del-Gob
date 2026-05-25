<?php
include_once '../pecosa/autooficina.class.php';

$oficina = new oficina();

echo json_encode($oficina->buscaroficina($_GET['term']));
