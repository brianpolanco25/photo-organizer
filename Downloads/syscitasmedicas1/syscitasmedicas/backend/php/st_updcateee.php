<?php
  

  if(isset($_POST['stupdcateee']))
{
    $nomedicam=trim($_POST['nomcatee']);
    

    $idcatmedia=trim($_POST['txtidcatmedia']);


    try {

        $query = "UPDATE cate_medica SET nomedicam=:nomedicam WHERE idcatmedia=:idcatmedia LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            ':nomedicam' => $nomedicam,
            
            
            ':idcatmedia' => $idcatmedia
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Actualizado correctamente", "success").then(function() {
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