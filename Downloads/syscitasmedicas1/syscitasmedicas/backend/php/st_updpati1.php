<?php
  

  if(isset($_POST['stupdpatien']))
{
    $nompa=trim($_POST['nompati']);
    $numpat=trim($_POST['numpati']);
    $telepat=trim($_POST['telepati']);
    $correo=trim($_POST['corrpati']);
    $nacipat=trim($_POST['nacipati']);
    $sexpat=trim($_POST['jenepati']);
    $direcpat=trim($_POST['direcpati']);

    $idpat=trim($_POST['txtidpat']);


    try {

        $query = "UPDATE paciente SET nompa=:nompa,numpat=:numpat,telepat=:telepat,correo=:correo,nacipat=:nacipat,sexpat=:sexpat,direcpat=:direcpat WHERE idpat=:idpat LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            ':nompa' => $nompa,
            ':numpat' => $numpat,
            ':telepat' => $telepat,
            ':correo' => $correo,
            ':nacipat' => $nacipat,
            ':sexpat' => $sexpat,
            ':direcpat' => $direcpat,
            ':idpat' => $idpat
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Actualizado correctamente", "success").then(function() {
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