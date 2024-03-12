<?php
  

  if(isset($_POST['stupdmedipsd']))
{
    
    $clave=MD5($_POST['cladoc']);

    $idmedic=trim($_POST['txtidmedic']);


    try {

        $query = "UPDATE medicos SET clave=:clave WHERE idmedic=:idmedic LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            
            ':clave' => $clave,
            
            ':idmedic' => $idmedic
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Contraseña actualizada correctamente", "success").then(function() {
            window.location = "../admistrador_secretaria/medicos.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../admistrador_secretaria/medicos.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


?>