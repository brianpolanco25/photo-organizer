<?php
  

  if(isset($_POST['stupdperfpatient']))
{
    $nompa=trim($_POST['nompatt']);
    $numpat=trim($_POST['numpat']);
    $telepat=trim($_POST['telepat']);
    $nacipat=trim($_POST['nacipat']);
    $sexpat=trim($_POST['jenepat']);
    $direcpat=trim($_POST['direcpat']);

    

    $idpat=trim($_POST['txtidusrrr']);


    try {

        $query = "UPDATE paciente SET nompa=:nompa,
        numpat=:numpat,telepat=:telepat,nacipat=:nacipat,sexpat=:sexpat,
        direcpat=:direcpat WHERE idpat=:idpat LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            ':nompa' => $nompa,
            ':numpat' => $numpat,
            ':telepat' => $telepat,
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
            window.location = "../admistrador_paciente/escritorio.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../admistrador_paciente/escritorio.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


?>