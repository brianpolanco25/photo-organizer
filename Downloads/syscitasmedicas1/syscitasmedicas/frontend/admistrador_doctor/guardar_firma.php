<?php
require '../../backend/bd/ctconex.php'; // Archivo que contiene la configuración de la conexión PDO

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $id=trim($_POST['txtidcitt']);
    $idmedic=trim($_POST['txtidmedic']);
    $idpat=trim($_POST['txtidpacien']);
    $diagn=trim($_POST['txtdiajn']);
    $exafisi=trim($_POST['txtfisic']);
    $trata=trim($_POST['txttrataa']);
    $recet=trim($_POST['txtrecet']);
    $firmaBase64  = trim($_POST['firma']);
    // Convertir la firma base64 a una imagen y guardarla en la base de datos
    $firma = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $firmaBase64));
    $stt =1;
    // Guardar la firma como un archivo en el servidor
    $firmaArchivo = uniqid() . '.png';
    file_put_contents($firmaArchivo, $firma);


    $stmt = $connect->prepare("INSERT INTO pacie_histo (id,idmedic,idpat ,diagn,exafisi,trata,recet,stt,firma) VALUES (:id, :idmedic,:idpat,:diagn,:exafisi,:trata,:recet,:stt,:firma)");
        
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':idmedic', $idmedic);
    $stmt->bindParam(':idpat', $idpat);
    $stmt->bindParam(':diagn', $diagn);
    $stmt->bindParam(':exafisi', $exafisi);
    $stmt->bindParam(':trata', $trata);
    $stmt->bindParam(':recet', $recet);
    $stmt->bindParam(':stt', $stt);
    $stmt->bindParam(':firma', $firmaArchivo);
    $stmt->execute();


    echo '<script type="text/javascript">
swal("Agregado!", "Agregado correctamente!", "success");
        </script>';
    exit();
    
}
?>
