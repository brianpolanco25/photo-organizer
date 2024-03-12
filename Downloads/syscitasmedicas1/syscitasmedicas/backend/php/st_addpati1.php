<?php 
require_once('../../backend/bd/ctconex.php'); 
 if(isset($_POST['stadddpatia']))
 {
  //$username = $_POST['user_name'];// user name
  //$userjob = $_POST['user_job'];// user email
    
    $nompa=trim($_POST['nompati']);
    $numpat =trim($_POST['numpati']);

    $telepat=trim($_POST['telepati']);
   // $corrpat=trim($_POST['corrpati']);
    $nacipat=trim($_POST['nacipati']);
   
   // $sta=trim($_POST['jenepati']);
    $sexpat=trim($_POST['jenepati']);
    $direcpat=trim($_POST['direcpati']);


  if(empty($numpat)){
   $errMSG = "Please enter number.";
  }


   
  $stmt = "SELECT * FROM paciente WHERE numpat ='$numpat'";
   if(empty($numpat)) {
       
                     echo '<script type="text/javascript">
swal("Error!", "Ya existe el registro a agregar!", "error").then(function() {
            window.location = "../admistrador_secretaria/paciente.php";
        });
        </script>';



         }

         else
         {  // Validaremos primero que el document no exista
            $sql="SELECT * FROM paciente WHERE numpat ='$numpat'";
            

            $stmt = $connect->prepare($sql);
            $stmt->execute();

            if ($stmt->fetchColumn() == 0) // Si $row_cnt es mayor de 0 es porque existe el registro
            {
                if(!isset($errMSG))
  {
$stmt = $connect->prepare("INSERT INTO paciente(nompa, numpat,telepat,correo,clave,rol,nacipat ,sexpat,direcpat,estado,foto,st) VALUES(:nompa,:numpat,:telepat,'','','4',:nacipat,:sexpat,:direcpat ,'1','','1')");
    
    $stmt->bindParam(':nompa', $nompa);
    $stmt->bindParam(':numpat', $numpat);
    $stmt->bindParam(':telepat', $telepat);
    
    //$stmt->bindParam(':correo', $correo);
    $stmt->bindParam(':nacipat', $nacipat);


    $stmt->bindParam(':sexpat', $sexpat);
    $stmt->bindParam(':direcpat', $direcpat);
   

   if($stmt->execute())
   {

echo '<script type="text/javascript">
swal("Registrado!", "Agregado correctamente", "success").then(function() {
            window.location = "../admistrador_secretaria/paciente.php";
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
            window.location = "../admistrador_secretaria/paciente.php";
        });
        </script>';

 // if no error occured, continue ....

}
  

  }
 
 }
?>