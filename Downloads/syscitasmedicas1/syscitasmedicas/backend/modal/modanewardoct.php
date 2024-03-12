<!-- NUEVO -->
<div class="modal fade" id="newarchiv" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                 <label class="control-label" style="text-align: center;"><strong><center>Nuevo archivo</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>

    
            <div class="modal-body">
                <div class="alert alert-warning">
  <strong>Estimado usuario!</strong> Los campos remarcados con <span class="text-danger">*</span> son necesarios.
</div>
                <div class="container-fluid">
                    <form enctype="multipart/form-data" method="POST" action="" autocomplete="off" onsubmit="return validarFormulario()">
 <div class="row">
       <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Titulo</label><span class="badge badge-danger">*</span>
            <input type="text" required  class="form-control"  name="titarc" placeholder="ejmp: Titulo">
			<?php 
            $id = $_SESSION['id'];
             ?>
			<input type="hidden" value="<?php echo $id ?>" name="txtidmedic">	

                        <?php
 $id = $_GET['id'];
 $sentencia = $connect->prepare("SELECT events.stu,events.id, events.title,events.color,paciente.idpat,paciente.nompa,paciente.numpat,
 medicos.idmedic, medicos.nommedic, medicos.nummedc, consultorio.idconsul, consultorio.nomconsul,events.estado,events.ourtim,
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
   <?php foreach($data as $f):?>
            <input type="hidden"   class="form-control" value="<?php echo  $f->idpat; ?>" name="idpatt">
            <input type="hidden"   class="form-control" value="<?php echo  $f->id; ?>" name="idevent">
            
    <?php endforeach; ?>
    <?php else:?>
    <div class="alert alert-warning" role="alert">
  No se encontró ningún dato!
</div>

    <?php endif; ?>  


			
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>  

                <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Descripcion</label>
            <textarea class="form-control" id="desarc" name="descconsul"></textarea>
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-discrp" class="badge badge-danger"></span>
        </div>
    </div>   
       <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Archivo</label><span class="badge badge-danger">*</span>
            <input type="file" required accept=".pdf" class="form-control"  name="foto">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div> 
 </div>  

                      <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stadddarchimedic'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>                     
                    </form>

 
   
                </div>
            

        </div>

            

        </div>
    </div>
</div> 


