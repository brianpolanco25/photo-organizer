    <?php 
require_once('../../backend/bd/ctconex.php');
if(isset($_POST['staddistormedic']))
{

    $id=trim($_POST['txtidcitt']);
    $idmedic=trim($_POST['txtidmedic']);
    $idpat=trim($_POST['txtidpacien']);
    $diagn=trim($_POST['txtdiajn']);
    $exafisi=trim($_POST['txtfisic']);
    $trata=trim($_POST['txttrataa']);
    $recet=trim($_POST['txtrecet']);

	

    
       $d3 = $connect->prepare("INSERT INTO pacie_histo (id,idmedic,idpat ,diagn,exafisi,trata,recet,stt) VALUES('$id','$idmedic', '$idpat','$diagn','$exafisi','$trata','$recet','1')");


       $stmt1 = $connect->prepare("UPDATE events SET stu = '1'  WHERE id = $id;");

             $inserted = $d3->execute();
             $inserted = $stmt1->execute();

             if($inserted>0){

		
		
		echo '<script type="text/javascript">
swal("Agregado!", "Agregado correctamente!", "success");
        </script>';


}else{  
    
        echo '<script type="text/javascript">
swal("Error!", "Error!", "error");
        </script>';

print_r($sql->errorInfo()); 
}
    


    }

?>