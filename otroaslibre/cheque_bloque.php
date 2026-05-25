<?php
ini_set("memory_limit","150M");
define('FPDF_FONTPATH','font/');
require('mysql_table.php');

include("comunes3_bloque.php");

include ("../conectar.php");  

$pdf=new PDF('L','mm','A4');
$pdf->Open();
$pdf->AddPage();

//Restauracin de colores y fuentes

    $pdf->SetFillColor(224,235,255);
    $pdf->SetTextColor(0);
    $pdf->SetFont('Arial','B',7);
	
	include("../conectar.php");
	include("../js/DeNumero_a_Letras.php");
	//$pase=$_GET['pase'];
	$cuenta=count($_POST['expe']);
	foreach ($_POST['expe'] as $k=>$value){
		
		$row=mssql_fetch_row(mssql_query("select expediente,nombre,num_doc,fecha_doc,monto,fase,estado_envio,ID_CORRELATIVO from expediente_documento where ID_CORRELATIVO='$value' order by fecha_doc asc"));
	
	$bc=$_POST['b'];
	$cq=mssql_fetch_row(mssql_query("select * from E_CHEQUE where ID_BANCO='$bc'"));
	
	

  	$pdf->SetFont('Arial','',10);
  	$pdf->Ln($cq[2]); // Posicion TOP 65.
	$pdf->Cell($cq[3]);// Posicion Izquierda Fecha Cantidad 170.
	$pdf->Cell($cq[4],5,$ciudadE,0,0,'L');// Ancho Ciudad 30
		$f=explode("-",$row[3]);
	$pdf->Cell($cq[5],5,$f[2],0,0,'R');//Ancho DIA 8 
	$pdf->Cell($cq[6],5,$f[1],0,0,'R');//Ancho MES 10
	$pdf->Cell($cq[7],5,$f[0],0,0,'R');//Ancho AÑO 14
	$pdf->Cell($cq[8]);// espacio entre fecha y cantidad emitida 20
	$pdf->SetFont('Arial','B',12);
	$pdf->Cell($cq[9],5,number_format($row[4],2),0,0,'L');//Ancho Cantidad Emitida 30
	
	/************************** beneficiado **********************/
	$pdf->SetFont('Arial','B',10);
	$pdf->Ln($cq[10]);//espacio entre cabecera y nombre del beneficiario 14 
	$pdf->Cell($cq[11]); // esto es lo que alinea todo a la derecha 122 nombre
	$especial=$row[1];
	$especial=str_replace("&quot;",'"',$especial);
	$especial=str_replace("&quot;",'"',$especial);
	$especial=str_replace("&amp;",'&',$especial);
	$especial=str_replace("&#39;",'"',$especial);
    $pdf->Cell($cq[12],3,strtr(strtoupper(utf8_decode($especial)),$min,$may),0,0,'L'); // ancho de Celda nombre 158
	
	/************************** descripcion *******************/
	$pdf->SetFont('Arial','B',10);
	$pdf->Ln($cq[13]); // alineacion vertical entre nombre y descripcion de cantidad 9
	$pdf->Cell($cq[14]); // alinea a la derecha las letras de los numeros 112
				$numero = $row[4]; 
				list($entero,$decimal)=explode(".",$numero);
				if($decimal>0){
					$contar=strlen($decimal);
					if($contar==1){
						$pdf->Cell($cq[15],3,strtr(strtoupper(utf8_decode(num2letras($numero).' con '.$decimal.'0 / 100')),$min,$may),0,0,'L'); //ancho descripcion 158
					}else{
						$pdf->Cell($cq[15],3,strtr(strtoupper(utf8_decode(num2letras($numero).' con '.$decimal.' / 100')),$min,$may),0,0,'L'); // ancho descripcion 158
					}
				}else{
					$pdf->Cell($cq[15],3,strtr(strtoupper(utf8_decode(num2letras($numero).' con '.$decimal.' / 100')),$min,$may),0,0,'L'); // ancho descripcion 158
				}

	$pdf->Ln(10);
		
		if($k!=($cuenta-1)){
			$pdf->AddPage();
		}
	}
	
$pdf->Output();
?> 
