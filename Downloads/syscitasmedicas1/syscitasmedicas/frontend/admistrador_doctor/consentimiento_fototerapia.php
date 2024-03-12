<?php
require '../../backend/pdf/fpdf.php';
date_default_timezone_set('America/Lima');

/*este archivo fue modificado el 3 de julio de 2023 funciona ok con 4 carnets*/
class PDF extends FPDF
{


}
$pdf = new PDF();
$pdf->AliasNbPages();
require('../../backend/bd/ctconex.php');

$id = $_GET['id'];
$stmt = $connect->prepare("SELECT pacie_histo.firma,pacie_histo.idhispa, events.id, events.title, events.ourtim, events.tiemp, events.cost, events.indic, events.start, medicos.idmedic, medicos.nommedic, medicos.nummedc, medicos.telemed, paciente.idpat, paciente.nompa, paciente.numpat, paciente.telepat, paciente.correo, paciente.nacipat, paciente.sexpat, paciente.direcpat, pacie_histo.diagn, pacie_histo.exafisi, pacie_histo.trata, pacie_histo.recet, pacie_histo.stt, pacie_histo.fere, GROUP_CONCAT(consultorio.idconsul, '..', consultorio.nomconsul, '..' SEPARATOR '__') AS consultorio FROM pacie_histo INNER JOIN events ON pacie_histo.id = events.id INNER JOIN medicos ON pacie_histo.idmedic = medicos.idmedic INNER JOIN paciente ON pacie_histo.idpat = paciente.idpat INNER JOIN consultorio ON medicos.idconsul = consultorio.idconsul WHERE events.id= '$id' GROUP BY pacie_histo.idhispa limit 1");
$stmt->setFetchMode(PDO::FETCH_ASSOC);
$stmt->execute();
//$pdf->Ln(100);
  $pdf->AddPage();
  $valx=1;
  $valy=9;
  $y=10;

  $vala=56;
  $vale=56;

  $valxy=135;
//$registrosPorPagina = 4; // Define la cantidad de registros por página
//$registrosProcesados = 0; // Contador para llevar el seguimiento de los registros procesados
$cont=1;
while($row = $stmt->fetch(PDO::FETCH_ASSOC) ){
$nompaci = $row['nompa'];


$pdf->SetAutoPageBreak(0,0);
$pdf->Image('../../backend/img/consentimiento/trata/31.png',$valx,$valy,210,290,'PNG');
$pdf->SetFont('Arial', '', 8); 
$pdf->Ln(11);
$pdf->SetX(85);
$pdf->Ln(4);
$pdf->SetFont('arial','B',10);
$pdf->SetTextColor(10, 10, 10);


$pdf->SetX(109); 
$pdf->Cell(1, 144,utf8_decode($row['nompa']),0 ,2, 'C', 0);


$pdf->SetX(79); 
$pdf->Cell(1, -125,utf8_decode($row['numpat']),0 ,2, 'C', 0);


$pdf->SetX(109); 
$pdf->Cell(1, 157,utf8_decode($row['nommedic']),0 ,2, 'C', 0);





$pdf->SetX(70); 
//$pdf->Cell(1, -120,utf8_decode($row['numpat']),0 ,2, 'C', 0);


$pdf->SetX(97); 
//$pdf->Cell(1, 155,utf8_decode($row['nommedic']),0 ,2, 'C', 0);


$valy=$valy+66;
$pdf->Ln(5);//PARA LA SEGUNDA VISTA
$pdf->SetX(60);
unset($img1);
unset($pic);
$cont=$cont+1;
# Agrega un salto de página
$pdf->AddPage();
$pdf->SetAutoPageBreak(0,0);
$pdf->Image('../../backend/img/consentimiento/trata/33.png',$valx,10,210,290,'PNG');

//$pdf->Image($row['firma'],30,124,50,15,'PNG');
$fechaActual = date('d/m/Y H:i:s');
$pdf->SetX(150); 


$pdf->Cell(1, 327,utf8_decode($fechaActual),0 ,2, 'C', 0);


$pdf->Image($row['firma'],60,173,50,15,'PNG');



}
//$pdf->Output();
//$pdf->Output();
$pdf->Output('consentimiento.pdf', 'D');
?>