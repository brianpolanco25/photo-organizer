<?php 
require_once('../../backend/bd/ctconex.php'); 
 if(isset($_POST['stadddmedicamen']))
 {
  //$username = $_POST['user_name'];// user name
  //$userjob = $_POST['user_job'];// user email
    
    $codmedi=trim($_POST['txtcodemed']);
    $nommedic=trim($_POST['txtnommed']);
    $idcatmedia=trim($_POST['txtcatmedi']);
    $stock=trim($_POST['txtstomedi']);
    $prec=trim($_POST['txtpremedi']);
    $feexpira=trim($_POST['txtfemedi']);
   //$descr =trim($_POST['descconsul']);

   


  if(empty($codmedi)){
   $errMSG = "Please enter number.";
  }


   
  $stmt = "SELECT * FROM medicamento WHERE codmedi ='$codmedi'";
   if(empty($codmedi)) {
       
                     echo '<script type="text/javascript">
swal("Error!", "Ya existe el registro a agregar!", "error").then(function() {
            window.location = "../historial/medicamento.php";
        });
        </script>';



         }

         else
         {  // Validaremos primero que el document no exista
            $sql="SELECT * FROM medicamento WHERE codmedi ='$codmedi'";
            

            $stmt = $connect->prepare($sql);
            $stmt->execute();

            if ($stmt->fetchColumn() == 0) // Si $row_cnt es mayor de 0 es porque existe el registro
            {
                if(!isset($errMSG))
  {
$stmt = $connect->prepare("INSERT INTO medicamento(codmedi,nommedic,idcatmedia,stock,prec,feexpira,estado) VALUES(:codmedi,:nommedic,:idcatmedia,:stock,:prec,:feexpira ,'1')");
    
    $stmt->bindParam(':codmedi', $codmedi);
    $stmt->bindParam(':nommedic', $nommedic);
    $stmt->bindParam(':idcatmedia', $idcatmedia);
    $stmt->bindParam(':stock', $stock);
    $stmt->bindParam(':prec', $prec);
    $stmt->bindParam(':feexpira', $feexpira);
    
    

   if($stmt->execute())
   {

echo '<script type="text/javascript">
swal("Registrado!", "Agregado correctamente", "success").then(function() {
            window.location = "../historial/medicamento.php";
        });
        </script>';


   }
   else
   {
    $errMSG = "error while inserting....";
   }

  } 
            }

                else{

        echo '<script type="text/javascript">
swal("Error!", "Ya existe el registro a agregar!", "error").then(function() {
            window.location = "../historial/medicamento.php";
        });
        </script>';

 // if no error occured, continue ....

}
  

  }
 
 }
?>