<!-- EDIT -->
<div class="modal fade" id="edit_<?php echo  $g->id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
     <div class="modal-content">
        <div class="modal-header">
                <label class="control-label" style="text-align: center;"><strong><center>Actualizar cita</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <form enctype="multipart/form-data" method="POST" action="" autocomplete="off" id="po88j">
              <div class="row">
    <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Motivo de Cita</label><span class="badge badge-danger">*</span>
            <input type="text"  value="<?php echo  $g->	title; ?>" class="form-control" id="motvcit" name="motvcit" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $g->id; ?>" name="txtidcitt">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>
	
	         <div class="col-md-4 col-lg-4">
    <div class="form-group">
    <label for="email">Nombre del consultorio</label><span class="badge badge-danger">*</span>

 <select class="form-control" name="consulcit" required onchange="showselect(this.value)"> 
 <option value="<?php echo  $g->idconsul  ; ?>"><?php echo  $g->nomconsul  ; ?></option>
        <option>-------Seleccione-------</option>
		 <?php
            
            $stmt = $connect->prepare("SELECT * FROM consultorio where estado='1'");
            $stmt->execute();
            while($row=$stmt->fetch(PDO::FETCH_ASSOC))
                {
                    extract($row);
                    ?>
            <option value="<?php echo $idconsul; ?>"><?php echo $nomconsul; ?></option>
                    <?php
                }
        ?>
            ?>
 </select>
</div> 
    </div>
	
	        <div class="col-md-4 col-lg-4">
    <div class="form-group">
    <label for="email">Nombre del medico</label><span class="badge badge-danger">*</span>

     <select class="form-control" name="mediccit" required id="periodo"> 
	 <option value="<?php echo  $g->idmedic; ?>"><?php echo  $g->nommedic; ?></option>
        <option>-------Seleccione-------</option>
 </select>
</div> 
    </div>

            <div class="col-md-4 col-lg-4">
    <div class="form-group">
    <label for="email">Nombre del paciente</label><span class="badge badge-danger">*</span>

     <select  class="form-control" name="pacicit" required id=""> 
	 <option value="<?php echo  $g->idpat; ?>"><?php echo  $g->nompa; ?></option>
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
			
            <input type="date" value="<?php echo $newdae; ?>" required  class="form-control"  name="feccit">
            <input type="hidden"   class="form-control" id="end" name="end">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>
	
	               <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">  Hora Inicial  </label><span class="badge badge-danger">*</span>
            <input type="time" value="<?php echo  $g->ourtim; ?>" required  class="form-control" id="ourini" name="ourini">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>
	
	                   <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2"> Tiempo (minutos)  </label><span class="badge badge-danger">*</span>
            <input type="number" value="<?php echo  $g->tiemp; ?>"  min="0" max="30" placeholder="30" required  class="form-control"  name="tiempcit">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div> 
	
	                       <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2"> Costo </label>
            <input type="text" value="<?php echo  $g->cost; ?>" onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;" placeholder="0.00"   class="form-control"  name="costcit">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div> 

                           <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2"> Indicaciones </label>
            <input type="text"  value="<?php echo  $g->indic; ?>"  class="form-control"  name="indicit">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div> 
	
	



              </div>

                              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stupdcittt'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>  
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>
<!--------------------- info ------------------------->
<div class="modal fade" id="info_<?php echo  $g->id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
     <div class="modal-content">
        <div class="modal-header">
                <label class="control-label" style="text-align: center;"><strong><center>Informacion de la cita</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <form enctype="multipart/form-data" method="POST" action="" autocomplete="off" id="po88j">
              <div class="row">
    <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Motivo de Cita</label>
            <input type="text"  value="<?php echo  $g->	title; ?>" class="form-control" id="motvcit" name="motvcit" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $g->id; ?>" name="txtidcitt">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>
	
	         <div class="col-md-4 col-lg-4">
    <div class="form-group">
    <label for="email">Nombre del consultorio</label>
	<input type="text"  value="<?php echo  $g->	nomconsul; ?>" class="form-control">
</div> 
    </div>
	
	        <div class="col-md-4 col-lg-4">
    <div class="form-group">
    <label for="email">Nombre del medico</label>
	<input type="text"  value="<?php echo  $g->	nommedic; ?>" class="form-control">
</div> 
    </div>

            <div class="col-md-4 col-lg-4">
    <div class="form-group">
    <label for="email">Nombre del paciente</label>
	<input type="text"  value="<?php echo  $g->	nompa; ?>" class="form-control">
</div> 
    </div>
	
	
           <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2"> Fecha </label>
			
            <input type="date" value="<?php echo $newdae; ?>" required  class="form-control"  name="feccit">
            <input type="hidden"   class="form-control" id="end" name="end">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>
	
	               <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">  Hora Inicial  </label>
            <input type="time" value="<?php echo  $g->ourtim; ?>" required  class="form-control" id="ourini" name="ourini">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>
	
	                   <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2"> Tiempo (minutos)  </label>
            <input type="number" value="<?php echo  $g->tiemp; ?>"  min="0" max="30" placeholder="30" required  class="form-control"  name="tiempcit">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div> 
	
	                       <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2"> Costo </label>
            <input type="text" value="<?php echo  $g->cost; ?>" onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;" placeholder="0.00"   class="form-control"  name="costcit">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div> 

                           <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2"> Indicaciones </label>
            <input type="text"  value="<?php echo  $g->indic; ?>"  class="form-control"  name="indicit">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div> 
	
	



              </div>

                              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
            </div>  
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>
<!--------------------- close ------------------------->


<div class="modal fade" id="close_<?php echo  $g->id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
                       <p>Esá seguro de cancelar?</p>        
                </div>
        <form enctype="multipart/form-data" method="POST"  autocomplete="off">
                   <input type="hidden" value="<?php echo  $g->id; ?>" name="txtid">     
                <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">No</button>
                 <button class="btn btn-dark" name='stupddesac'>Si, cancelar</button>
            </div>
        </form>
    </div>
        </div> 
        </div>
    </div>
</div>


<!--------------------- DONE ------------------------->
