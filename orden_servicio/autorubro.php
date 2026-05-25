<?php
include_once 'autorubro.class.php';

$rubrol = new rubros();

echo json_encode($rubrol->buscarrubros($_GET['term']));
