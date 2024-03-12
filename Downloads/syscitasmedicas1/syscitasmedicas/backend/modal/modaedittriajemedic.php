<!-- EDIT -->
<div class="modal fade" id="triajeee_<?php echo  $g->id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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


                 <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Presion Arterial</label>
            <input  type="text" value="<?php echo  $g->preart; ?>" required  class="form-control"  name="presart" placeholder="ejmp: presion">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


                         <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Temperatura (C°)</label>
            <input  type="text" required value="<?php echo  $g->tempp; ?>"  class="form-control"  name="tempt" placeholder="ejmp: temperatura">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


                             <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Frecuencia Cardiaca (x Minuto)</label>
            <input type="text" required  class="form-control"  name="freccard" placeholder="ejmp: frecuencia">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


                                 <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Peso (Kg)</label>
            <input  type="text" required  class="form-control"  name="pesok" placeholder="ejmp: peso">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


                                     <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Talla</label>
            <input  type="text" required  class="form-control"  name="tall" placeholder="ejmp: talla">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

                                     <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Estado</label>
            <input  type="text" required  class="form-control"  name="estaaa" placeholder="ejmp: estado">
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
