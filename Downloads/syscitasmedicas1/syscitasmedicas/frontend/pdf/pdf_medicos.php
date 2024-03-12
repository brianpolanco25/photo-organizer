<?php
require('../../backend/pdf/fpdf.php');
date_default_timezone_set('America/Lima');
class PDF extends FPDF
{
 
function Header()
{
$this->Image('../../backend/img/triangulosrecortados.png',-1,-1,85);
$this->Image('../../backend/img/logo.png',150,15,25);

$this->SetY(40);
$this->SetX(145);
$this->SetFont('Arial','B',12);

$this->SetTextColor(0, 0, 0 );
$this->Cell(50, 8, 'ESTHETIC HOME & SPA',0,1);
$this->SetY(45);
$this->SetX(145);
$this->SetFont('Arial','',8);
$this->Cell(47, 8, 'ESTHETIC HOME & SPA');
$this->SetTextColor(30,10,32);
$this->Ln(30);

}

function Footer()
{
     $this->SetFont('helvetica', 'B', 8);
        $this->SetY(-15);
        $this->Cell(95,5,utf8_decode('Página ').$this->PageNo().' / {nb}',0,0,'L');
        $this->Cell(95,5,date('d/m/Y | g:i:a') ,00,1,'R');
        $this->Line(10,287,200,287);
        $this->Cell(0,5,utf8_decode("ESTHETIC HOME & SPA © Todos los derechos reservados."),0,0,"C");
        
}


}



$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true, 20);
$pdf->SetTopMargin(500);
$pdf->SetLeftMargin(10);
$pdf->SetRightMargin(10);
$pdf->SetX(15);
$pdf->SetFillColor(16, 92, 173);
$pdf->SetDrawColor(255, 255, 255);
$pdf->SetTextColor(255,255,255);
// Cell(ancho , alto,texto,borde(0/1),salto(0/1),alineacion(L,C,R),rellenar(0/1)

$pdf->SetFont('Arial','B',10);
$pdf->Cell(15, 12, utf8_decode('N°'),1,0,'C',1);
$pdf->Cell(75, 12, utf8_decode('Medicos'),1,0,'C',1);
$pdf->Cell(35, 12, utf8_decode('N° de documento'),1,0,'C',1);
$pdf->Cell(30, 12, utf8_decode('Consultorio'),1,0,'C',1);
$pdf->Cell(30, 12, utf8_decode('Genero'),1,1,'C',1);

$pdf->SetFont('Arial','',10);

$pdf->SetX(15);
$pdf->SetFillColor(255,255,255);
$pdf->SetDrawColor(65, 61, 61);
$pdf->SetTextColor(0,0,0);

require('../../backend/bd/ctconex.php');

//$consulta = "SELECT * FROM period";
//$resultado = mysqli_query($conexion,$consulta);
$stmt = $connect->prepare("SELECT medicos.foto,medicos.idmedic, medicos.genero,medicos.st,medicos.nommedic, 
 medicos.nummedc, medicos.telemed, medicos.direccmed, consultorio.idconsul, consultorio.nomconsul, consultorio.descr, 
 medicos.correo, medicos.state FROM medicos INNER JOIN consultorio ON medicos.idconsul = consultorio.idconsul");
$stmt->setFetchMode(PDO::FETCH_ASSOC);
$stmt->execute();

while($row = $stmt->fetch()){
   
$pdf->SetFont('Arial','',10);
$pdf->SetX(15);
$pdf->SetFillColor(255,255,255);
$pdf->SetDrawColor(65, 61, 61); 

$pdf->Cell(15, 8, utf8_decode($row['idmedic']),'B',0,'C',1);
$pdf->Cell(75, 8, utf8_decode($row['nommedic']),'B',0,'C',1);
$pdf->Cell(35, 8, utf8_decode($row['nummedc']),'B',0,'C',1);
$pdf->Cell(30, 8, utf8_decode($row['nomconsul']),'B',0,'C',1);
$pdf->Cell(30, 8,utf8_decode($row['genero']),'B',1,'C',1);
  
    /*$pdf->Cell(25,9, $row['status'], 0 ,1, 'C',1);*/


}



//$pdf->Output();
$pdf->Output('medicos.pdf', 'D');
?>