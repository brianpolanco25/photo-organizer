<!-- EDIT -->
<div class="modal fade" id="edit_<?php echo  $g->idmedicam; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
     <div class="modal-content">
        <div class="modal-header">
                <label class="control-label" style="text-align: center;"><strong><center>Actualizar medicamento</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
              <div class="row">
    <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Nombre del medicamento</label><span class="badge badge-danger">*</span>
            <input type="text" required value="<?php echo  $g->nommedic; ?>" class="form-control" id="" name="txtnommed" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $g->idmedicam; ?>" name="txtidmedicam">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

                <div class="col-md-4 col-lg-4">
   <div class="form-group">
    <label for="email">Stock del medicamento<span class="badge badge-danger">*</span></label>
    <input type="text" maxlength="3" value="<?php echo  $g->stock; ?>" onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;" class="form-control"  name="txtstomedi" required>
   
</div>   
  </div>


                <div class="col-md-4 col-lg-4">
   <div class="form-group">
    <label for="email">Precio del medicamento<span class="badge badge-danger">*</span></label>
    <input type="text" value="<?php echo  $g->prec; ?>" onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;" class="form-control"  name="txtpremedi" required>
   
</div>   
  </div>

                  <div class="col-md-4 col-lg-6">
   <div class="form-group">
    <label for="email">Fecha de expiracion<span class="badge badge-danger">*</span></label>
    <input type="date" value="<?php echo  $g->feexpira; ?>" class="form-control"  name="txtfemedi" required>
   
</div>   
  </div>

          <div class="col-md-4 col-lg-6">
   <div class="form-group">
    <label for="email">Categoria del medicamento<span class="badge badge-danger">*</span></label>
    <select class="form-control" required name="txtcatmedi">
        <option value="<?php echo  $g->idcatmedia; ?>"><?php echo  $g->nomedicam; ?></option>
          <option value="">-------Seleccione-------</option>  
            <?php
           
            $stmt = $connect->prepare("SELECT * FROM cate_medica where estado='1'");
            $stmt->execute();
            while($row=$stmt->fetch(PDO::FETCH_ASSOC))
                {
                    extract($row);
                    ?>
            <option value="<?php echo $idcatmedia; ?>"><?php echo $nomedicam; ?></option>
                    <?php
                }
        ?>
            ?>                              
    </select>
</div>   
  </div>






              </div>

                              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stupdconsult'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>  
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>
<!--------------------- psd ------------------------->
<!--------------------- close ------------------------->


<div class="modal fade" id="close_<?php echo  $g->idmedicam; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
                   <input type="hidden" value="<?php echo  $g->idmedicam; ?>" name="txtidmedicam">     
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


<div class="modal fade" id="done_<?php echo  $g->idmedicam; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
                   <input type="hidden" value="<?php echo  $g->idmedicam; ?>" name="txtidmedicam">     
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

<!-- info -->

<div class="modal fade" id="info_<?php echo  $g->idmedicam; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
     <div class="modal-content">
        <div class="modal-header">
                <label class="control-label" style="text-align: center;"><strong><center>Informacion del medicamento</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
              <div class="row">
    
    <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Código del medicamento</label>
            <input type="text" readonly value="<?php echo  $g->codmedi; ?>" class="form-control" id="" name="txtnommed" placeholder="ejmp: juar ramirez">
           
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

        <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Nombre del medicamento</label>
            <input type="text" readonly value="<?php echo  $g->nommedic; ?>" class="form-control" id="" name="txtnommed" placeholder="ejmp: juar ramirez">
           
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

                <div class="col-md-4 col-lg-4">
   <div class="form-group">
    <label for="email">Stock del medicamento</label>
    <input type="text" maxlength="3" value="<?php echo  $g->stock; ?>" onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;" class="form-control"  name="txtstomedi" readonly>
   
</div>   
  </div>


                <div class="col-md-4 col-lg-4">
   <div class="form-group">
    <label for="email">Precio del medicamento</label>
    <input type="text" value="<?php echo  $g->prec; ?>" onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;" class="form-control"  name="txtpremedi" readonly>
   
</div>   
  </div>

                  <div class="col-md-4 col-lg-4">
   <div class="form-group">
    <label for="email">Fecha de expiracion</label>
    <input type="date" value="<?php echo  $g->feexpira; ?>" class="form-control"  name="txtfemedi" readonly>
   
</div>   
  </div>

          <div class="col-md-4 col-lg-4">
   <div class="form-group">
    <label for="email">Categoria del medicamento</label>

    <input type="text" value="<?php echo  $g->nomedicam; ?>" class="form-control"  name="txtfemedi" readonly>

</div>   
  </div>

              </div>

                              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 
            </div>  
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>