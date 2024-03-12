<!-- NUEVO -->
<div class="modal fade" id="newpatien" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                 <label class="control-label" style="text-align: center;"><strong><center>Nuevo paciente</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>

    
            <div class="modal-body">
                <div class="alert alert-warning">
  <strong>Estimado usuario!</strong> Los campos remarcados con <span class="text-danger">*</span> son necesarios.
</div>
                <div class="container-fluid">
                    <form enctype="multipart/form-data" method="POST" action="" autocomplete="off" >
 <div class="row">
       <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Nombres y apellidos</label><span class="badge badge-danger">*</span>
            <input type="text" required  class="form-control" id="nompati" name="nompati" placeholder="ejmp: juar ramirez">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>  

        <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Numero de documento</label><span class="badge badge-danger">*</span>
            <input type="text" required id="numpati" maxlength="14" onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;"  class="form-control"   name="numpati" placeholder="ejmp: 77789878">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-number" class="badge badge-danger"></span>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Telefono</label><span class="badge badge-danger">*</span>
            <input type="text" required id="telepati" maxlength="14" onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;"  class="form-control"  name="telepati" placeholder="ejmp: 998987654">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-fono" class="badge badge-danger"></span>
        </div>
    </div>



         <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Nacimiento</label><span class="badge badge-danger">*</span>
            <input type="date" required  class="form-control" id="nacipati" name="nacipati">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-naci" class="badge badge-danger"></span>
        </div>
    </div>


            <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Genero</label><span class="badge badge-danger">*</span>
           
            <select class="form-control"   name="jenepati" required>
                <option value="masculino">Masculino</option>
                <option value="femenino">Femenino</option>
            </select>
            <small id="emailHelp2" class="form-text text-muted"></small>
        </div>
    </div>


                <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Direccion</label><span class="badge badge-danger">*</span>
            <input type="text" id="direcpati" required class="form-control"  name="direcpati">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-direc" class="badge badge-danger"></span>
        </div>
    </div>   

 </div>  

                      <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stadddpatia'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>                     
                    </form>

 
   
                </div>
            

        </div>

            

        </div>
    </div>
</div> 


