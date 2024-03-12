<?php
  

  if(isset($_POST['stupdpacientpsd']))
{
    
    $clave=MD5($_POST['clapati']);

    $idpat=trim($_POST['txtidpat']);


    try {

        $query = "UPDATE paciente SET clave=:clave WHERE idpat=:idpat LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            
            ':clave' => $clave,
            
            ':idpat' => $idpat
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Contraseña actualizada correctamente", "success").then(function() {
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