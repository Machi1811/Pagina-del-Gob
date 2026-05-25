<?php
include_once '../orden_compra/autometa.class.php';

$metas = new meta();

echo json_encode($metas->buscarmeta($_GET['term']));

