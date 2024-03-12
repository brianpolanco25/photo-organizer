<?php
  

  if(isset($_POST['stupdperfdocc']))
{
    $nommedic=trim($_POST['nomusr']);
    $nummedc=trim($_POST['nummedic']);
    $telemed=trim($_POST['telemedic']);
    $direccmed=trim($_POST['direcmedic']);
    $genero=trim($_POST['jenemedic']);
    $idconsul=trim($_POST['consulmedic']);

    

    $idmedic=trim($_POST['txtidusrrr']);


    try {

        $query = "UPDATE medicos SET nommedic=:nommedic,
        nummedc=:nummedc,telemed=:telemed,direccmed=:direccmed,genero=:genero,
        idconsul=:idconsul WHERE idmedic=:idmedic LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            ':nommedic' => $nommedic,
            ':nummedc' => $nummedc,
            ':telemed' => $telemed,
            ':direccmed' => $direccmed,
            ':genero' => $genero,
            ':idconsul' => $idconsul,
            
            ':idmedic' => $idmedic
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Actualizado correctamente", "success").then(function() {
            window.location = "../admistrador_doctor/escritorio.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../admistrador_doctor/escritorio.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


?>