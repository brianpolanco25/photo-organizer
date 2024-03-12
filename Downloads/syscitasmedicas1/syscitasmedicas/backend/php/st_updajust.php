<?php
  

  if(isset($_POST['stupdajust']))
{
    $nomper=trim($_POST['nomemp']);
    $drec=trim($_POST['direempre']);
    $apert=trim($_POST['ouraper']);
    $cierr=trim($_POST['ourcerrar']);
    $ruc=trim($_POST['rucaju']);
    

    $idperf=trim($_POST['txtidaju']);


    try {

        $query = "UPDATE perfil SET nomper=:nomper,drec=:drec,apert=:apert,cierr=:cierr,ruc=:ruc WHERE idperf=:idperf LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            ':nomper' => $nomper,
            ':drec' => $drec,
            ':apert' => $apert,
            ':cierr' => $cierr,
            ':ruc' => $ruc,
            
            ':idperf' => $idperf
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Actualizado correctamente", "success").then(function() {
            window.location = "../configuracion/ajustes.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../configuracion/ajustes.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


?>