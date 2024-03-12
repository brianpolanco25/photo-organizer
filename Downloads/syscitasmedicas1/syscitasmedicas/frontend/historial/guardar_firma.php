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
    $firma = $_POST['firma'];



    $stmt = $connect->prepare("INSERT INTO pacie_histo (id,idmedic,idpat ,diagn,exafisi,trata,recet,stt,firma) VALUES (?, ?,?,?,?,?,?,?,?)");
    $stmt->execute([$id, $idmedic,$idpat,$diagn,$exafisi,$trata,$recet,,$firma]);

    echo "Firma guardada correctamente.";
}
?>
