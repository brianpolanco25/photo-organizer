<?php
  

  if(isset($_POST['stupdmedic']))
{
    $nommedic=trim($_POST['nomvmedic']);
    $nummedc=trim($_POST['nummedic']);
    $telemed=trim($_POST['telemedic']);
    $direccmed=trim($_POST['direcmedic']);
    $genero=trim($_POST['jenemedic']);
    $idconsul=trim($_POST['consulmedic']);
    $correo=trim($_POST['corrdoc']);

    $idmedic=trim($_POST['txtidmedic']);


    try {

        $query = "UPDATE medicos SET nommedic=:nommedic,nummedc=:nummedc,telemed=:telemed,direccmed=:direccmed,genero=:genero,idconsul=:idconsul,correo=:correo WHERE idmedic=:idmedic LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            ':nommedic' => $nommedic,
            ':nummedc' => $nummedc,
            ':telemed' => $telemed,
            ':direccmed' => $direccmed,
            ':genero' => $genero,
            ':idconsul' => $idconsul,
            ':correo' => $correo,
            ':idmedic' => $idmedic
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Actualizado correctamente", "success").then(function() {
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