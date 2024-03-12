<!-- NUEVO -->
<div class="modal fade" id="ModalAdd" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                 <label class="control-label" style="text-align: center;"><strong><center>Agendar cita</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>

    
            <div class="modal-body">
                <div class="alert alert-warning">
  <strong>Estimado usuario!</strong> Los campos remarcados con <span class="text-danger">*</span> son necesarios.
</div>
                <div class="container-fluid">
                    <form enctype="multipart/form-data" method="POST" action="" autocomplete="off" id="po88j">
 <div class="row">
       <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2"> Motivo de Cita </label><span class="badge badge-danger">*</span>
            <input type="text" required  class="form-control" id="" name="motvcit" placeholder="ejmp: Dolor de cabeza">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>  

         <div class="col-md-4 col-lg-4">
    <div class="form-group">
    <label for="email">Nombre del consultorio</label><span class="badge badge-danger">*</span>

 <select class="form-control" name="consulcit" required id="consul"> 
        <option>-------Seleccione-------</option>
 </select>
</div> 
    </div>

        <div class="col-md-4 col-lg-4">
    <div class="form-group">
    <label for="email">Nombre del medico</label><span class="badge badge-danger">*</span>

     <select class="form-control" name="mediccit" required id="medic"> 
        <option>-------Seleccione-------</option>
 </select>
</div> 
    </div>


            <div class="col-md-4 col-lg-4">
    <div class="form-group">
    <label for="email">Nombre del paciente</label><span class="badge badge-danger">*</span>

     <select  class="form-control" name="pacicit" required id=""> 
        <option>-------Seleccione-------</option>

        <?php
            $stmt = $connect->prepare("SELECT * FROM paciente where st='1' ");
            $stmt->execute();
            while($row=$stmt->fetch(PDO::FETCH_ASSOC))
                {
                    extract($row);
                    ?>
            <option value="<?php echo $idpat; ?>"><?php echo $numpat; ?> | <?php echo $nompa; ?></option>
                    <?php
                }
        ?>
            ?>
 </select>
</div> 
    </div>


           <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2"> Fecha </label><span class="badge badge-danger">*</span>
            <input type="text" required  class="form-control" id="start" name="feccit">
            <input type="hidden"   class="form-control" id="end" name="end">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

               <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">  Hora Inicial  </label><span class="badge badge-danger">*</span>
            <input type="time"  required  class="form-control" id="ourini" name="ourini">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

                   <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2"> Tiempo (minutos)  </label><span class="badge badge-danger">*</span>
            <input type="number" min="0" max="30" placeholder="30" required  class="form-control"  name="tiempcit">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div> 


                       <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2"> Costo </label>
            <input type="text" onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;" placeholder="0.00"   class="form-control"  name="costcit">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div> 

                           <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2"> Indicaciones </label>
            <input type="text"    class="form-control"  name="indicit">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>  

 </div>  

                      <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stadddcitt'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>                     
                    </form>

 
   
                </div>
            

        </div>

            

        </div>
    </div>
</div> 