<?php
session_start();
    if (isset($_SESSION['id'])){
        header('Location: administrador/escritorio.php');
    } 
include_once '../backend/php/ctlogx.php'
 ?>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ESTHETIC HOME & SPA</title>
    <link rel="stylesheet" href="../backend/css/style.css">
    <link rel="icon" type="image/png" href="../backend/img/logo.png"/>
</head>
<body>
    <div class="login-wrapper">

        <div class=" box-image box-col">
 <img src="../backend/img/adad.webp" alt="sideimage"> 
        </div>
        <div class="box-col">
           <div class="box-form">
               <div class="inner">
                   <div class="form-head">
                       <div class="title">
                            ESTHETIC HOME & SPA
                       </div>
                       <?php 
                            if (isset($errMsg)) {
                                echo '
    <div style="color:#FF0000;text-align:center;font-size:20px; font-weight:bold;">'.$errMsg.'</div>
    ';  ;
                            }

                        ?>
                       <form autocomplete="off" method="post"  role="form" onsubmit="return validarFormulario()">
                           <div class="form-group">
                           
                           <input type="email" id="correo" name="correo" value="<?php if(isset($_POST['correo'])) echo $_POST['correo'] ?>"  class="form-control" placeholder="Correo electrónico ">
                           <span id="error-email" style="color: red;"></span>
                       </div>
                       <div class="form-group">
                           
                           <input type="password" id="clave" name="clave" value="<?php if(isset($_POST['clave'])) echo MD5($_POST['clave']) ?>"  class="form-control" placeholder="Contraseña">
                           <span id="error-password" style="color: red;"></span>
                       </div>
                      
                       <div class="actions">
                           <button name='ctxlog' type="submit" class="btn btn-submit">INICIAR SESIÓN</button>
                       </div>
                       </form>
                       
                   </div>
               </div>
           </div>

        </div>
    </div>
  <script src="../backend/js/jquery-3.3.1.min.js"></script>
  <script type="text/javascript" src="../backend/js/reenvio.js"></script>
  <script type="text/javascript" src="../backend/js/valform.js"></script>
      <script type="text/javascript">
        
    </script>
</body>
</html>