    <?php 
require_once('../../backend/bd/ctconex.php');
if(isset($_POST['stadddcitt']))
{

    $title=trim($_POST['motvcit']);
     //$color =trim($_POST['nummedic']);

    $idpat =trim($_POST['pacicit']);
    $idmedic=trim($_POST['mediccit']);
    $idconsul=trim($_POST['consulcit']);
   
   // $sta=trim($_POST['jenepati']);
    $start=trim($_POST['feccit']);
    $ourtim=trim($_POST['ourini']);
    $tiemp=trim($_POST['tiempcit']);
    $cost=trim($_POST['costcit']);
    $indic=trim($_POST['indicit']);

    

    
       $d3 = $connect->prepare("INSERT INTO events (title, color,idpat,idmedic,idconsul ,estado,start,end,ourtim,tiemp,cost,indic) VALUES('$title','#40E0D0', '$idpat','$idmedic','$idconsul','2','$start','','$ourtim','$tiemp','$cost','$indic')");


       

             $inserted = $d3->execute();
            

             if($inserted>0){

        
        
        echo '<script type="text/javascript">
swal("Registrado!", "Agregado correctamente", "success").then(function() {
            window.location = "../admistrador_secretaria/cita.php";
        });
        </script>';


}else{  
    
        echo '<script type="text/javascript">
swal("Error!", "Error!", "error");
        </script>';

print_r($sql->errorInfo()); 
}
    


    }

?>