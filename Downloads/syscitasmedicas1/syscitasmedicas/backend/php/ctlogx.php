<?php 
    require '../backend/bd/ctconex.php';

    if(isset($_POST['ctxlog'])) {
    $errMsg = '';

    // Get data from FORM
    $correo = $_POST['correo'];
    
    $clave = MD5($_POST['clave']);

    if($correo == '')
      $errMsg = 'Digite su correo';
    if($clave == '')
      $errMsg = 'Digite su contraseña';

    if($errMsg == '') {
      try {
$stmt = $connect->prepare('SELECT id, usuario,nombre, correo,clave, rol,state FROM usuarios WHERE correo = :correo UNION 
SELECT idmedic, telemed,nommedic, correo,clave, rol,state FROM medicos WHERE correo = :correo UNION SELECT idpat, telepat, nompa,correo,clave, rol, estado FROM paciente WHERE correo = :correo');


        $stmt->execute(array(
          ':correo' => $correo
          
          
          ));
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if($data == false){
          $errMsg = "El nombre de correo: $correo no se encuentra , puede solicitarlo con el administrador.";
        }
        else {
          if($clave == $data['clave']) {

            $_SESSION['id'] = $data['id'];
            $_SESSION['usuario'] = $data['usuario'];
            $_SESSION['nombre'] = $data['nombre'];
            $_SESSION['correo'] = $data['correo'];
            $_SESSION['clave'] = $data['clave'];
            $_SESSION['rol'] = $data['rol'];
            $_SESSION['state'] = $data['state'];
            
    

          if($_SESSION['rol'] == 1){
               //  header('Location: administrador/escritorio.php');

             echo "<script language='JavaScript'>";
            echo "location = 'administrador/escritorio.php'";
            echo "</script>"; 

              }elseif($_SESSION['rol'] == 3){
				   echo "<script language='JavaScript'>";
            echo "location = 'admistrador_doctor/escritorio.php'";
            echo "</script>";
			  }elseif($_SESSION['rol'] == 2){
           echo "<script language='JavaScript'>";
            echo "location = 'admistrador_secretaria/escritorio.php'";
            echo "</script>";
        }elseif($_SESSION['rol'] == 4){
           echo "<script language='JavaScript'>";
            echo "location = 'admistrador_paciente/escritorio.php'";
            echo "</script>";
        }
                  exit;
                }
                  else
            $errMsg = 'Contraseña incorrecta.';
        }
      }
      catch(PDOException $e) {
        $errMsg = $e->getMessage();
      }
    }
  }
 ?>