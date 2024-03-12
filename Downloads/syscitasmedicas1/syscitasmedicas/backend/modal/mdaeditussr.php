<!-- EDIT -->
<div class="modal fade" id="edit_<?php echo  $g->id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
     <div class="modal-content">
        <div class="modal-header">
                <label class="control-label" style="text-align: center;"><strong><center>Actualizar usuarios</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
              <div class="row">
                       <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Nombre</label><span class="badge badge-danger">*</span>
            <input type="text"  value="<?php echo  $g->nombre; ?>" class="form-control" id="nomusr" name="nomusr" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $g->id; ?>" name="txtidusrrr">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

           <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Usuario</label><span class="badge badge-danger">*</span>
            <input type="text" value="<?php echo  $g->usuario; ?>" required  class="form-control" id="usrusuri" name="usrusuri" placeholder="ejmp: admin01">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

               <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Correo</label><span class="badge badge-danger">*</span>
            <input type="email" value="<?php echo  $g->correo; ?>" required class="form-control" id="nomcorr" name="nomcorr" placeholder="ejmp: admin01@gmail.com">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div> 


                        <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Roles</label><span class="badge badge-danger">*</span>
           
            <select class="form-control"  required name="namroll">
                <option value="<?php echo  $g->rol; ?>"><?php echo  $g->nomrol; ?></option>
                <option>----------------SELECCIONE----------------</option>
                            <?php
            $stmt = $connect->prepare("SELECT * FROM rol where estado='1' ");
            $stmt->execute();
            while($row=$stmt->fetch(PDO::FETCH_ASSOC))
                {
                    extract($row);
                    ?>
            <option value="<?php echo $idrol; ?>"><?php echo $nomrol; ?></option>
                    <?php
                }
        ?>
            ?>
            </select>
            <small id="emailHelp2" class="form-text text-muted"></small>
        </div>
    </div> 





              </div>

                              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stupdusrrr'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>  
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>
<!--------------------- psd ------------------------->
<!--------------------- close ------------------------->


<div class="modal fade" id="close_<?php echo  $g->id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <div class="container-fluid">
                <div class="col-sm-12" style="text-align: center;">
                    <img src="../../backend/img/advertencia.png">
                    <br><br>
                     <label  class="control-label"><strong><center>Desactivar?</center></strong></label>
                       <p>Esá seguro de desactivar?</p>        
                </div>
        <form enctype="multipart/form-data" method="POST"  autocomplete="off">
                   <input type="hidden" value="<?php echo  $g->id; ?>" name="txtid">     
                <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">No, cancelar</button>
                 <button class="btn btn-dark" name='stupddesac'>Si, desactivar</button>
            </div>
        </form>
    </div>
        </div> 
        </div>
    </div>
</div>


<!--------------------- DONE ------------------------->


<div class="modal fade" id="done_<?php echo  $g->id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body">
                <div class="container-fluid">
                <div class="col-sm-12" style="text-align: center;">
                    <img src="../../backend/img/advertencia.png">
                    <br><br>
                     <label  class="control-label"><strong><center>Activar?</center></strong></label>
                       <p>Esá seguro de activar?</p>        
                </div>
        <form enctype="multipart/form-data" method="POST"  autocomplete="off">
                   <input type="hidden" value="<?php echo  $g->id; ?>" name="txtid">     
                <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">No, cancelar</button>
                 <button class="btn btn-dark" name='stupdact'>Si, activar</button>
            </div>
        </form>
    </div>
        </div> 
        </div>
    </div>
</div>


<!-- ---------------------------------------------perfil --------------------->


<!--------------------------------------------------- info---------------------------------- -->


<!------------------------------------------------ actualizar paword ------------------------------------------->
<div class="modal fade" id="psd_<?php echo  $g->id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
     <div class="modal-content">
        <div class="modal-header">
                <label class="control-label" style="text-align: center;"><strong><center>Actualizar contraseña</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
              <div class="row">

                <div class="col-md-12 col-lg-12">
        <div class="form-group">
            <label for="email2">Nueva contraseña</label><span class="badge badge-danger">*</span>
            <input type="password"  required class="form-control" id="clausrr"  name="clausrr">
            <input type="hidden" value="<?php echo  $g->id; ?>" name="txtid"> 
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-email" class="badge badge-danger"></span>
        </div>
    </div>
              </div>

                              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stupdusrrrpsd'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>  
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>
<!------------------------------------------------ actualizar foto ------------------------------------------->
