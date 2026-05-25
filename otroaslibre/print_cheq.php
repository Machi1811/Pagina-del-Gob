<?php
ini_set("memory_limit","150M");
define('FPDF_FONTPATH','font/');
require('mysql_table.php');

include("comercial.php");

include ("../conectar.php");  

$pdf=new PDF('L','mm','A4');
$pdf->Open();
$pdf->AddPage();

//Restauracin de colores y fuentes

$id=base64_decode($_GET['a']);
$ruc=base64_decode($_GET['b']);
$bc=base64_decode($_GET['c']);
$che=$_GET['d'];
if($che<>""){
	$actualiza1=mssql_query("update E_TAB_CHEQUE set COD_CHEQUE='$che' where ID_CORRE='$id' and RUC_PROV='$ruc' and BANCO='$bc'");
}

$feactsis=date("Y-m-d");

$actualiza2=mssql_query("update E_TAB_CHEQUE set ESTADO='IM', FEC_IMPR='$feactsis' where ID_CORRE='$id' and RUC_PROV='$ruc' and BANCO='$bc' and ESTADO='GE'");


$busc=mssql_fetch_row(mssql_query("select CAN_IMPR from E_TAB_CHEQUE where ID_CORRE='$id' and RUC_PROV='$ruc' and BANCO='$bc'"));
$sumar=$busc[0]+1;

$actualiza3=mssql_query("update E_TAB_CHEQUE set CAN_IMPR='$sumar' where ID_CORRE='$id' and RUC_PROV='$ruc' and BANCO='$bc'");


    $pdf->SetFillColor(224,235,255);
    $pdf->SetTextColor(0);
    $pdf->SetFont('Arial','B',7);
	
$pdf->Output();
?> 
