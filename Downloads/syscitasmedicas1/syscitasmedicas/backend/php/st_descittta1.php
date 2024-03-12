<?php
  

  if(isset($_POST['stupddesac']))
{
   
    $id=trim($_POST['txtid']);


    try {

        $query = "UPDATE events SET stu='0' WHERE id=:id LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            
            ':id' => $id
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Cancelado correctamente", "success").then(function() {
            window.location = "../admistrador_secretaria/listado_cita.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../admistrador_secretaria/listado_cita.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


?>