<!-- EDIT -->
<div class="modal fade" id="edit_<?php echo  $f->id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
     <div class="modal-content">
        <div class="modal-header">
                <label class="control-label" style="text-align: center;"><strong><center>Mi perfil</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
              <div class="row">
                       <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Nombres y apellidos</label>
            <input type="text"  value="<?php echo  $f->nombre; ?>" class="form-control"  name="nomusr" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $f->id; ?>" name="txtidusrrr">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>
		     
	
    <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Nombre de usuario</label>
           <input type="text"  value="<?php echo  $f->usuario  ; ?>"  class="form-control"  name="usursecr" placeholder="ejmp: 998987654">
           
            <small id="emailHelp2" class="form-text text-muted"></small>
        </div>
    </div>


        <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Correo</label>
           <input type="text"  value="<?php echo  $f->correo  ; ?>"  class="form-control"  name="corrsecr" placeholder="ejmp: 998987654">
           
            <small id="emailHelp2" class="form-text text-muted"></small>
        </div>
    </div>
	
	
	

    
              </div>

                              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stupdperfseccr'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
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
