<!-- EDIT -->

<!--------------------- info ------------------------->

<!--------------------- close ------------------------->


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
                     <label  class="control-label"><strong><center>Atender?</center></strong></label>
                       <p>Esá seguro que atendio el paciente?</p>        
                </div>
        <form enctype="multipart/form-data" method="POST"  autocomplete="off">
                   <input type="hidden" value="<?php echo  $g->id; ?>" name="txtid">     
                <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">No</button>
                 <button class="btn btn-dark" name='stupdatendpat'>Si, atender</button>
            </div>
        </form>
    </div>
        </div> 
        </div>
    </div>
</div>


<!--------------------- DONE ------------------------->
