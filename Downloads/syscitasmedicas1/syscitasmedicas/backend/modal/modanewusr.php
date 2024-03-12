<!-- NUEVO -->
<div class="modal fade" id="newusr" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                 <label class="control-label" style="text-align: center;"><strong><center>Nuevos usuarios</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>

    
            <div class="modal-body">
                <div class="alert alert-warning">
  <strong>Estimado usuario!</strong> Los campos remarcados con <span class="text-danger">*</span> son necesarios.
</div>
                <div class="container-fluid">
                    <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
 <div class="row">
       <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Nombres</label><span class="badge badge-danger">*</span>
            <input type="text"  required class="form-control" id="nomusr" name="nomusr" placeholder="ejmp: administrador">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


           <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Usuario</label><span class="badge badge-danger">*</span>
            <input type="text" required  class="form-control" id="usrusuri" name="usrusuri" placeholder="ejmp: admin01">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


           <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Correo</label><span class="badge badge-danger">*</span>
            <input type="email"  required class="form-control" id="nomcorr" name="nomcorr" placeholder="ejmp: admin01@gmail.com">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div> 


               <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Clave</label><span class="badge badge-danger">*</span>
            <input type="password" required  class="form-control" id="clausr" name="clausr">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


                    <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Roles</label><span class="badge badge-danger">*</span>
           
            <select class="form-control"  required name="namroll">
                            <?php
            $stmt = $connect->prepare("SELECT * FROM rol where estado='1'");
            $stmt->execute();
            while($row=$stmt->fetch(PDO::FETCH_ASSOC))
                {
                    extract($row);
                    ?>
            <option value="<?php echo $idrol; ?>"><?php echo $nomrol; ?></option>
                    <?php
                }
        ?>
            ?>
            </select>
            <small id="emailHelp2" class="form-text text-muted"></small>
        </div>
    </div>  

  

 </div>  

                      <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stadddusr'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>                     
                    </form>

 
   
                </div>
            

        </div>

            

        </div>
    </div>
</div> 


