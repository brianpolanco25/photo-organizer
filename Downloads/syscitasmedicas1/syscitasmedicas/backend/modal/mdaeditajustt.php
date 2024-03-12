<!-- EDIT -->
<div class="modal fade" id="editaju" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
     <div class="modal-content">
        <div class="modal-header">
                <label class="control-label" style="text-align: center;"><strong><center>Actualizar ajustes</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
              <div class="row">
                       <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">RUC de la empresa</label><span class="badge badge-danger">*</span>
            <input type="text" maxlength="14" onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;" value="<?php echo  $f->ruc; ?>" class="form-control" id="rucaju" name="rucaju" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $f->idperf; ?>" name="txtidaju">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

           <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Nombre de la empresa</label><span class="badge badge-danger">*</span>
            <input type="text" value="<?php echo  $f->nomper; ?>" required  class="form-control" id="nomemp" name="nomemp" placeholder="ejmp: admin01">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


                        <div class="col-md-4 col-lg-12">
                            <div class="form-group">
<label for="email">Direccion de la empresa</label><span class="text-danger">*</span>
 <input type="text" name="direempre" value="<?php echo  $f->drec  ; ?>" class="form-control">
   
</div> 
                      </div>


                      <div class="col-md-4 col-lg-6">
    <div class="form-group">
        <label for="email">Horario de apertura</label><span class="text-danger">*</span>
        <input type="text" name="ouraper" value="<?php echo  $f->apert  ; ?>" class="form-control">
   
    </div> 
</div>


<div class="col-md-4 col-lg-6">
    <div class="form-group">
        <label for="email">Horario de salida</label><span class="text-danger">*</span>
        <input type="text" name="ourcerrar" value="<?php echo  $f->cierr  ; ?>" class="form-control">
   
    </div> 
</div>

              </div>

        <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stupdajust'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>  
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>
