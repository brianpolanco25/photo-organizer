<!-- EDIT -->
<div class="modal fade" id="edit_<?php echo  $g->idparc; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
     <div class="modal-content">
        <div class="modal-header">
                <label class="control-label" style="text-align: center;"><strong><center>Actualizar archivo</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
              <div class="row">

       <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Titulo</label><span class="badge badge-danger">*</span>
            <input value="<?php echo  $g->tituu; ?>" type="text" required  class="form-control"  name="titarc" placeholder="ejmp: Titulo">
			<input value="<?php echo  $g->idparc; ?>" type="hidden" required  class="form-control"  name="txtidarch" placeholder="ejmp: Titulo">
			
				
			
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

    <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Descripcion</label>
            <textarea value="<?php echo  $g->descrip; ?>" class="form-control" id="descconsul" name="descconsul"><?php echo  $g->descrip; ?></textarea>
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-discrp" class="badge badge-danger"></span>
        </div>
    </div>
	
	
	       <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Archivo (<?php echo  $g->foto; ?>)</label><span class="badge badge-danger">*</span>
            <input value="<?php echo  $g->foto; ?>" type="file" required accept=".pdf" class="form-control"  name="foto">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>



              </div>

                              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stupdarchivvvmedic'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>  
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>
<!--------------------- psd ------------------------->
<!--------------------- close ------------------------->
