<?php
  

  if(isset($_POST['stupddesac']))
{
   
    $idcatmedia=trim($_POST['txtidcatmedia']);


    try {

        $query = "UPDATE cate_medica SET estado='0' WHERE idcatmedia=:idcatmedia LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            
            ':idcatmedia' => $idcatmedia
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Desactivado correctamente", "success").then(function() {
            window.location = "../historial/nueva_categoria.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../historial/nueva_categoria.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


?>