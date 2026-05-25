<?
class PDF extends FPDF
{
//Cabecera de pgina
function Header()
{
	include("../conectar.php");
	include("../js/DeNumero_a_Letras.php");
	
	$id=base64_decode($_GET['a']);
	$ruc=base64_decode($_GET['b']);
	
	$row=mssql_fetch_row(mssql_query("select FEC_PAGO,MONTO,NOM_PROV,ID_CORRE,RUC_PROV,BANCO from E_TAB_CHEQUE where ( ID_CORRE='$id' and RUC_PROV='$ruc') order by FEC_PAGO asc"));
	
	$bc=base64_decode($_GET['c']);
	$cq=mssql_fetch_row(mssql_query("select * from E_CHEQUE where ID_BANCO='$bc'"));
	
	

  $this->SetFont('Arial','',10);
  	$this->Ln($cq[2]); // Posicion TOP 65.
	$this->Cell($cq[3]);// Posicion Izquierda Fecha Cantidad 170.
	$this->Cell($cq[4],5,$ciudadE,0,0,'L');// Ancho Ciudad 30
		$f=explode("-",$row[0]);
	$this->Cell($cq[5],5,$f[2],0,0,'R');//Ancho DIA 8 
	$this->Cell($cq[6],5,$f[1],0,0,'R');//Ancho MES 10
	$this->Cell($cq[7],5,$f[0],0,0,'R');//Ancho AÑO 14
	$this->Cell($cq[8]);// espacio entre fecha y cantidad emitida 20
	$this->SetFont('Arial','B',13);
	$this->Cell($cq[9],5,number_format($row[1],2),0,0,'R');//Ancho Cantidad Emitida 30
	
	/************************** beneficiado **********************/
	$this->SetFont('Arial','B',10);
	$this->Ln($cq[10]);//espacio entre cabecera y nombre del beneficiario 14 
	$this->Cell($cq[11]); // esto es lo que alinea todo a la derecha 122 nombre
    $this->Cell($cq[12],3,strtr(strtoupper(utf8_decode($row[2])),$min,$may),0,0,'L'); // ancho de Celda nombre 158
	
	/************************** descripcion *******************/
	$this->SetFont('Arial','B',10);
	$this->Ln($cq[13]); // alineacion vertical entre nombre y descripcion de cantidad 9
	$this->Cell($cq[14]); // alinea a la derecha las letras de los numeros 112
				$numero = $row[1]; 
				list($entero,$decimal)=explode(".",$numero);
				if($decimal>0){
					$contar=strlen($decimal);
					if($contar==1){
						$this->Cell($cq[15],3,strtr(strtoupper(utf8_decode(num2letras($numero).' con '.$decimal.'0 / 100')),$min,$may),0,0,'L'); //ancho descripcion 158
					}else{
						$this->Cell($cq[15],3,strtr(strtoupper(utf8_decode(num2letras($numero).' con '.$decimal.' / 100')),$min,$may),0,0,'L'); // ancho descripcion 158
					}
				}else{
					$this->Cell($cq[15],3,strtr(strtoupper(utf8_decode(num2letras($numero).' con '.$decimal.' / 100')),$min,$may),0,0,'L'); // ancho descripcion 158
				}

	$this->Ln(10);
}

//Pie de pgina
function Footer()
{}

}

?>