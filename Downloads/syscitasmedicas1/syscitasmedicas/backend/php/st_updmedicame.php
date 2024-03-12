<?php
  

  if(isset($_POST['stupdconsult']))
{
    $nommedic=trim($_POST['txtnommed']);
    $idcatmedia=trim($_POST['txtcatmedi']);
    $stock=trim($_POST['txtstomedi']);
    $prec=trim($_POST['txtpremedi']);
    $feexpira=trim($_POST['txtfemedi']);
    

    $idmedicam=trim($_POST['txtidmedicam']);


    try {

        $query = "UPDATE medicamento SET nommedic=:nommedic,idcatmedia=:idcatmedia,stock=:stock,prec=:prec,feexpira=:feexpira WHERE idmedicam=:idmedicam LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            ':nommedic' => $nommedic,
            ':idcatmedia' => $idcatmedia,
            ':stock' => $stock,
            ':prec' => $prec,
            ':feexpira' => $feexpira,
            
            
            ':idmedicam' => $idmedicam
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Actualizado correctamente", "success").then(function() {
            window.location = "../historial/medicamento.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../historial/medicamento.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


?>