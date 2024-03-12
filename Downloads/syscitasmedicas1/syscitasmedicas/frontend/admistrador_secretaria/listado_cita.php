<?php
ob_start();
     session_start();
	     if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 2){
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
                    <a href="../admistrador_secretaria/escritorio.php" class="dashboard"><i class="material-icons">dashboard</i><span>Panel</span></a>
                </li>




               
               
                <li class="dropdown active">
                    <a href="#homeSubmenu1" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                         <i class="material-icons">history_edu</i><span>Historial</span></a>
                    <ul class="collapse list-unstyled menu" id="homeSubmenu1">
                        <li>
                            <a href="cita.php">Citas</a>
                        </li>
                        <li class="active">
                            <a href="listado_cita.php">Listado citas</a>
                        </li>

                        <li>
                            <a href="paciente.php">Pacientes </a>
                        </li>
                        
                        
                    </ul>
                </li>


                <li class="dropdown">
                    <a href="#pageSubmenu2" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                         <i class="material-icons">topic</i><span>Reportes</span></a>
                    <ul class="collapse list-unstyled menu" id="pageSubmenu2">
                        <li>
                            <a href="rango.php">Rango fecha</a>
                        </li>
                        
                    </ul>
                </li>


                <li class="dropdown">
                    <a href="#pageSubmenu3" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                         <i class="material-icons">engineering</i>
                    
                         
                         <span>Mantenimiento</span></a>
                    <ul class="collapse list-unstyled menu" id="pageSubmenu3">
                        <li>
                            <a href="consultorios.php">Consultorios</a>
                        </li>

                        <li class="">
                            <a href="medicos.php">Medicos</a>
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
               
                         <div class="row ">
                        <div class="col-lg-12 col-md-12">
                            <div class="card" style="min-height: 485px">
                                <div class="card-header card-header-text">
                                    <h4 class="card-title">Listado de citas</h4>
                                    <p class="category">Nuevas citas recientes añadidos</p>
                                    <a href="../pdf/pdf_cita.php" class="btn btn-danger text-white"><i class='material-icons' data-toggle='tooltip' title='crear'>picture_as_pdf</i>Reporte citas</a>
                                </div>
                                <div class="card-content table-responsive">
                                  <?php
                
 $sentencia = $connect->prepare("SELECT events.stu,events.id, events.title,events.color,paciente.idpat,paciente.nompa,paciente.numpat,
 medicos.idmedic, medicos.nommedic, medicos.nummedc, consultorio.idconsul, consultorio.nomconsul,events.estado,events.ourtim,
 events.tiemp,events.cost,events.indic,events.start FROM events INNER JOIN paciente on events.idpat=paciente.idpat 
 INNER JOIN medicos on  events.idmedic=medicos.idmedic INNER JOIN consultorio on events.idconsul=consultorio.idconsul 
 ORDER BY events.id DESC;");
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
             <th>Estado</th>

         </tr>  
       </thead>
       <tbody>
           <?php foreach($data as $g):?>
            <tr>
                <td>
              
                    
<?php    if($g->stu =='0')  { ?>
<a class="btn btn-success text-white" href="../historial/ticket.php?id=<?php echo  $g->id; ?>"><i class='material-icons' data-toggle='tooltip' title='print'>print</i></a>
<?php  }   else {?> 
<a class="btn btn-danger text-white" data-toggle="modal" href="#close_<?php echo  $g->id; ?>"><i class='material-icons' data-toggle='tooltip' title='cancel'>cancel</i></a>
<a class="btn btn-warning text-white" data-toggle="modal" href="#edit_<?php echo  $g->id; ?>"><i class='material-icons' data-toggle='tooltip' title='edit_note'>edit_note</i></a>
<a class="btn btn-primary text-white" data-toggle="modal" href="#info_<?php echo  $g->id; ?>"><i class='material-icons' data-toggle='tooltip' title='info'>info</i></a>
<a class="btn btn-success text-white" href="../historial/ticket.php?id=<?php echo  $g->id; ?>"><i class='material-icons' data-toggle='tooltip' title='print'>print</i></a>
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
                <td><?php echo  $g->nomconsul; ?> </td>
                <td><?php echo  $g->nompa; ?> </td>
                <td>
                    <?php    if($g->estado =='2')  { ?> 

    <span class="badge badge-success">Atendida</span>
               <?php  }   else {?> 
    <span class="badge badge-danger">pendiente</span>
     <?php  } ?>
                </td>
        
               

            </tr>
        <?php 
include '../../backend/modal/mdaeditcitt.php'; 
   ?>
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
     <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
   <script src="../../backend/js/jquery-3.3.1.slim.min.js"></script>
   <script src="../../backend/js/popper.min.js"></script>
   <script src="../../backend/js/bootstrap.min.js"></script>
   <script src="../../backend/js/jquery-3.3.1.min.js"></script>
   <script type="text/javascript" src="../../backend/js/sidebarCollapse.js"></script>

   <script src="../../backend/js/sweetalert.js"></script>

   <script type="text/javascript" src="../../backend/js/pormcit.js"></script>
    <script src="../../backend/js/brd.js"></script>


          <!-- Data Tables -->
    <script type="text/javascript" src="../../backend/js/datatable.js"></script>
    <script type="text/javascript" src="../../backend/js/datatablebuttons.js"></script>
    <script type="text/javascript" src="../../backend/js/jszip.js"></script>
    <script type="text/javascript" src="../../backend/js/pdfmake.js"></script>
    <script type="text/javascript" src="../../backend/js/vfs_fonts.js"></script>
    <script type="text/javascript" src="../../backend/js/buttonshtml5.js"></script>
    <script type="text/javascript" src="../../backend/js/buttonsprint.js"></script>
    <script type="text/javascript" src="../../backend/js/example.js"></script>

        <?php
    include_once '../../backend/php/st_updcittta1.php'
?>
    <?php
    include_once '../../backend/php/st_descittta1.php'
?>


  </body>
  </html>




     <?php }else{ 
    header('Location: ../erro404.php');
 } ?>
 <?php ob_end_flush(); ?>  