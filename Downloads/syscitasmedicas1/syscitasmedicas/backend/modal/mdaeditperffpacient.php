<!-- EDIT -->
<div class="modal fade" id="edit_<?php echo  $f->idpat; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
                       <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Nombres y apellidos</label>
            <input type="text"  value="<?php echo  $f->nompa; ?>" class="form-control"  name="nompatt" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $f->idpat; ?>" name="txtidusrrr">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>
		        <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Numero de documento</label>
            <input type="text"  value="<?php echo  $f->numpat  ; ?>"   maxlength="14" onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;"  class="form-control"   name="numpat" placeholder="ejmp: 77789878">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-number" class="badge badge-danger"></span>
        </div>
    </div>
	
		    <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Telefono</label>
            <input type="text"  value="<?php echo  $f->telepat  ; ?>"  maxlength="14" onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;"  class="form-control"  name="telepat" placeholder="ejmp: 998987654">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-fono" class="badge badge-danger"></span>
        </div>
    </div>
	
	
	            <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Genero</label>
           
            <select class="form-control"   name="jenepat">
			<option value="<?php echo  $f->sexpat  ; ?>"><?php echo  $f->sexpat  ; ?></option>
			<option>----SELECCIONE----</option>
                <option value="masculino">Masculino</option>
                <option value="femenino">Femenino</option>
            </select>
            <small id="emailHelp2" class="form-text text-muted"></small>
        </div>
    </div>
	
	                
	
			            <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Nacimiento</label>
           <input type="date"  value="<?php echo  $f->nacipat  ; ?>"  class="form-control"  name="nacipat" placeholder="ejmp: 998987654">
           
            <small id="emailHelp2" class="form-text text-muted"></small>
        </div>
    </div>


                            <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Direccion</label>
           <input type="text"  value="<?php echo  $f->direcpat  ; ?>"  class="form-control"  name="direcpat" placeholder="ejmp: 998987654">
           
            <small id="emailHelp2" class="form-text text-muted"></small>
        </div>
    </div>
	
	
	

    
              </div>

                              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stupdperfpatient'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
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
