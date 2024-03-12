<!-- EDIT -->
<div class="modal fade" id="edit_<?php echo  $g->idpat; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
     <div class="modal-content">
        <div class="modal-header">
                <label class="control-label" style="text-align: center;"><strong><center>Actualizar paciente</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
              <div class="row">
                       <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Nombres y apellidos</label><span class="badge badge-danger">*</span>
            <input type="text"  value="<?php echo  $g->nompa; ?>" class="form-control" id="nompati" name="nompati" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $g->idpat; ?>" name="txtidpat">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

            <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Numero de documento</label><span class="badge badge-danger">*</span>
            <input type="text" value="<?php echo  $g->numpat; ?>" id="numpati" maxlength="14" onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;"  class="form-control"   name="numpati" placeholder="ejmp: 77789878">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-number" class="badge badge-danger"></span>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Telefono</label><span class="badge badge-danger">*</span>
            <input type="text" value="<?php echo  $g->telepat; ?>" id="telepati" maxlength="14" onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;"  class="form-control"  name="telepati" placeholder="ejmp: 998987654">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-fono" class="badge badge-danger"></span>
        </div>
    </div>


            <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Correo electronico</label><span class="badge badge-danger">*</span>
            <input type="email"  value="<?php echo  $g->correo; ?>" class="form-control" id="corrpati"  name="corrpati" placeholder="ejmp: ejemplo01@gmail.com">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-email" class="badge badge-danger"></span>
        </div>
    </div>

         <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Nacimiento</label><span class="badge badge-danger">*</span>
            <input type="date"  value="<?php echo  $g->nacipat; ?>" class="form-control" id="nacipati" name="nacipati">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-naci" class="badge badge-danger"></span>
        </div>
    </div>


                <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Genero</label><span class="badge badge-danger">*</span>
           
            <select class="form-control"   name="jenepati">
                <option value="<?php echo  $g->sexpat; ?>"><?php echo  $g->sexpat; ?></option>
                <option>-------Seleccione-------</option>
                <option value="masculino">Masculino</option>
                <option value="femenino">Femenino</option>
            </select>
            <small id="emailHelp2" class="form-text text-muted"></small>
        </div>
    </div>


                <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Direccion</label><span class="badge badge-danger">*</span>
            <input type="text" value="<?php echo  $g->direcpat; ?>" id="direcpati"  class="form-control"  name="direcpati">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-direc" class="badge badge-danger"></span>
        </div>
    </div> 

              </div>

                              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stupdpatien'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>  
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>
<!--------------------- psd ------------------------->
<!--------------------- close ------------------------->


<div class="modal fade" id="close_<?php echo  $g->idpat; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
                     <label  class="control-label"><strong><center>Desactivar?</center></strong></label>
                       <p>Esá seguro de desactivar?</p>        
                </div>
        <form enctype="multipart/form-data" method="POST"  autocomplete="off">
                   <input type="hidden" value="<?php echo  $g->idpat; ?>" name="txtidpat">     
                <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">No, cancelar</button>
                 <button class="btn btn-dark" name='stupddesac'>Si, desactivar</button>
            </div>
        </form>
    </div>
        </div> 
        </div>
    </div>
</div>


<!--------------------- DONE ------------------------->


<div class="modal fade" id="done_<?php echo  $g->idpat; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
                     <label  class="control-label"><strong><center>Activar?</center></strong></label>
                       <p>Esá seguro de activar?</p>        
                </div>
        <form enctype="multipart/form-data" method="POST"  autocomplete="off">
                   <input type="hidden" value="<?php echo  $g->idpat; ?>" name="txtidpat">     
                <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">No, cancelar</button>
                 <button class="btn btn-dark" name='stupdact'>Si, activar</button>
            </div>
        </form>
    </div>
        </div> 
        </div>
    </div>
</div>


<!-- ---------------------------------------------perfil --------------------->
<div class="modal fade" id="create_<?php echo  $g->idpat; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
     <div class="modal-content">
        <div class="modal-header">
                <label class="control-label" style="text-align: center;"><strong><center>Crear perfil</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
              <div class="row">
                       <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Nombres y apellidos</label>
            <input type="text"  disabled value="<?php echo  $g->nompa; ?>" class="form-control" id="nompati" name="nompati" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $g->idpat; ?>" name="txtidpat">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

            <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Correo electronico</label><span class="badge badge-danger">*</span>
            <input type="email"  required class="form-control" id="corrpati"  name="corrpati" placeholder="ejmp: ejemplo01@gmail.com">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-email" class="badge badge-danger"></span>
        </div>
    </div>


                <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Contraseña</label><span class="badge badge-danger">*</span>
            <input type="password"  required class="form-control" id="clapati"  name="clapati">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-email" class="badge badge-danger"></span>
        </div>
    </div>
              </div>

                              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stupdcreatperfpatient'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>  
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>

