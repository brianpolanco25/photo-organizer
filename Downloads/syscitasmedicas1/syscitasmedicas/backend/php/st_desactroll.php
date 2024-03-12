<?php
  

  if(isset($_POST['stupddesac']))
{
   

    $idrol=trim($_POST['txtidrol']);


    try {

        $query = "UPDATE rol SET estado='0' WHERE idrol=:idrol LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            
            ':idrol' => $idrol
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Desactivado correctamente", "success").then(function() {
            window.location = "../acceso/rol.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../acceso/rol.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


?>