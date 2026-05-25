<?php
include_once 'automedida.class.php';

$medidal = new medidas();

echo json_encode($medidal->buscarmedida($_GET['term']));







