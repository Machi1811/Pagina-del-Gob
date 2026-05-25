<?php
include_once '../orden_compra/autopartida.class.php';

$partidas = new partida();

echo json_encode($partidas->buscarpartida($_GET['term']));

