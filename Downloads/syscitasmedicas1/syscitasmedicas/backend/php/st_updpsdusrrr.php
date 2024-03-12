<?php
  

  if(isset($_POST['stupdusrrrpsd']))
{
    
    $clave=MD5($_POST['clausrr']);

    $id=trim($_POST['txtid']);


    try {

        $query = "UPDATE usuarios SET clave=:clave WHERE id=:id LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            
            ':clave' => $clave,
            
            ':id' => $id
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Contraseña actualizada correctamente", "success").then(function() {
            window.location = "../acceso/usuarios.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../acceso/usuarios.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


?>