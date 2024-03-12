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
                        <li class="">
                            <a href="../historial/medicamento.php">Medicamentos</a>
                        </li>
                        <li class="active">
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
      
      <div class="col-lg-6 col-md-6">
        <div class="card" style="min-height: 485px">
          <div class="card-header card-header-text">
            <h4 class="card-title">Ventas reciente</h4>
            <p class="category">Nuevas ventas recientes añadidos</p>

            </div> 

            <div class="card-content table-responsive">
               <table class="table table-hover" id="example1">
                 <thead class="text-primary"> 
                        <tr>
                            <th>Articulo</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>  
                    <tbody>
                        <?php
      
      $grand_total = 0;
      $select_cart = $connect->prepare("SELECT cart.idv, cart.user_id, medicamento.idmedicam, medicamento.codmedi, medicamento.nommedic, medicamento.stock, medicamento.prec, medicamento.feexpira, cart.name, cart.price, cart.quantity FROM cart INNER JOIN medicamento ON cart.idmedicam = medicamento.idmedicam");
       $select_cart->execute();
      if($select_cart->rowCount() > 0){
         while($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)){ 
   ?>
                                          <td><?= $fetch_cart['nommedic']; ?></td>
                                          <td><?= $fetch_cart['prec']; ?></td>
                                          <td><?= $fetch_cart['stock']; ?></td>
                                          <td>
                                              <form action="" method="POST">
                  <div class="form-group">
                     <input type="hidden" name="prdt" value="<?= $fetch_cart['idv']; ?>">
                       <input type="number" name="p_qty" value="<?= $fetch_cart['quantity']; ?>" style="width:100px;" min="1" max="99" class="form-control" placeholder="Cantidad">
                     </div>
                <button type="submit" name="update_qty" class="btn btn-danger"> <i class='material-icons' data-toggle='tooltip' title='crear'>refresh</i></button>
               </form>
                                          </td>
                                          <td><span><?= $sub_total = ($fetch_cart['prec'] * $fetch_cart['quantity']); ?></span></td>
                                          <td>
                                          <a class="btn btn-danger" onclick="return confirm('Eliminar del carrito?');" href="../historial/eliminar_venta.php?id=<?= $fetch_cart['idv']; ?>"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i></a>    
                                          </td>
                    </tbody>
                    <?php
      $grand_total += $sub_total;
      }
   }else{
      echo '<p class="alert alert-warning">Tu carrito esta vació</p>';
   }
   ?>
               </table> 
            </div> 
        </div>   
      </div> 


      <div class="col-lg-6 col-md-6">
                            <div class="card" style="min-height: 485px">
                                <div class="card-header card-header-text">
                                    <h4 class="card-title">Articulo añadido recientemente</h4>
                                    <p class="category">Nuevo articulo añadido el dia de hoy</p>
                                    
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
                                              <th>Nombre</th>
                                              <th>Precio</th>
                                              
                                              
                                              <th>Stock</th>
                                              <th>Opcion</th>
                                          </tr> 
                                       </thead>

                                       <tbody>
                                        <?php foreach($data as $d):?>
                                           <tr>
                                               <td><?php echo  $d->nommedic; ?></td>
                                               <td><?php echo  $d->prec; ?></td>
                                                
                                               <?php 

if ($d->stock <= 0) {
  
    echo '<td><span class="badge badge-danger">stock vacio</span></td>';
}elseif ($d->stock <= 5) {
    echo '<td><span class="badge badge-warning">Está por acabarse</span></td>';
   
}else {
    echo '<td><span class="badge badge-success">' . $d->stock . '</span></td>';
}
                                                 ?>
                                                 <td>
   
    <form class="form-inline" method="post" action="">
    <input type="hidden" name="prdt" value="<?php echo $d->idmedicam; ?>">
    <input type="hidden" name="pdrus" value="<?php echo $_SESSION['id']; ?>">
    <input type="hidden" name="name" value="<?php echo $d->nommedic; ?>">
    <input type="hidden" name="prec" value="<?php echo $d->prec; ?>">
   
      <div class="form-group">
        <input type="number" name="p_qty" value="1" style="width:100px;" min="1" class="form-control" placeholder="Cantidad">
      </div>
      <?php 
      $mlo= $d->stock;
      if ($mlo > 0) {
          // code...
        echo '<button type="submit" name="add_to_cart" class="btn btn-success"> <i class="material-icons" data-toggle="tooltip" title="crear">shopping_cart</i></button>';
      }
       ?>
      
    </form> 

                                                 </td>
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


<div class="col-lg-12 col-md-12">
                            <div class="card" style="min-height: 485px">
                                <div class="card-header card-header-text">
                                    <h4 class="card-title">Ventas añadidas recientemente</h4>
                                    <p class="category">Finalizar venta añadida el dia de hoy</p>
                                    
                                </div>
                                <div class="card-content table-responsive">
                                                                      <div class="alert alert-warning">
  <strong>Estimado usuario!</strong> Los campos remarcados con <span class="text-danger">*</span> son necesarios.
  <br>
  <strong>Al registrar una venta en el apartado clientes debes añadir uno nuevo si es primera vez</strong>
