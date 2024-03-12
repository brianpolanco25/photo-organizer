<?php
  

  if(isset($_POST['stupdcittt']))
{
    $title=trim($_POST['motvcit']);
    $idpat=trim($_POST['pacicit']);
	$idmedic=trim($_POST['mediccit']);
	$idconsul=trim($_POST['consulcit']);
	$ourtim=trim($_POST['ourini']);
	$tiemp=trim($_POST['tiempcit']);
	$cost=trim($_POST['costcit']);
	$indic=trim($_POST['indicit']);
	$start=trim($_POST['feccit']);
    

    $id=trim($_POST['txtidcitt']);
	
	  if(empty($start)){
   $errMSG = "Please enter number.";
  }
  
    $stmt = "SELECT * FROM events WHERE start ='$start'";
   if(empty($start)) {
    echo '<script type="text/javascript">
swal("Error!", "Ya existe el registro a agregar!", "error").then(function() {
            window.location = "../admistrador_secretaria/listado_cita.php";
        });
        </script>';
         }
		 else
         {
			$sql="SELECT * FROM events WHERE start ='$start'";
            $stmt = $connect->prepare($sql);
            $stmt->execute(); 
			
			if ($stmt->fetchColumn() == 0) // Si $row_cnt es mayor de 0 es porque existe el registro
            {
			   	if(!isset($errMSG))
                  {
					     try {

        $query = "UPDATE events SET title=:title,idpat=:idpat,idmedic=:idmedic,idconsul=:idconsul,ourtim=:ourtim
		,tiemp=:tiemp,cost=:cost,indic=:indic,start=:start WHERE id=:id LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            ':title' => $title,
            ':idpat' => $idpat,
			':idmedic' => $idmedic,
			':idconsul' => $idconsul,
			':ourtim' => $ourtim,
			':tiemp' => $tiemp,
			':cost' => $cost,
            ':indic' => $indic,
			':start' => $start,
			
            ':id' => $id
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            echo '<script type="text/javascript">
swal("¡Actualizado!", "Actualizado correctamente", "success").then(function() {
            window.location = "../admistrador_secretaria/listado_cita.php";
        });
        </script>';
            exit(0);
        }
        else
        {
           echo '<script type="text/javascript">
swal("Error!", "Error al actualizar", "error").then(function() {
            window.location = "../admistrador_secretaria/listado_cita.php";
        });
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    } 
				  }
			}
			                else{

        echo '<script type="text/javascript">
swal("Error!", "Ya existe el registro a agregar!", "error").then(function() {
            window.location = "../admistrador_secretaria/listado_cita.php";
        });
        </script>';

 // if no error occured, continue ....

}
			 
		 }



}


?>