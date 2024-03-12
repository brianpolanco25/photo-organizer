<?php
  

  if(isset($_POST['stupdrroll']))
{
    $nomrol=trim($_POST['nomrrroll']);
    
    $idrol=trim($_POST['txtidrol']);


    try {

        $query = "UPDATE rol SET nomrol=:nomrol WHERE idrol=:idrol LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            ':nomrol' => $nomrol,
            
            ':idrol' => $idrol
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Actualizado correctamente", "success").then(function() {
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