<!--------------------------------------------------- info---------------------------------- -->

<div class="modal fade" id="info_<?php echo  $g->idpat; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
     <div class="modal-content">
        <div class="modal-header">
                <label class="control-label" style="text-align: center;"><strong><center>Informacion del paciente</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
              <div class="row">
                       <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Nombres y apellidos</label>
            <input type="text" disabled value="<?php echo  $g->nompa; ?>" class="form-control" id="nompati" name="nompati" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $g->idpat; ?>" name="txtidpat">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

            <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Numero de documento</label>
            <input type="text" disabled value="<?php echo  $g->numpat; ?>" id="numpati" maxlength="8" onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;"  class="form-control"   name="numpati" placeholder="ejmp: 77789878">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-number" class="badge badge-danger"></span>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Telefono</label>
            <input type="text" disabled value="<?php echo  $g->telepat; ?>" id="telepati" maxlength="9" onKeypress="if (event.keyCode < 45 || event.keyCode > 57) event.returnValue = false;"  class="form-control"  name="telepati" placeholder="ejmp: 998987654">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-fono" class="badge badge-danger"></span>
        </div>
    </div>


            <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Correo electronico</label>
            <input type="email" disabled  value="<?php echo  $g->correo; ?>" class="form-control" id="corrpati"  name="corrpati" placeholder="ejmp: ejemplo01@gmail.com">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-email" class="badge badge-danger"></span>
        </div>
    </div>

         <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Nacimiento</label>
            <input type="date" disabled value="<?php echo  $g->nacipat; ?>" class="form-control" id="nacipati" name="nacipati">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-naci" class="badge badge-danger"></span>
        </div>
    </div>


                <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Genero</label>
            <input type="text" disabled value="<?php echo  $g->sexpat; ?>" class="form-control" id="nacipati" name="nacipati">
           
            
            <small id="emailHelp2" class="form-text text-muted"></small>
        </div>
    </div>


                <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Direccion</label>
            <input type="text" disabled value="<?php echo  $g->direcpat; ?>" id="direcpati"  class="form-control"  name="direcpati">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-direc" class="badge badge-danger"></span>
        </div>
    </div> 

              </div>

 
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>


<!------------------------------------------------ actualizar paword ------------------------------------------->
<div class="modal fade" id="psd_<?php echo  $g->idpat; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
     <div class="modal-content">
        <div class="modal-header">
                <label class="control-label" style="text-align: center;"><strong><center>Actualizar contraseña</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
              <div class="row">
                       <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Nombres y apellidos</label>
            <input type="text"  disabled value="<?php echo  $g->nompa; ?>" class="form-control" id="nommedicc" name="nommedicc" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $g->idpat; ?>" name="txtidpat">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

                <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Nueva contraseña</label><span class="badge badge-danger">*</span>
            <input type="password"  required class="form-control" id="clapati"  name="clapati">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-email" class="badge badge-danger"></span>
        </div>
    </div>
              </div>

                              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stupdpacientpsd'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>  
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>
<!------------------------------------------------ actualizar foto ------------------------------------------->
<div class="modal fade" id="photo_<?php echo  $g->idpat; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
     <div class="modal-content">
        <div class="modal-header">
                <label class="control-label" style="text-align: center;"><strong><center>Actualizar foto</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
              <div class="row">
                       <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Nombres y apellidos</label>
            <input type="text"  disabled value="<?php echo  $g->nompa; ?>" class="form-control" id="nommpatien" name="nommpatien" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $g->idpat; ?>" name="txtidpat">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

    <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Actualizar imagen</label><span class="badge badge-danger">*</span>
            <input type="file"  required id="imagen" name="foto" onchange="readURL(this);" data-toggle="tooltip">
    <img id="blah" src="../../backend/img/subidas/<?php echo $g->foto; ?>" width="100" heigth="100" alt="your image" style="max-width:90px;" />
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-email" class="badge badge-danger"></span>
        </div>
    </div>


 
              </div>

                              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stupdpatientft'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>  
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>