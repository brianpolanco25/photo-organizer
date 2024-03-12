<?php 
require_once('../../backend/bd/ctconex.php'); 
 if(isset($_POST['stadddrolll']))
 {
  //$username = $_POST['user_name'];// user name
  //$userjob = $_POST['user_job'];// user email
    
    $nomrol=trim($_POST['nomroll']);
   


  if(empty($nomrol)){
   $errMSG = "Please enter number.";
  }


   
  $stmt = "SELECT * FROM rol WHERE nomrol ='$nomrol'";
   if(empty($nomrol)) {
       
                     echo '<script type="text/javascript">
swal("Error!", "Ya existe el registro a agregar!", "error").then(function() {
            window.location = "../acceso/rol.php";
        });
        </script>';



         }

         else
         {  // Validaremos primero que el document no exista
            $sql="SELECT * FROM rol WHERE nomrol ='$nomrol'";
            

            $stmt = $connect->prepare($sql);
            $stmt->execute();

            if ($stmt->fetchColumn() == 0) // Si $row_cnt es mayor de 0 es porque existe el registro
            {
                if(!isset($errMSG))
  {
$stmt = $connect->prepare("INSERT INTO rol(nomrol, estado) VALUES(:nomrol,'1')");
    
    $stmt->bindParam(':nomrol', $nomrol);
   
   if($stmt->execute())
   {

echo '<script type="text/javascript">
swal("Registrado!", "Agregado correctamente", "success").then(function() {
            window.location = "../acceso/rol.php";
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
            window.location = "../acceso/rol.php";
        });
        </script>';

 // if no error occured, continue ....

}
  

  }
 
 }
?>