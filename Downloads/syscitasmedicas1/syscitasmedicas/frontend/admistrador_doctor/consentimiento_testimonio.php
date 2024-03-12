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
$pdf->Image('../../backend/img/consentimiento/trata/7.png',$valx,$valy,210,290,'PNG');
$pdf->SetFont('Arial', '', 8); 
$pdf->Ln(11);
$pdf->SetX(85);
$pdf->Ln(4);
$pdf->SetFont('arial','B',10);
$pdf->SetTextColor(10, 10, 10);
$pdf->SetX(80); 
$pdf->Cell(1, 307,utf8_decode($row['nompa']),0 ,2, 'C', 0);

$fechaActual = date('d/m/Y H:i:s');

$pdf->SetX(-60); 
$pdf->Cell(1, -323,utf8_decode($fechaActual),0 ,2, 'C', 0);



$pdf->Image($row['firma'],43,161,50,15,'PNG');

}
//$pdf->Output();
//$pdf->Output();
$pdf->Output('consentimiento.pdf', 'D');
?>