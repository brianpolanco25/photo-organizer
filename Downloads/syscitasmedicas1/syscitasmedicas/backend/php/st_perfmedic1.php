<?php
  

  if(isset($_POST['stupdcreatperfpatien']))
{
    $correo=trim($_POST['corrdoc']);
    $clave=MD5($_POST['cladoc']);

    $idmedic=trim($_POST['txtidmedic']);


    try {

        $query = "UPDATE medicos SET correo=:correo,clave=:clave,rol='3',st='1' WHERE idmedic=:idmedic LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            ':correo' => $correo,
            ':clave' => $clave,
            
            ':idmedic' => $idmedic
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Perfil creado correctamente", "success").then(function() {
            window.location = "../admistrador_secretaria/medicos.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../admistrador_secretaria/medicos.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


?>