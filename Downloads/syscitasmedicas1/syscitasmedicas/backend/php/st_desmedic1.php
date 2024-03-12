<?php
  

  if(isset($_POST['stupddesac']))
{
   
    $idmedic=trim($_POST['txtididmedic']);


    try {

        $query = "UPDATE medicos SET state='0' WHERE idmedic=:idmedic LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            
            ':idmedic' => $idmedic
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Desactivado correctamente", "success").then(function() {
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