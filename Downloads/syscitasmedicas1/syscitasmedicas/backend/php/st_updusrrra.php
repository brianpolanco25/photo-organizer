<?php
  

  if(isset($_POST['stupdusrrra']))
{
    $nombre=trim($_POST['nomusr']);
    $usuario=trim($_POST['usrusuri']);
    $correo=trim($_POST['nomcorr']);
    $rol=trim($_POST['namroll']);
    
    $id=trim($_POST['txtidusrrr']);


    try {

        $query = "UPDATE usuarios SET nombre=:nombre,usuario=:usuario,correo=:correo,rol=:rol WHERE id=:id LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            ':nombre' => $nombre,
            ':usuario' => $usuario,
            ':correo' => $correo,
            ':rol' => $rol,
            
            ':id' => $id
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Actualizado correctamente", "success").then(function() {
            window.location = "../configuracion/perfil.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../configuracion/perfil.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


?>