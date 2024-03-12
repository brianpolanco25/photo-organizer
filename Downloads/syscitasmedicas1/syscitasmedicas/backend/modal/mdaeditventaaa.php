<!-- EDIT -->
<!--------------------- psd ------------------------->
<!--------------------- close ------------------------->
<div class="modal fade" id="close_<?php echo  $g->idord; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
                     <label  class="control-label"><strong><center>Cancelar?</center></strong></label>
                       <p>Esá seguro de cancelar la venta?</p>        
                </div>
        <form enctype="multipart/form-data" method="POST"  autocomplete="off">
                   <input type="hidden" value="<?php echo  $g->idord; ?>" name="txtidvennt">     
                <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">No, cancelar</button>
                 <button class="btn btn-dark" name='stupddesac'>Si, cancelar</button>
            </div>
        </form>
    </div>
        </div> 
        </div>
    </div>
</div>
