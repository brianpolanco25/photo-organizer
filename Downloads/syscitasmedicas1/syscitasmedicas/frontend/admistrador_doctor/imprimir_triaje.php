<?php 
session_start();
require '../../backend/pdf/fpdf.php';
date_default_timezone_set('America/Lima');
class PDF extends FPDF
{
    // Cabecera de página
   

    function Header()
{

    $this->setY(12);
    $this->setX(10);
    $this->Image('../../backend/img/logo.png',25,5,33);
    $this->SetFont('times', 'B', 13);

     require '../../backend/bd/ctconex.php';


         $stmt = $connect->prepare("SELECT * FROM perfil");
$stmt->setFetchMode(PDO::FETCH_ASSOC);
$stmt->execute();
while($a = $stmt->fetch()){

    $this->SetFont('Arial','',10); 
    $this->Text(125, 15, utf8_decode(strtoupper($a['nomper'])));
    
    $this->Text(125,25, utf8_decode("Dirección: ".$a['drec']));
    
    
  }  
    $this->Image('../../backend/img/logo.png',250,5,33);


//información de # de factura

    // Agregamos los datos del cliente
    $this->SetFont('Arial','B',10);    
    $this->Text(10,48, utf8_decode('DATOS DEL PACIENTE'));
    $this->Ln(50);

    // Agregamos los Genograma del paciente

    $this->SetFont('Arial','B',10);    
    $this->Text(10,75, utf8_decode('DATOS DE LA CITA'));
    $this->Ln(50);
    


     // Agregamos los Consulta del paciente

    $this->SetFont('Arial','B',10);    
    $this->Text(10,109, utf8_decode('PRESION ARTERIAL'));
    $this->Ln(50);


    // Agregamos los Consulta del paciente

    $this->SetFont('Arial','B',10);    
    $this->Text(10,129, utf8_decode('TEMPERATURA'));
    $this->Ln(50);


        // Agregamos los Consulta del paciente

    $this->SetFont('Arial','B',10);    
    $this->Text(10,149, utf8_decode('FRECUENCIA CARDIACA'));
    $this->Ln(50);


    // Agregamos los Consulta del paciente

    $this->SetFont('Arial','B',10);    
    $this->Text(10,169, utf8_decode('PESO'));
    $this->Ln(50);


    // Agregamos los Consulta del paciente

    $this->SetFont('Arial','B',10);    
    $this->Text(79,169, utf8_decode('TALLA'));
    $this->Ln(50);


        // Agregamos los Consulta del paciente

    $this->SetFont('Arial','B',10);    
    $this->Text(159,169, utf8_decode('ESTADO'));
    $this->Ln(50);


 


       
}

function Footer()
{
     $this->SetFont('Arial', 'B', 8);
        $this->SetY(-15);
        $this->Cell(95,5,utf8_decode('Página ').$this->PageNo().' / {nb}',0,0,'L');
        $this->Cell(175,5,date('d/m/Y | g:i:a') ,00,1,'R');
        $this->Line(10,287,200,287);
        $this->Cell(0,5,utf8_decode("HOSPITAL REGIONAL © Todos los derechos reservados."),0,0,"C");
        
}

}
$pdf = new PDF('L','mm','A4');
$pdf->AliasNbPages();
$pdf->AddPage();

$pdf->SetAutoPageBreak(true, 20);
$pdf->SetTopMargin(15);
$pdf->SetLeftMargin(10);
$pdf->SetRightMargin(10);

