<?php
ob_start();
     session_start();
	     if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 3){
    header('location: ../erro404.php');
  }
?>
<?php if(isset($_SESSION['id'])) { ?>
<!doctype html>
<html lang="es">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
       <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
        <title>ESTHETIC HOME & SPA
          </title>
          <link rel="stylesheet" href="../../backend/css/bootstrap.min.css">
         <!----css3---->
        <link rel="stylesheet" href="../../backend/css/custom.css">
          <!-- SLIDER REVOLUTION 4.x CSS SETTINGS -->
     
      <link rel="stylesheet" type="text/css" href="../../backend/css/material.css">
      <link rel="icon" type="image/png" href="../../backend/img/logo.png"/>
                                                <!-- Data Tables -->
    <link rel="stylesheet" type="text/css" href="../../backend/css/datatable.css">
    <link rel="stylesheet" type="text/css" href="../../backend/css/buttonsdataTables.css">
    <link rel="stylesheet" type="text/css" href="../../backend/css/font.css">
  </head>
  <body>
  
<div class="wrapper">
<div class="body-overlay"></div>
        <!-- Sidebar  -->
        <nav id="sidebar">
            <?php
 require '../../backend/bd/ctconex.php'; 
 $id = $_SESSION['id'];
 $sentencia = $connect->prepare("SELECT * FROM perfil");
 $sentencia->execute();

$data =  array();
if($sentencia){
  while($r = $sentencia->fetchObject()){
    $data[] = $r;
  }
}
   ?>
   <?php if(count($data)>0):?>
        <?php foreach($data as $p):?> 

            <div class="sidebar-header">
                <h3><img src="../../backend/img/subidas/<?php echo  $p->foto  ; ?>" class="img-fluid"/><span><?php echo  $p->nomper  ; ?></span></h3>
            </div>

          <?php endforeach; ?>
    <?php else:?>
    <div class="alert alert-warning" role="alert">
  No se encontró ningún dato!
</div>

    <?php endif; ?> 
            <ul class="list-unstyled components">
               <li  class="">
                    <a href="../admistrador_doctor/escritorio.php" class="dashboard"><i class="material-icons">dashboard</i><span>Panel</span></a>
                </li>




               
               
                <li class="dropdown active">
                    <a href="#homeSubmenu1" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                         <i class="material-icons">history_edu</i><span>Historial</span></a>
                    <ul class="collapse list-unstyled menu" id="homeSubmenu1">
                        
                        <li class="">
                            <a href="listado_cita.php">Listado citas</a>
                        </li>
                        <li class="active">
                            <a href="paciente.php">Pacientes</a>
                        </li>
                        
                    </ul>
                </li>
                
               
                    
                    <li class="dropdown">
                    <a href="#pageSubmenu5" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                         <i class="material-icons">settings</i><span>Configuracion</span></a>
                    <ul class="collapse list-unstyled menu" id="pageSubmenu5">
                        <li>
                            <a href="perfil.php">Mi perfil</a>
                        </li>
                       
                       
                    </ul>
                </li>

                                <div class="small-screen navbar-display">
                <li class="dropdown d-lg-none d-md-block d-xl-none d-sm-block">
                    <a href="#homeSubmenu0" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                         <i class="material-icons">power_settings_new</i>Cerrar sesion</a>
                    <ul class="collapse list-unstyled menu" id="homeSubmenu0">
                                    <li>
                                    <a data-toggle="modal" href="#new" style="color: #db001d;">Cerrar sesion</a>
                                    </li>
                    </ul>
                </li>
               </div>
               
           
            </ul>

           
        </nav>
          
          

        <!-- Page Content  -->
        <div id="content">
          
          <div class="top-navbar">
            <nav class="navbar navbar-expand-lg">
                <div class="container-fluid">

                    <button type="button" id="sidebarCollapse" class="d-xl-block d-lg-block d-md-mone d-none">
                        <span class="material-icons">arrow_back_ios</span>
                    </button>
                         
                         <a class="navbar-brand" href="#"> Dashboard </a>
                         
                    <button class="d-inline-block d-lg-none ml-auto more-button" type="button" data-toggle="collapse"
                         data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="material-icons">more_vert</span>
                    </button>

                    <div class="collapse navbar-collapse d-lg-block d-xl-block d-sm-none d-md-none d-none" id="navbarSupportedContent">
                        <ul class="nav navbar-nav ml-auto">   
                            <li class="dropdown nav-item active">
                                <a href="#" class="nav-link" data-toggle="dropdown">
                                   <span class="material-icons">person</span>
                                          
                               </a>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a data-toggle="modal" href="#new" style="color: #db001d;">Cerrar sesion</a>
                                    </li>
                                    
                                  
                                </ul>
                            </li>
                           
                        </ul>
                    </div>
                </div>
            </nav>
         </div>
               
               
               <div class="main-content">
                                              <nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="admistrador_doctor/escritorio.php">Panel administrativo</a></li>
    <li class="breadcrumb-item"><a href="paciente.php">Pacientes</a></li>
    <li class="breadcrumb-item active" aria-current="page">Historial</li>

  </ol>
</nav>
                         <div class="row ">
                        <div class="col-lg-12 col-md-12">
                            <div class="card" style="min-height: 485px">
                                <div class="card-header card-header-text">
                                    <h4 class="card-title">Paciente historial</h4>
                                    <p class="category">Nuevos pacientes recientes añadidos</p>

                                    <a data-toggle="modal" href="#newhistormedic" class="btn btn-danger text-white"><i class='material-icons' data-toggle='tooltip' title='add'>add</i>Nuevo historial</a>

                                    
                                    
                                </div>
                                <div class="card-content table-responsive">
                                    
                                    <?php
                
                $id = $_GET['id'];
 $sentencia = $connect->prepare("SELECT pacie_histo.idhispa, events.id, events.title, events.estado, events.ourtim, events.tiemp, events.cost, events.indic, events.start, events.stu, events.sttt, medicos.idmedic, medicos.nommedic, medicos.nummedc, medicos.telemed, paciente.idpat, paciente.nompa, paciente.numpat, paciente.telepat, paciente.sexpat, pacie_histo.diagn, pacie_histo.exafisi, pacie_histo.trata, pacie_histo.recet, pacie_histo.stt ,GROUP_CONCAT(consultorio.idconsul, '..', consultorio.nomconsul, '..' SEPARATOR '__') AS consultorio FROM pacie_histo INNER  JOIN events ON pacie_histo.id = events.id INNER JOIN medicos ON pacie_histo.idmedic = medicos.idmedic INNER JOIN paciente ON pacie_histo.idpat = paciente.idpat  INNER JOIN consultorio ON medicos.idconsul = consultorio.idconsul WHERE paciente.idpat= '$id' 
 GROUP BY pacie_histo.idhispa;");
 $sentencia->execute();

$data =  array();
if($sentencia){
  while($r = $sentencia->fetchObject()){
    $data[] = $r;
  }
}
   ?>
   <?php if(count($data)>0):?>


    <table class="table table-hover" id="example">
       <thead class="text-primary">
         <tr>
             <th>Opciones</th>
             <th>Fecha</th>
             <th>Motivo</th>
             <th>Dias restantes</th>
             <th>Medico</th>
             <th>Consultorio</th>   
             <th>Paciente</th>

         </tr>  
       </thead>
       <tbody>
           <?php foreach($data as $g):?>
            <tr>
                <td>
                 
                 

                    <?php    if($g->stt =='1')  { ?>


                <a class="btn btn-info text-white" target="_blank" href="imprimir.php?id=<?php echo  $g->id; ?>"><i class='material-icons' data-toggle='tooltip' title='description'>description</i>Historial</a>  

                <a class="btn btn-dark text-white"  href="consentimiento_botox.php?id=<?php echo  $g->id; ?>"><i class='material-icons' data-toggle='tooltip' title='description'>assignment</i>Consentimiento para botox</a>

                <a class="btn btn-dark text-white"  href="consentimiento_relleno.php?id=<?php echo  $g->id; ?>"><i class='material-icons' data-toggle='tooltip' title='description'>assignment</i>Consentimiento para relleno dérmico </a>  

                <a class="btn btn-dark text-white"  href="consentimiento_testimonio.php?id=<?php echo  $g->id; ?>"><i class='material-icons' data-toggle='tooltip' title='description'>assignment</i>Testimonio, Foto y Video Lanzamiento</a>


                <a class="btn btn-dark text-white"  href="consentimiento_mesoterapia.php?id=<?php echo  $g->id; ?>"><i class='material-icons' data-toggle='tooltip' title='description'>assignment</i>Consentimiento para mesoterapia</a>


                <a class="btn btn-dark text-white"  href="consentimiento_tratamiento.php?id=<?php echo  $g->id; ?>"><i class='material-icons' data-toggle='tooltip' title='description'>assignment</i>Consentimiento para tratamiento peeling químico</a> 


                <a class="btn btn-dark text-white"  href="consentimiento_dermapen.php?id=<?php echo  $g->id; ?>"><i class='material-icons' data-toggle='tooltip' title='description'>assignment</i>Consentimiento para tratamiento dermapen</a>


                <a class="btn btn-dark text-white"  href="consentimiento_micropigmentacion.php?id=<?php echo  $g->id; ?>"><i class='material-icons' data-toggle='tooltip' title='description'>assignment</i>Consentimiento para micropigmentación</a>


                <a class="btn btn-dark text-white"  href="consentimiento_fototerapia.php?id=<?php echo  $g->id; ?>"><i class='material-icons' data-toggle='tooltip' title='description'>assignment</i>Consentimiento para fototerapia o máscara led </a>


                 
               
                        <?php  }   else {?> 
                 
                 




                            <?php  } ?> 



                </td>
                <td>
                <?php 
                $feeee = $g->start;  
                $newdae = date('Y-m-d', strtotime($feeee));
                echo $newdae;
                ?> 
                </td>
                <td><?php echo  $g->title; ?> </td>
                <td>
                                                        <?php
                                          $esta=$g->stu;
                                          $nn=0;
                                          $feeee = $g->start;
                                          $fechaLimite = date('d-m-Y', strtotime($feeee));
                                          //$fechaEnvio = $d->fefin; 
                                          $fechaActual = date('Y-m-d'); 
                                          
                                          $diasRestan=floor((strtotime($fechaLimite)- strtotime($fechaActual)) / (60*60*24)); 
                                          if($diasRestan < 0){
                                             echo"<span class='badge badge-danger'>se paso el dia</span>" ;
                                          }elseif($esta == 0){
                                               echo"<span class='badge badge-danger'>cancelado</span>" ;
                                          }else{
                                              echo $diasRestan;
                                          }
                                          
                                        ?>
                
                </td>
                <td><?php echo  $g->nommedic; ?> </td>

                

                <?php foreach(explode("__", $g->consultorio) as $consultorioConcatenados){ 
$consultorio = explode("..", $consultorioConcatenados)
?>
<td>
<?php echo $consultorio[1] ?>
</td>
<?php } ?>


                <td><?php echo  $g->nompa; ?> </td>
        
               

            </tr>
             
            <?php endforeach; ?>
       </tbody> 
    </table>
    <?php else:?>
        <!-- Warning Alert -->
<div class="alert alert-warning" role="alert">
  No se encontró ningún dato!
</div>
    <?php endif; ?>

		
		
                                </div>
                            </div>
                        </div>
                      
                        
                    </div>
                         
        </div>
              
        </div>
    </div>

  <?php include('../../backend/modal/modacerrar.php'); ?>
  <?php include('../../backend/modal/newhistormedic.php'); ?>

     <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
   <script src="../../backend/js/jquery-3.3.1.slim.min.js"></script>
   <script src="../../backend/js/popper.min.js"></script>
   <script src="../../backend/js/bootstrap.min.js"></script>
   <script src="../../backend/js/jquery-3.3.1.min.js"></script>
   <script type="text/javascript" src="../../backend/js/sidebarCollapse.js"></script>

   <!-- Data Tables -->
    <script type="text/javascript" src="../../backend/js/datatable.js"></script>
    <script type="text/javascript" src="../../backend/js/datatablebuttons.js"></script>
    <script type="text/javascript" src="../../backend/js/jszip.js"></script>
    <script type="text/javascript" src="../../backend/js/pdfmake.js"></script>
    <script type="text/javascript" src="../../backend/js/vfs_fonts.js"></script>
    <script type="text/javascript" src="../../backend/js/buttonshtml5.js"></script>
    <script type="text/javascript" src="../../backend/js/buttonsprint.js"></script>
    <script type="text/javascript" src="../../backend/js/example.js"></script>
    <script type="text/javascript" src="../../backend/js/reenvio.js"></script>
    <script type="text/javascript" src="../../backend/js/signature_pad.js"></script>
        <script>
        var canvas = document.getElementById('signature-pad');
        var signaturePad = new SignaturePad(canvas);

        // Limpiar la firma
        document.getElementById('clear-button').addEventListener('click', function() {
            signaturePad.clear();
        });

        // Enviar la firma al formulario
        document.getElementById('signature-form').addEventListener('submit', function(event) {
            event.preventDefault();
            var firma = signaturePad.toDataURL();
            document.getElementById('firma').value = firma;

            // Enviar el formulario
            this.submit();
        });
    </script>


   <script src="../../backend/js/sweetalert.js"></script>

<?php


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $id=trim($_POST['txtidcitt']);
    $idmedic=trim($_POST['txtidmedic']);
    $idpat=trim($_POST['txtidpacien']);
    $diagn=trim($_POST['txtdiajn']);
    $exafisi=trim($_POST['txtfisic']);
    $trata=trim($_POST['txttrataa']);
    $recet=trim($_POST['txtrecet']);
    $firmaBase64  = trim($_POST['firma']);
    // Convertir la firma base64 a una imagen y guardarla en la base de datos
    $firma = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $firmaBase64));
    $stt =1;
    // Guardar la firma como un archivo en el servidor
    $firmaArchivo = uniqid() . '.png';
    file_put_contents($firmaArchivo, $firma);


    $stmt = $connect->prepare("INSERT INTO pacie_histo (id,idmedic,idpat ,diagn,exafisi,trata,recet,stt,firma) VALUES (:id, :idmedic,:idpat,:diagn,:exafisi,:trata,:recet,:stt,:firma)");
        
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':idmedic', $idmedic);
    $stmt->bindParam(':idpat', $idpat);
    $stmt->bindParam(':diagn', $diagn);
    $stmt->bindParam(':exafisi', $exafisi);
    $stmt->bindParam(':trata', $trata);
    $stmt->bindParam(':recet', $recet);
    $stmt->bindParam(':stt', $stt);
    $stmt->bindParam(':firma', $firmaArchivo);
    $stmt->execute();


    echo '<script type="text/javascript">
swal("Agregado!", "Agregado correctamente!", "success");
        </script>';
    exit();
    
}
?>


  </body>
  </html>




     <?php }else{ 
    header('Location: ../erro404.php');
 } ?>
 <?php ob_end_flush(); ?>  