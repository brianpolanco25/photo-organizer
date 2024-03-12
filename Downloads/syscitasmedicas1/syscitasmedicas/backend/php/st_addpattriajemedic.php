    <?php 
require_once('../../backend/bd/ctconex.php');
if(isset($_POST['stadddtriajmedic']))
{

    $idpat=trim($_POST['txtidpacie']);
    $idmedic=trim($_POST['txtidmedcc']);
    $id=trim($_POST['txtidcittt']);
    $preart=trim($_POST['presart']);
    $tempp=trim($_POST['tempt']);
    $frecc=trim($_POST['freccard']);
    $pess=trim($_POST['pesok']);
    $tall=trim($_POST['tall']);
    $estadd=trim($_POST['estaaa']);
	
	
    
       $d3 = $connect->prepare("INSERT INTO pacie_tria (idpat,idmedic,id ,preart,tempp,frecc,pess,tall,estadd) VALUES('$idpat','$idmedic', '$id','$preart','$tempp','$frecc','$pess','$tall','$estadd')");


       $stmt1 = $connect->prepare("UPDATE events SET sttt = '1'  WHERE id = $id;");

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