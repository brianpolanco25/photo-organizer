<?php
  

  if(isset($_POST['stupdact']))
{
   
    $idmedicam=trim($_POST['txtidmedicam']);


    try {

        $query = "UPDATE medicamento SET estado='1' WHERE idmedicam=:idmedicam LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            
            ':idmedicam' => $idmedicam
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Activado correctamente", "success").then(function() {
            window.location = "../historial/medicamento.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../historial/medicamento.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


?>