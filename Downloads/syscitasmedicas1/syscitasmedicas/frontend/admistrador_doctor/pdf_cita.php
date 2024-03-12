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
$this->Cell(50, 8, 'HOSPITAL REGIONAL',0,1);
$this->SetY(45);
$this->SetX(145);
$this->SetFont('Arial','',8);
$this->Cell(47, 8, 'UNIVESITARIO');
$this->SetTextColor(30,10,32);
$this->Ln(30);

}

function Footer()
{
     $this->SetFont('helvetica', 'B', 8);
        $this->SetY(-15);
        $this->Cell(95,5,utf8_decode('Página ').$this->PageNo().' / {nb}',0,0,'L');
        $this->Cell(185,5,date('d/m/Y | g:i:a') ,00,1,'R');
        $this->Line(10,287,200,287);
        $this->Cell(0,5,utf8_decode("HOSPITAL REGIONAL © Todos los derechos reservados."),0,0,"C");
        
}


}



$pdf = new PDF('L','mm','A4');
$pdf->AliasNbPages();
$pdf->AddPage();
//$pdf->SetOrientation('L');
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
$pdf->Cell(25, 12, utf8_decode('Fecha'),1,0,'C',1);

$pdf->Cell(70, 12, utf8_decode('Motivo'),1,0,'C',1);
$pdf->Cell(30, 12, utf8_decode('Consultorio'),1,0,'C',1);
$pdf->Cell(30, 12, utf8_decode('Hora'),1,0,'C',1);
$pdf->Cell(60, 12, utf8_decode('Paciente'),1,0,'C',1);
$pdf->Cell(60, 12, utf8_decode('Medico'),1,1,'C',1);

$pdf->SetFont('Arial','',8);

$pdf->SetX(15);
$pdf->SetFillColor(255,255,255);
$pdf->SetDrawColor(65, 61, 61);
$pdf->SetTextColor(0,0,0);



require('../../backend/bd/ctconex.php');
 $id = $_SESSION['id'];
//$consulta = "SELECT * FROM period";
//$resultado = mysqli_query($conexion,$consulta);
$stmt = $connect->prepare("SELECT events.stu,events.id, events.title,events.color,paciente.idpat,paciente.nompa,paciente.numpat,
 medicos.idmedic, medicos.nommedic, medicos.nummedc, consultorio.idconsul, consultorio.nomconsul,events.estado,events.ourtim,
 events.tiemp,events.cost,events.indic,events.start FROM events INNER JOIN paciente on events.idpat=paciente.idpat 
 INNER JOIN medicos on  events.idmedic=medicos.idmedic INNER JOIN consultorio on events.idconsul=consultorio.idconsul WHERE medicos.idmedic= '$id' ");
$stmt->setFetchMode(PDO::FETCH_ASSOC);
$stmt->execute();

while($row = $stmt->fetch()){
   
$pdf->SetFont('Arial','',9);
$pdf->SetX(15);
$pdf->SetFillColor(255,255,255);
$pdf->SetDrawColor(65, 61, 61); 


$feeee = $row['start'];
$newdae = date('Y-m-d', strtotime($feeee));

$pdf->Cell(25, 8, utf8_decode($newdae),'B',0,'C',1);

$pdf->Cell(70, 8, utf8_decode($row['title']),'B',0,'C', 1);
$pdf->Cell(30, 8, utf8_decode($row['nomconsul']),'B',0,'C', 1);
$pdf->Cell(30, 8, utf8_decode($row['ourtim']),'B',0,'C', 1);
$pdf->Cell(60, 8, utf8_decode($row['nompa']),'B',0,'C', 1);
 //$pdf->Cell(50, 8, utf8_decode($row['title']),'B',0,'C',1);

$pdf->MultiCell(60, 8,utf8_decode($row['nommedic']),'B',1,'C',1);
  
    /*$pdf->Cell(25,9, $row['status'], 0 ,1, 'C',1);*/


}



//$pdf->Output();
$pdf->Output('cita.pdf', 'D');
?>