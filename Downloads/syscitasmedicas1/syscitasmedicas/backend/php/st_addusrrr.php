<?php 
require_once('../../backend/bd/ctconex.php'); 
 if(isset($_POST['stadddusr']))
 {
  //$username = $_POST['user_name'];// user name
  //$userjob = $_POST['user_job'];// user email
    
    $nombre=trim($_POST['nomusr']);
    $usuario =trim($_POST['usrusuri']);
    
    $correo =trim($_POST['nomcorr']);
    $clave=MD5($_POST['clausr']);
    $rol =trim($_POST['namroll']);

   $limite = 2;


  if(empty($usuario)){
   $errMSG = "Please enter number.";
  }


   
  $stmt = "SELECT * FROM usuarios WHERE usuario ='$usuario'";
   if(empty($usuario)) {
       
                     echo '<script type="text/javascript">
swal("Error!", "Ya existe el registro a agregar!", "error").then(function() {
            window.location = "../acceso/usuarios.php";
        });
        </script>';



         }

         else
         {  // Validaremos primero que el document no exista
            $sql="SELECT * FROM usuarios WHERE usuario ='$usuario'";
            

            $stmt = $connect->prepare($sql);
            $stmt->execute();

            if ($stmt->fetchColumn() == 0) // Si $row_cnt es mayor de 0 es porque existe el registro
            {
                if(!isset($errMSG))
  {




    $stmt = $connect->prepare("INSERT INTO usuarios(nombre, usuario,correo,clave,rol,state) VALUES(:nombre,:usuario,:correo,:clave ,:rol,'1')");
    
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':usuario', $usuario);
    $stmt->bindParam(':correo', $correo);
    $stmt->bindParam(':clave', $clave);
    $stmt->bindParam(':rol', $rol);
    

   if($stmt->execute())
   {

echo '<script type="text/javascript">
swal("Registrado!", "Agregado correctamente", "success").then(function() {
            window.location = "../acceso/usuarios.php";
        });
        </script>';


   }
   else
   {
    $errMSG = "error while inserting....";
   }
    // code...



  } 
            }

                else{

        echo '<script type="text/javascript">
swal("Error!", "Ya existe el registro a agregar!", "error").then(function() {
            window.location = "../acceso/usuarios.php";
        });
        </script>';

 // if no error occured, continue ....

}
  

  }
 
 }
?>