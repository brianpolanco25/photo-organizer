<?php
  

  if(isset($_POST['stupdperfseccr']))
{
    $nombre=trim($_POST['nomusr']);
    $usuario=trim($_POST['usursecr']);
    $correo=trim($_POST['corrsecr']);
    
    

    $id=trim($_POST['txtidusrrr']);


    try {

        $query = "UPDATE usuarios SET nombre=:nombre,
        usuario=:usuario,correo=:correo WHERE id=:id LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            ':nombre' => $nombre,
            ':usuario' => $usuario,
            ':correo' => $correo,
            
            
            ':id' => $id
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Actualizado correctamente", "success").then(function() {
            window.location = "../admistrador_secretaria/escritorio.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../admistrador_secretaria/escritorio.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


?>