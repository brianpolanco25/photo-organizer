<?php
ob_start();
     session_start();
	 	     if(!isset($_SESSION['rol']) || $_SESSION['rol'] != 1){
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
                    <a href="../administrador/escritorio.php" class="dashboard"><i class="material-icons">dashboard</i><span>Panel</span></a>
                </li>

               
                <li class="dropdown active">
                    <a href="#homeSubmenu1" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                         <i class="material-icons">history_edu</i><span>Historial</span></a>
                    <ul class="collapse list-unstyled menu" id="homeSubmenu1">
                        <li>
                            <a href="../historial/cita.php">Citas</a>
                        </li>
                        <li>
                            <a href="../historial/listado.php">Listado citas</a>
                        </li>
                        <li class="">
                            <a href="../historial/paciente.php">Pacientes</a>
                        </li>
                        <li class="">
                            <a href="../historial/triaje.php">Triaje</a>
                        </li>
                        <li class="active">
                            <a href="../historial/medicamento.php">Medicamentos</a>
                        </li>
                        <li>
                            <a href="../historial/venta.php">Ventas</a>
                        </li>
                    </ul>
                </li>
                
                <li class="dropdown">
                    <a href="#pageSubmenu2" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                         <i class="material-icons">topic</i><span>Reportes</span></a>
                    <ul class="collapse list-unstyled menu" id="pageSubmenu2">
                        <li>
                            <a href="../reportes/rango.php">Rango fecha</a>
                        </li>
                        
                    </ul>
                </li>
                    
                     <li class="dropdown">
                    <a href="#pageSubmenu3" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                         <i class="material-icons">engineering</i>
                    
                         
                         <span>Mantenimiento</span></a>
                    <ul class="collapse list-unstyled menu" id="pageSubmenu3">
                        <li>
                            <a href="../mantenimiento/consultorios.php">Consultorios</a>
                        </li>
                        <li class="">
                            <a href="../mantenimiento/medicos.php">Medicos</a>
                        </li>
                        
                    </ul>
                </li>
                      <li class="dropdown">
                    <a href="#pageSubmenu4" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                         <i class="material-icons">privacy_tip</i><span>Acceso</span></a>
                    <ul class="collapse list-unstyled menu" id="pageSubmenu4">
                        <li>
                            <a href="../acceso/usuarios.php">Usuarios</a>
                        </li>
                        
                    </ul>
                </li>
                    
                    <li class="dropdown">
                    <a href="#pageSubmenu5" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                         <i class="material-icons">settings</i><span>Configuracion</span></a>
                    <ul class="collapse list-unstyled menu" id="pageSubmenu5">
                        <li>
                            <a href="../configuracion/perfil.php">Mi perfil</a>
                        </li>
                        <li>
                            <a href="../configuracion/ajustes.php">Ajustes</a>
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
                 <div class="row">
      <div class="col-lg-12 col-md-12">
        <div class="card" style="min-height: 485px">
          <div class="card-header card-header-text">
            <h4 class="card-title">Medicamentos reciente</h4>
            <p class="category">Nuevos medicamentos recientes añadidos</p>

            <a data-toggle="modal" href="#newmedic" class="btn btn-danger text-white"><i class='material-icons' data-toggle='tooltip' title='crear'>add</i>Nuevo medicamento</a>


            <a  href="../historial/nueva_categoria.php" class="btn btn-danger text-white"><i class='material-icons' data-toggle='tooltip' title='crear'>add</i>Nueva categoria</a>

            <a href="../pdf/pdf_medicine.php" class="btn btn-danger text-white"><i class='material-icons' data-toggle='tooltip' title='crear'>picture_as_pdf</i>Reporte medicamento</a>
            </div> 

            <div class="card-content table-responsive">
                <?php
                
 $sentencia = $connect->prepare("SELECT medicamento.idmedicam, medicamento.codmedi, medicamento.nommedic, cate_medica.idcatmedia, cate_medica.nomedicam, medicamento.stock, medicamento.prec, medicamento.feexpira, medicamento.estado FROM medicamento INNER JOIN cate_medica ON medicamento.idcatmedia = cate_medica.idcatmedia ORDER BY medicamento.idmedicam DESC;");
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
             <th>Medicamento</th>
             <th>Categoria</th>
             <th>Vencimiento</th>
             <th>Stock</th>
             <th>Precio</th>
             <th>Estado</th>
             
         </tr>  
       </thead>
       <tbody>
           <?php foreach($data as $g):?>
            <tr>
               <td>
                                   <?php    if($g->estado =='1')  { ?>
                <a class="btn btn-danger text-white" data-toggle="modal" href="#close_<?php echo  $g->idmedicam; ?>"><i class='material-icons' data-toggle='tooltip' title='cancel'>cancel</i></a>
                <a class="btn btn-warning text-white" data-toggle="modal" href="#edit_<?php echo  $g->idmedicam; ?>"><i class='material-icons' data-toggle='tooltip' title='edit_note'>edit_note</i></a>

                <a class="btn btn-info text-white" data-toggle="modal" href="#info_<?php echo  $g->idmedicam; ?>"><i class='material-icons' data-toggle='tooltip' title='description'>description</i></a>

                


                        <?php  }   else {?> 
                <a class="btn btn-success text-white" data-toggle="modal" href="#done_<?php echo  $g->idmedicam; ?>"><i class='material-icons' data-toggle='tooltip' title='done'>done</i></a>
                            <?php  } ?>
               </td>
                <td><?php echo  $g->nommedic; ?></td>
                <td><?php echo  $g->nomedicam; ?></td>
                <td>
                   
                  <?php 
                $fechaLimite = $g->feexpira;
                $fechaActual = date('Y-m-d');
                $diasRestan=floor((strtotime($fechaLimite)- strtotime($fechaActual)) / (60*60*24)); 
                if ($diasRestan < 0) {
                    // code...
                    echo"<span class='badge badge-danger'>se vencio el producto</span>" ;
                }elseif($diasRestan == 10){
                    echo"<span class='badge badge-danger'>faltan pocos dias para vencer</span>" ;
                }else{
                    
                    echo"<span class='badge badge-success'>$diasRestan</span> dias restantes" ;
                    }
                 ?>      
                </td>
                <td>
                   
                 <?php 
$stockLimite = $g->stock;
if ($stockLimite < 10) {
    // code...
    echo"<span class='badge badge-warning'>producto con poco stock</span>" ;
}else{
    echo"<span class='badge badge-success'>$stockLimite</span>" ;
}
                     ?>       
                </td>
                <td><?php echo  $g->prec; ?></td>
                <td><?php    if($g->estado =='1')  { ?> 

    <span class="badge badge-success">Activo</span>
               <?php  }   else {?> 
    <span class="badge badge-danger">Desactivado</span>
     <?php  } ?></td>
            </tr>
           <?php include '../../backend/modal/mdaeditmedicame.php';  ?>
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
  <?php include('../../backend/modal/modanewmedicc.php'); ?>
  
     <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
   <script src="../../backend/js/jquery-3.3.1.slim.min.js"></script>
   <script src="../../backend/js/popper.min.js"></script>
   <script src="../../backend/js/bootstrap.min.js"></script>
   <script src="../../backend/js/jquery-3.3.1.min.js"></script>
   <script type="text/javascript" src="../../backend/js/sidebarCollapse.js"></script>
   <script type="text/javascript" src="../../backend/js/val-patiform.js"></script>


       <!-- Data Tables -->
    <script type="text/javascript" src="../../backend/js/datatable.js"></script>
    <script type="text/javascript" src="../../backend/js/datatablebuttons.js"></script>
    <script type="text/javascript" src="../../backend/js/jszip.js"></script>
    <script type="text/javascript" src="../../backend/js/pdfmake.js"></script>
    <script type="text/javascript" src="../../backend/js/vfs_fonts.js"></script>
    <script type="text/javascript" src="../../backend/js/buttonshtml5.js"></script>
    <script type="text/javascript" src="../../backend/js/buttonsprint.js"></script>
    <script type="text/javascript" src="../../backend/js/example.js"></script>
    <script src="../../backend/js/sweetalert.js"></script>
<?php
    include_once '../../backend/php/st_addmedicame.php'
?>
<?php
    include_once '../../backend/php/st_updmedicame.php'
?>
<?php
    include_once '../../backend/php/st_upddesmedicame.php'
?>
<?php
    include_once '../../backend/php/st_updactmedicame.php'
?>
  </body>
  </html>




     <?php }else{ 
    header('Location: ../erro404.php');
 } ?>
 <?php ob_end_flush(); ?>  