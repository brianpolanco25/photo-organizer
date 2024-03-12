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
            <div class="sidebar-header">
                <h3><img src="../../backend/img/logo.png" class="img-fluid"/><span>ESTHETIC HOME & SPA</span></h3>
            </div>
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
                        <li class="active">
                            <a href="../historial/paciente.php">Pacientes</a>
                        </li>
                        <li>
                            <a href="../historial/triaje.php">Triaje</a>
                        </li>
                        <li>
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
		                          <nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="../administrador/escritorio.php">Panel administrativo</a></li>
    <li class="breadcrumb-item"><a href="../historial/paciente.php">Pacientes</a></li>
    <li class="breadcrumb-item active" aria-current="page">Triaje</li>

  </ol>
</nav>
                 <div class="row">
      <div class="col-lg-12 col-md-12">
        <div class="card" style="min-height: 485px">
          <div class="card-header card-header-text">
            <h4 class="card-title">Pacientes triaje</h4>
            <p class="category">Nuevos pacientes recientes añadidos</p>
                           <div class="alert alert-warning">
  <strong>Estimado usuario!</strong> Esta información solo puede ser modificada por un (MEDICO).
</div>
            </div> 

            <div class="card-content table-responsive">
              <?php
 require '../../backend/bd/ctconex.php'; 
 $id = $_GET['id'];
 $sentencia = $connect->prepare("SELECT paciente.idpat, paciente.nacipat,paciente.nompa,paciente.numpat, 
 pacie_tria.preart,pacie_tria.tempp,pacie_tria.frecc,pacie_tria.pess,pacie_tria.tall,
 pacie_tria.estadd,pacie_tria.fere, medicos.idmedic, medicos.nommedic FROM pacie_tria 
 INNER JOIN paciente ON pacie_tria.idpat = paciente.idpat 
 INNER JOIN medicos ON pacie_tria.idmedic = medicos.idmedic
 WHERE paciente.idpat= '$id';");
 $sentencia->execute();

$data =  array();
if($sentencia){
  while($r = $sentencia->fetchObject()){
    $data[] = $r;
  }
}
   ?>
   <?php if(count($data)>0):?>  
     <?php foreach($data as $f):?>
     <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
		<div class="row">
			           <div class="col-md-4 col-lg-4">
                            <div class="form-group">
<label for="email">Nombre del paciente</label>
 <input type="text" readonly value="<?php echo  $f->nompa  ; ?>" class="form-control">   
</div> 
                      </div>
					  
					  <div class="col-md-4 col-lg-4">
                            <div class="form-group">
<label for="email">Numero de documento</label>
 <input type="text" readonly value="<?php echo  $f->numpat  ; ?>" class="form-control">   
</div> 
                      </div>
					  
					  <div class="col-md-4 col-lg-4">
                            <div class="form-group">
<label for="email">Edad</label>
 <?php
// Fecha de cumpleaños almacenada en la base de datos
$fechaNacimiento = $f->nacipat;

// Crear un objeto DateTime con la fecha de nacimiento
$fechaNacimiento = new DateTime($fechaNacimiento);

// Obtener la fecha actual
$fechaActual = new DateTime();

// Calcular la diferencia de años
$edad = $fechaNacimiento->diff($fechaActual)->y;
 
?> 
<input type="text" readonly value="<?php echo  $edad; ?> años " class="form-control"> 
</div> 
                      </div>
					  
					  <div class="col-md-4 col-lg-4">
                            <div class="form-group">
<label for="email">Nombre del medico</label>
 <input type="text" readonly value="<?php echo  $f->nommedic  ; ?>" class="form-control">   
</div> 
                      </div>
					  
					  <div class="col-md-4 col-lg-4">
                            <div class="form-group">
<label for="email">Presion arterial</label>
 <input type="text" readonly value="<?php echo  $f->preart  ; ?>" class="form-control">   
</div> 
                      </div>
					  
					  <div class="col-md-4 col-lg-4">
                            <div class="form-group">
<label for="email">Frecuencia Respiratoria (x Minuto)</label>
 <input type="text" readonly value="<?php echo  $f->frecc  ; ?>" class="form-control">   
</div> 
                      </div>
					  
					  <div class="col-md-4 col-lg-4">
                            <div class="form-group">
<label for="email">Peso (Kg)</label>
 <input type="text" readonly value="<?php echo  $f->pess  ; ?>" class="form-control">   
</div> 
                      </div>
					  
					  
					  <div class="col-md-4 col-lg-4">
                            <div class="form-group">
<label for="email">Talla</label>
 <input type="text" readonly value="<?php echo  $f->tall  ; ?>" class="form-control">   
</div> 
                      </div>
					  
					  <div class="col-md-4 col-lg-4">
                            <div class="form-group">
<label for="email">Estado</label>
 <input type="text" readonly value="<?php echo  $f->estadd  ; ?>" class="form-control">   
</div> 
                      </div>
					  
					  
					  
		</div>
	 </form>
            
    <?php endforeach; ?>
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
	<script type="text/javascript" src="../../backend/js/reenvio.js"></script>

  </body>
  </html>




     <?php }else{ 
    header('Location: ../erro404.php');
 } ?>
 <?php ob_end_flush(); ?>  