<!-- EDIT -->
<div class="modal fade" id="historial_<?php echo  $g->id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
     <div class="modal-content">
        <div class="modal-header">
                <label class="control-label" style="text-align: center;"><strong><center>Historial del paciente</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
              <div class="row">
                       <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Paciente</label>
            <input type="text" readonly value="<?php echo  $g->nompa; ?>" class="form-control" name="" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $g->idpat; ?>" name="txtidpacien">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

                           <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Motivo de la cita</label>
            <input type="text" readonly value="<?php echo  $g->title; ?>" class="form-control" name="nomrrroll" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $g->id; ?>" name="txtidcitt">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

                               <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Medico</label>
            <input type="text" readonly value="<?php echo  $g->nommedic; ?>" class="form-control" name="nomrrroll" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $g->idmedic; ?>" name="txtidmedic">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


                                   <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Examen físico</label>
            <input type="text" required  class="form-control" name="txtfisic" placeholder="">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


                                       <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Diagnostico</label>
            <input type="text" required  class="form-control" name="txtdiajn" placeholder="">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

                                           <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Tratamiento</label>
            <input type="text" required  class="form-control" name="txttrataa" placeholder="">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


                                               <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Receta</label>
            <input type="text" required  class="form-control" name="txtrecet" placeholder="">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>



              </div>

                              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='staddistormedic'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>  
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>
<!--------------------- psd ------------------------->
<!--------------------- close ------------------------->





<!--------------------- DONE ------------------------->





<!-- ---------------------------------------------perfil --------------------->
<!--------------------------------------------------- info---------------------------------- -->
<!------------------------------------------------ actualizar paword ------------------------------------------->
<!------------------------------------------------ actualizar foto ------------------------------------------->