$pdf->setY(50);$pdf->setX(135);
    $pdf->Ln();

    // En esta parte estan los encabezados

    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(45, 7, utf8_decode('N° documento'),1,0,'C',0);
    $pdf->Cell(160, 7, utf8_decode('Nombre'),1,0,'C',0);
    $pdf->Cell(35, 7, utf8_decode('Nacimiento'),1,0,'C',0);
    $pdf->Cell(35, 7, utf8_decode('Género'),1,1,'C',0);
    $pdf->SetFont('Arial','',10);

    $servidor = "localhost";
    $usuario = "root";
    $password = "";
 
  try {
        $conexion = new PDO("mysql:host=$servidor;dbname=syscitasmedicas", $usuario, $password);      
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


            $id = $_GET['id'];
    $stmt = $conexion->prepare("SELECT pacie_tria.tall,pacie_tria.idpactri, paciente.sexpat,paciente.nacipat,paciente.idpat, paciente.nompa, paciente.numpat, medicos.idmedic, medicos.nommedic, medicos.nummedc, events.id, events.title, events.ourtim, events.tiemp, events.cost, events.indic, events.start, events.sttt, events.stu, pacie_tria.preart, pacie_tria.tempp, pacie_tria.frecc, pacie_tria.pess, pacie_tria.estadd  ,GROUP_CONCAT(consultorio.idconsul, '..', consultorio.nomconsul, '..' SEPARATOR '__') AS consultorio FROM pacie_tria INNER JOIN paciente ON pacie_tria.idpat = paciente.idpat INNER JOIN medicos ON pacie_tria.idmedic = medicos.idmedic  INNER JOIN events ON pacie_tria.id = events.id INNER JOIN consultorio ON medicos.idconsul = consultorio.idconsul WHERE events.id= '$id' GROUP BY pacie_tria.idpactri");

    $stmt->setFetchMode(PDO::FETCH_ASSOC);
    $stmt->execute();

    while($row = $stmt->fetch()){
        $pdf->Cell(45, 7, utf8_decode($row['numpat']),1,0,'L',0);
        $pdf->Cell(160, 7, utf8_decode($row['nompa']),1,0,'L',0);
        $pdf->Cell(35, 7, utf8_decode($row['nacipat']),1,0,'L',0);
        $pdf->Cell(35, 7, utf8_decode($row['sexpat']),1,0,'R',0);


        $pdf->Ln(20);

        //CITA del paciente

$pdf->SetAutoPageBreak(true, 20);
$pdf->SetTopMargin(15);
$pdf->SetLeftMargin(10);
$pdf->SetRightMargin(10);
$pdf->setY(70);$pdf->setX(135);
$pdf->Ln();

$pdf->SetFont('Arial','B',10);
$pdf->Cell(40, 7, utf8_decode('Fecha'),1,0,'C',0);
$pdf->Cell(40, 7, utf8_decode('Hora Inicio'),1,0,'C',0);
$pdf->Cell(80, 7, utf8_decode('Motivo'),1,0,'C',0);
$pdf->Cell(55, 7, utf8_decode('Consultorio'),1,0,'C',0);
$pdf->Cell(60, 7, utf8_decode('Medico'),1,1,'C',0);
$pdf->SetFont('Arial','',10);


$feeee = $row['start'];
$newdae = date('Y-m-d', strtotime($feeee));  

$pdf->Cell(40, 15, utf8_decode($newdae),1,0,'L',0);
$pdf->Cell(40, 15, utf8_decode($row['ourtim']),1,0,'L',0);
$pdf->Cell(80,15,utf8_decode($row['title']),1,0,'L',0);

foreach(explode("__", $row['consultorio']) as $consultorioConcatenados) {
    $consultorio = explode("..", $consultorioConcatenados);
    $pdf->Cell(55, 15, utf8_decode($consultorio[1]), 1, 0, 'L', 0);
}
$pdf->Cell(60, 15, utf8_decode($row['nommedic']),1,0,'R',0);

//TRATAMIENTO del paciente  


  $pdf->Ln(20);


$pdf->SetAutoPageBreak(true, 20);
$pdf->SetTopMargin(15);
$pdf->SetLeftMargin(10);
$pdf->SetRightMargin(10);

$pdf->setY(185);$pdf->setX(135);
$pdf->Ln();
$pdf->SetFont('Arial','',10);


$pdf->Text(10, 115, utf8_decode(strtoupper($row['preart'])));

  $pdf->Ln(5);

  $pdf->Text(10, 135, utf8_decode(strtoupper($row['tempp'])));

  $pdf->Ln(5);

  $pdf->Text(10, 155, utf8_decode(strtoupper($row['frecc'])));

  $pdf->Ln(5);

  $pdf->Text(10, 175, utf8_decode(strtoupper($row['pess'])));


  $pdf->Ln(5);

  $pdf->Text(80, 175, utf8_decode(strtoupper($row['tall'])));


  $pdf->Ln(5);

  $pdf->Text(155, 175, utf8_decode(strtoupper($row['estadd'])));

    }

        
      }
 
  catch(PDOException $e)
      {
      echo "La conexión ha fallado: " . $e->getMessage();
      }
 
  $conexion = null;






  
   //Genograma del paciente





//CONSSULTA del paciente





//TRATAMIENTO del paciente  


    
  



    $pdf->Output('triaje.pdf', 'D');
    //$pdf->Output();
 ?>