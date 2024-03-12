<!-- NUEVO -->
<div class="modal fade" id="newhistormedic" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                 <label class="control-label" style="text-align: center;"><strong><center>Nuevo historial del paciente</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>

    
            <div class="modal-body">
                <div class="alert alert-warning">
  <strong>Estimado usuario!</strong> Los campos remarcados con <span class="text-danger">*</span> son necesarios.
</div>
                <div class="container-fluid">
                    <form id="signature-form" enctype="multipart/form-data" method="POST" autocomplete="off" action="">
 <div class="row">
  
         <?php
  
 $id = $_GET['id'];
 $sentencia = $connect->prepare("SELECT events.stu,events.id, events.title,events.color,paciente.idpat,paciente.estado,paciente.st,paciente.nompa,paciente.numpat,
 medicos.idmedic, medicos.nommedic, medicos.nummedc, consultorio.idconsul, consultorio.nomconsul,events.ourtim,
 events.tiemp,events.cost,events.indic,events.start FROM events INNER JOIN paciente on events.idpat=paciente.idpat 
 INNER JOIN medicos on  events.idmedic=medicos.idmedic INNER JOIN consultorio on events.idconsul=consultorio.idconsul
 WHERE events.id= '$id';");
 $sentencia->execute();

$data =  array();
if($sentencia){
  while($r = $sentencia->fetchObject()){
    $data[] = $r;
  }
}
   ?>
   <?php if(count($data)>0):?>
    <?php foreach($data as $pp):?>
         <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Paciente</label>
            <input value="<?php echo  $pp->nompa; ?>" type="text" readonly  class="form-control"  name="" placeholder="ejmp: Titulo">
            <input type="hidden" id="txtidpacien" value="<?php echo  $pp->idpat; ?>"  name="txtidpacien">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


                 <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Motivo de la cita</label>
            <input value="<?php echo  $pp->title; ?>" type="text" readonly  class="form-control"  name="" placeholder="ejmp: Titulo">
            <input type="hidden" id="txtidcitt" value="<?php echo  $pp->id; ?>" name="txtidcitt">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


             <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Medico</label>
            <input value="<?php echo  $pp->nommedic; ?>" type="text" readonly  class="form-control"  name="" placeholder="ejmp: Titulo">
            <input type="hidden" id="txtidmedic" value="<?php echo  $pp->idmedic; ?>" name="txtidmedic">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>
<?php endforeach; ?>
    <?php else:?>
        <!-- Warning Alert -->
<div class="alert alert-warning" role="alert">
  No se encontró ningún dato!
</div>
    <?php endif; ?>

<div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Examen físico</label>
            <input type="text" id="txtfisic" required  class="form-control" name="txtfisic" placeholder="">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


                                       <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Diagnostico</label>
            <input type="text" required id="txtdiajn" class="form-control" name="txtdiajn" placeholder="">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

                                           <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Tratamiento</label>
            <input type="text" required id="txttrataa" class="form-control" name="txttrataa" placeholder="">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


                                               <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Receta</label>
            <input type="text" required id="txtrecet" class="form-control" name="txtrecet" placeholder="">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


<div class="col-md-12 col-lg-12">
        <div class="form-group">
            <label for="email2">Firma digital del paciente</label>
            <div class="signature mb-2" style="width: 100%; height: 200px;">
                        <canvas id="signature-pad"
                            style="border: 1px dashed red; width: 100%; height: 200px;"></canvas>
                            <input type="hidden" id="firma" name="firma" required>

                    </div>

            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
</div>



    
      
 </div>  

                      <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" type="submit"><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>                     
                    </form>

 <button class="btn btn-danger" id="clear-button">Limpiar firma</button>
   
                </div>
            

        </div>

            

        </div>
    </div>
</div> 


