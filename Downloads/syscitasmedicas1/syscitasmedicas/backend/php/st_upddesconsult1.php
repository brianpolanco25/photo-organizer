<?php
  

  if(isset($_POST['stupddesac']))
{
   

    $idconsul=trim($_POST['txtidconsul']);


    try {

        $query = "UPDATE consultorio SET estado='0' WHERE idconsul=:idconsul LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            
            ':idconsul' => $idconsul
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Desactivado correctamente", "success").then(function() {
            window.location = "../admistrador_secretaria/consultorios.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../admistrador_secretaria/consultorios.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


?>