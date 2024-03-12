<?php 
require_once('../../backend/bd/ctconex.php'); 
 if(isset($_POST['stadddmedic']))
 {
  //$username = $_POST['user_name'];// user name
  //$userjob = $_POST['user_job'];// user email
    
    $nommedic=trim($_POST['nommedic']);
    $nummedc =trim($_POST['nummedic']);

    $telemed =trim($_POST['telemedic']);
    $genero=trim($_POST['jenemedic']);
    $idconsul=trim($_POST['consulmedic']);
   
   // $sta=trim($_POST['jenepati']);
    $direccmed=trim($_POST['direcmedic']);
   


  if(empty($nummedc)){
   $errMSG = "Please enter number.";
  }


   
  $stmt = "SELECT * FROM medicos WHERE nummedc ='$nummedc'";
   if(empty($nummedc)) {
       
                     echo '<script type="text/javascript">
swal("Error!", "Ya existe el registro a agregar!", "error").then(function() {
            window.location = "../admistrador_secretaria/consultorios.php";
        });
        </script>';



         }

         else
         {  // Validaremos primero que el document no exista
            $sql="SELECT * FROM medicos WHERE nummedc ='$nummedc'";
            

            $stmt = $connect->prepare($sql);
            $stmt->execute();

            if ($stmt->fetchColumn() == 0) // Si $row_cnt es mayor de 0 es porque existe el registro
            {
                if(!isset($errMSG))
  {
$stmt = $connect->prepare("INSERT INTO medicos(nommedic, nummedc,telemed,direccmed,genero ,idconsul,correo,clave,rol,state,st,foto) VALUES(:nommedic,:nummedc,:telemed,:direccmed,:genero,:idconsul,'','','3' ,'1','1','')");
    
    $stmt->bindParam(':nommedic', $nommedic);
    $stmt->bindParam(':nummedc', $nummedc);
    $stmt->bindParam(':telemed', $telemed);
    
    $stmt->bindParam(':direccmed', $direccmed);
    $stmt->bindParam(':genero', $genero);


    $stmt->bindParam(':idconsul', $idconsul);
    
   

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