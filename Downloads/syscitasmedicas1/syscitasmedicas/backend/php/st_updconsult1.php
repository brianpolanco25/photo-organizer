<?php
  

  if(isset($_POST['stupdconsult']))
{
    $nomconsul=trim($_POST['nomconsu']);
    $descr=trim($_POST['descconsul']);
    

    $idconsul=trim($_POST['txtidconsul']);


    try {

        $query = "UPDATE consultorio SET nomconsul=:nomconsul,descr=:descr WHERE idconsul=:idconsul LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            ':nomconsul' => $nomconsul,
            ':descr' => $descr,
            
            ':idconsul' => $idconsul
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Actualizado correctamente", "success").then(function() {
            window.location = "../admistrador_secretaria/consultorios.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../admistrador_secretaria/consultorios.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
}


?>