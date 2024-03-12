<?php 
require_once('../../backend/bd/ctconex.php'); 
 if(isset($_POST['stadddcateee']))
 {
  //$username = $_POST['user_name'];// user name
  //$userjob = $_POST['user_job'];// user email
    
    $nomedicam=trim($_POST['nomcatee']);
   //$descr =trim($_POST['descconsul']);

   


  if(empty($nomedicam)){
   $errMSG = "Please enter number.";
  }


   
  $stmt = "SELECT * FROM cate_medica WHERE nomedicam ='$nomedicam'";
   if(empty($nomedicam)) {
       
                     echo '<script type="text/javascript">
swal("Error!", "Ya existe el registro a agregar!", "error").then(function() {
            window.location = "../historial/nueva_categoria.php";
        });
        </script>';



         }

         else
         {  // Validaremos primero que el document no exista
            $sql="SELECT * FROM cate_medica WHERE nomedicam ='$nomedicam'";
            

            $stmt = $connect->prepare($sql);
            $stmt->execute();

            if ($stmt->fetchColumn() == 0) // Si $row_cnt es mayor de 0 es porque existe el registro
            {
                if(!isset($errMSG))
  {
$stmt = $connect->prepare("INSERT INTO cate_medica(nomedicam,estado) VALUES(:nomedicam ,'1')");
    
    $stmt->bindParam(':nomedicam', $nomedicam);
    
    

   if($stmt->execute())
   {

echo '<script type="text/javascript">
swal("Registrado!", "Agregado correctamente", "success").then(function() {
            window.location = "../historial/nueva_categoria.php";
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
            window.location = "../historial/nueva_categoria.php";
        });
        </script>';

 // if no error occured, continue ....

}
  

  }
 
 }
?>