<?php 
require_once('../../backend/bd/ctconex.php'); 
 if(isset($_POST['stadddconsult']))
 {
  //$username = $_POST['user_name'];// user name
  //$userjob = $_POST['user_job'];// user email
    
    $nomconsul=trim($_POST['nomconsul']);
    $descr =trim($_POST['descconsul']);

   


  if(empty($nomconsul)){
   $errMSG = "Please enter number.";
  }


   
  $stmt = "SELECT * FROM consultorio WHERE nomconsul ='$nomconsul'";
   if(empty($nomconsul)) {
       
                     echo '<script type="text/javascript">
swal("Error!", "Ya existe el registro a agregar!", "error").then(function() {
            window.location = "../admistrador_secretaria/consultorios.php";
        });
        </script>';



         }

         else
         {  // Validaremos primero que el document no exista
            $sql="SELECT * FROM consultorio WHERE nomconsul ='$nomconsul'";
            

            $stmt = $connect->prepare($sql);
            $stmt->execute();

            if ($stmt->fetchColumn() == 0) // Si $row_cnt es mayor de 0 es porque existe el registro
            {
                if(!isset($errMSG))
  {
$stmt = $connect->prepare("INSERT INTO consultorio(nomconsul, descr,estado) VALUES(:nomconsul,:descr ,'1')");
    
    $stmt->bindParam(':nomconsul', $nomconsul);
    $stmt->bindParam(':descr', $descr);
    

   if($stmt->execute())
   {

echo '<script type="text/javascript">
swal("Registrado!", "Agregado correctamente", "success").then(function() {
            window.location = "../admistrador_secretaria/consultorios.php";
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
            window.location = "../admistrador_secretaria/consultorios.php";
        });
        </script>';

 // if no error occured, continue ....

}
  

  }
 
 }
?>