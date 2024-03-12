<?php
  

  if(isset($_POST['stupddesac']))
{
  

    $idpat=trim($_POST['txtidpat']);


    try {

        $query = "UPDATE paciente SET estado='0' WHERE idpat=:idpat LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            
            ':idpat' => $idpat
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Desactivado correctamente", "success").then(function() {
            window.location = "../admistrador_secretaria/paciente.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../admistrador_secretaria/paciente.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


?>