</div>
<form enctype="multipart/form-data" method="POST"  autocomplete="off">
  <div class="row">
            <div class="col-md-4 col-lg-4">
   <div class="form-group">
    <label for="email">Nombre y apellido del cliente<span class="text-danger">*</span></label>
    <input type="hidden" name="pdrus" value="<?php echo $_SESSION['id']; ?>">
    <input type="hidden" value="<?php $d->stock ?>" name="st">
    <input type="hidden" value="<?php $d->idmedicam ?>" name="stpro">
    <input type="hidden" name="quantity" value="<?php $fetch_cart['quantity'] ?> ">
    <input type="text" name="cxtip"  class="form-control">
</div>   
  </div>  

    <div class="col-md-4 col-lg-4">
   <div class="form-group">
    <label for="email">Comprobante<span class="text-danger">*</span></label>
    <select class="form-control" required name="cxcom">
          <option value="">----------Seleccione------------</option>  
            <option value="Ticket">Ticket</option>                         
    </select>
</div>   
  </div>

  <div class="col-md-4 col-lg-4">
   <div class="form-group">
    <label for="email">Tipo de pago<span class="text-danger">*</span></label>
    <select class="form-control" required name="cxtcre">
          <option value="">----------Seleccione------------</option>  
            <option value="Tarjeta de debito y credito">Tarjeta de débito y crédito</option> 
            <option value="Efectivo">Efectivo</option>  
            <option value="Efectivo">Transferencia</option>                       
    </select>
</div>   
  </div>



  <div class="col-md-6 col-lg-12">
      <div class="form-group">
    <label for="email">Fecha<span class="text-danger">*</span></label>
    <input type="text"  id="fechaActual" class="form-control"   name="txtdate" required >
   
</div>
  </div>


  </div>

      <div class="row">
        <?php
    //require_once('../../backend/config/Conexion.php');
        $user_id = $_SESSION['id'];
      $cart_grand_total = 0;
      $select_cart_items = $connect->prepare("SELECT cart.idv, cart.user_id, medicamento.idmedicam, medicamento.codmedi, medicamento.nommedic, medicamento.stock, medicamento.prec, medicamento.feexpira, cart.name, cart.price, cart.quantity FROM cart INNER JOIN medicamento ON cart.idmedicam = medicamento.idmedicam WHERE user_id = ?");
      $select_cart_items->execute([$user_id]);
      if($select_cart_items->rowCount() > 0){
         while($fetch_cart_items = $select_cart_items->fetch(PDO::FETCH_ASSOC)){
            $cart_total_price = ($fetch_cart_items['prec'] * $fetch_cart_items['quantity']);
            $cart_grand_total += $cart_total_price;
   ?>
       <div class="col-md-12 col-lg-12">
   <div class="form-group">
    <label for="email">Mis medicamentos<span class="text-danger">*</span></label>
    
   <input type="hidden" value="<?= $fetch_cart_items['idmedicam']; ?>" name="product1[]">
   <input type="hidden" value="<?= $fetch_cart_items['quantity']; ?>" name="canti[]">
   <input type="hidden" value="<?= $fetch_cart_items['idv']; ?>" name="idcart">

   
    <input readonly class="form-control" type="text" value="<?= $fetch_cart_items['name']; ?> (<?= 'S/'.$fetch_cart_items['prec'].'/- x '. $fetch_cart_items['quantity']; ?>)" name="">
</div>   
  </div>

      <div class="row">
        <div class="col-md-12 col-lg-12">
        
            <h1 style="font-size:42px; color:#000000;"><strong>Precio Total :<?php echo number_format($cart_grand_total, 2); ?> </strong></h1>
                                                </div>
        
            <input type="hidden" value="<?php  echo $cart_grand_total ?>" name="txttotalll">
        </div>
  <?php
    }
   }else{
      echo '<p class="empty"><p class="alert alert-warning">Tu carrito esta vació</p></p>';

   }
   ?>

    </div>

  <div class="form-group">
        <div class="col-sm-12">
            <button name="order" type="submit" class="btn btn-success text-white <?= ($cart_grand_total > 1)?'':'disabled'; ?>">Guardar</button>                       
            <a class="btn btn-danger text-white" href="../venta/mostrar.php">Cancelar</a>
        </div>
    </div> 
</form>
                                      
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
    <script type="text/javascript" src="../../backend/js/fereee.js"></script>
    <script src="../../backend/js/sweetalert.js"></script>
       <?php
    include_once '../../backend/php/st_add_cart.php'
?>
  <?php
    include_once '../../backend/php/st_updcart.php'
?>
<?php
    include_once '../../backend/php/st_addcheck.php'
?>
  </body>
  </html>




     <?php }else{ 
    header('Location: ../erro404.php');
 } ?>
 <?php ob_end_flush(); ?>  