<!-- NUEVO -->
<div class="modal fade" id="newtriajemedic" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                 <label class="control-label" style="text-align: center;"><strong><center>Nuevo triaje</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>

    
            <div class="modal-body">
                <div class="alert alert-warning">
  <strong>Estimado usuario!</strong> Los campos remarcados con <span class="text-danger">*</span> son necesarios.
</div>
                <div class="container-fluid">
                    <form enctype="multipart/form-data" method="POST" action="" autocomplete="off" onsubmit="return validarFormulario()">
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
            <input type="hidden" value="<?php echo  $pp->idpat; ?>" name="txtidpacie">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


                 <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Motivo de la cita</label>
            <input value="<?php echo  $pp->title; ?>" type="text" readonly  class="form-control"  name="" placeholder="ejmp: Titulo">
            <input type="hidden" value="<?php echo  $pp->id; ?>" name="txtidcittt">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


             <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Medico</label>
            <input value="<?php echo  $pp->nommedic; ?>" type="text" readonly  class="form-control"  name="" placeholder="ejmp: Titulo">
            <input type="hidden" value="<?php echo  $pp->idmedic; ?>" name="txtidmedcc">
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



                 <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Presion Arterial</label>
            <input  type="text" required  class="form-control"  name="presart" placeholder="ejmp: presion">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

                     <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Temperatura (C°)</label>
            <input  type="text" required  class="form-control"  name="tempt" placeholder="ejmp: temperatura">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

                         <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Frecuencia Cardiaca (x Minuto)</label>
            <input type="text" required  class="form-control"  name="freccard" placeholder="ejmp: frecuencia">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

                             <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Peso (Kg)</label>
            <input  type="text" required  class="form-control"  name="pesok" placeholder="ejmp: peso">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>


                                 <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Talla</label>
            <input  type="text" required  class="form-control"  name="tall" placeholder="ejmp: talla">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

                                     <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Estado</label>
            <input  type="text" required  class="form-control"  name="estaaa" placeholder="ejmp: estado">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>     
      
 </div>  

                      <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stadddtriajmedic'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>                     
                    </form>

 
   
                </div>
            

        </div>

            

        </div>
    </div>
</div> 


