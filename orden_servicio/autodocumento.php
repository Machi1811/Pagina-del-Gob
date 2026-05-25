<?php
include_once '../orden_compra/autodocumento.class.php';

$documentos = new documento();

echo json_encode($documentos->buscardocumento($_GET['term']));

