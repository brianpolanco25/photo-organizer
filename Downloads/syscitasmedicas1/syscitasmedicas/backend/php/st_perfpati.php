<?php
  

  if(isset($_POST['stupdcreatperfpatient']))
{
    $correo=trim($_POST['corrpati']);
    $clave=MD5($_POST['clapati']);

    $idpat=trim($_POST['txtidpat']);


    try {

        $query = "UPDATE paciente SET correo=:correo,clave=:clave,rol='4',st='1' WHERE idpat=:idpat LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            ':correo' => $correo,
            ':clave' => $clave,
            
            ':idpat' => $idpat
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Perfil creado correctamente", "success").then(function() {
            window.location = "../historial/paciente.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../historial/paciente.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


?>