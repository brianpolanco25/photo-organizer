<!-- NUEVO -->
<div class="modal fade" id="newmedic" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                 <label class="control-label" style="text-align: center;"><strong><center>Nuevo medicamento</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>

    
            <div class="modal-body">
                <div class="alert alert-warning">
  <strong>Estimado usuario!</strong> Los campos remarcados con <span class="text-danger">*</span> son necesarios.
</div>
                <div class="container-fluid">
                    <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
 <div class="row">
    
       <div class="col-md-6 col-lg-4">
        <?php 
$permitted_chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
function generate_string($input, $strength = 16) {
    $input_length = strlen($input);
    $random_string = '';
    for($i = 0; $i < $strength; $i++) {
        $random_character = $input[mt_rand(0, $input_length - 1)];
        $random_string .= $random_character;
    }
    return $random_string;
}
?>
        <div class="form-group">
            <label for="email2">Código del medicamento</label><span class="badge badge-danger">*</span>
            <input type="text"  maxlength="14" value="<?php echo  generate_string($permitted_chars, 14); ?>" class="form-control" id="" name="txtcodemed" placeholder="ejmp: pastillas">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div> 

          <div class="col-md-4 col-lg-4">
   <div class="form-group">
    <label for="email">Nombre del medicamento<span class="badge badge-danger">*</span></label>
    <input type="text"  class="form-control"  name="txtnommed" required placeholder="Nombre del medicamento">
   
</div>   
  </div>


            <div class="col-md-4 col-lg-4">
   <div class="form-group">
    <label for="email">Stock del medicamento<span class="badge badge-danger">*</span></label>
    <input type="text" maxlength="3" onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;" class="form-control"  name="txtstomedi" required>
   
</div>   
  </div>

              <div class="col-md-4 col-lg-4">
   <div class="form-group">
    <label for="email">Precio del medicamento<span class="badge badge-danger">*</span></label>
    <input type="text"  onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;" class="form-control"  name="txtpremedi" required>
   
</div>   
  </div>

                <div class="col-md-4 col-lg-4">
   <div class="form-group">
    <label for="email">Fecha de expiracion<span class="badge badge-danger">*</span></label>
    <input type="date"  class="form-control"  name="txtfemedi" required>
   
</div>   
  </div> 


        <div class="col-md-4 col-lg-4">
   <div class="form-group">
    <label for="email">Categoria del medicamento<span class="badge badge-danger">*</span></label>
    <select class="form-control" required name="txtcatmedi">
          <option value="">-------Seleccione-------</option>  
            <?php
           require '../../backend/bd/ctconex.php';
            $stmt = $connect->prepare("SELECT * FROM cate_medica where estado='1'");
            $stmt->execute();
            while($row=$stmt->fetch(PDO::FETCH_ASSOC))
                {
                    extract($row);
                    ?>
            <option value="<?php echo $idcatmedia; ?>"><?php echo $nomedicam; ?></option>
                    <?php
                }
        ?>
            ?>                              
    </select>
</div>   
  </div>

  

 </div>  

                      <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stadddmedicamen'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>                     
                    </form>

 
   
                </div>
            

        </div>

            

        </div>
    </div>
</div> 


