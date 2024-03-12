<!-- perfil -->
<div class="modal fade" id="create_<?php echo  $g->idmedic; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
            <input type="text"  disabled value="<?php echo  $g->nommedic; ?>" class="form-control" id="nommedicc" name="nommedicc" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $g->idmedic; ?>" name="txtidmedic">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

            <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Correo electronico</label><span class="badge badge-danger">*</span>
            <input type="email"  required class="form-control" id="corrdoc"  name="corrdoc" placeholder="ejmp: ejemplo01@gmail.com">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-email" class="badge badge-danger"></span>
        </div>
    </div>


                <div class="col-md-6 col-lg-6">
        <div class="form-group">
            <label for="email2">Contraseña</label><span class="badge badge-danger">*</span>
            <input type="password"  required class="form-control" id="cladoc"  name="cladoc">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-email" class="badge badge-danger"></span>
        </div>
    </div>
              </div>

                              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stupdcreatperfpatien'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>  
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>
<!--------------------- psd ------------------------->
<!--------------------- close ------------------------->
<div class="modal fade" id="close_<?php echo  $g->idmedic; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
                   <input type="hidden" value="<?php echo  $g->idmedic; ?>" name="txtididmedic">     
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


<div class="modal fade" id="done_<?php echo  $g->idmedic; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
                   <input type="hidden" value="<?php echo  $g->idmedic; ?>" name="txtidmedic">     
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



<!------------------------------------------------------- edit ------------------------------------------->
<div class="modal fade" id="edit_<?php echo  $g->idmedic; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
     <div class="modal-content">
        <div class="modal-header">
                <label class="control-label" style="text-align: center;"><strong><center>Actualizar medico</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
              <div class="row">
                       <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Nombres y apellidos</label><span class="badge badge-danger">*</span>
            <input type="text" required  value="<?php echo  $g->nommedic; ?>" class="form-control" id="nomvmedic" name="nomvmedic" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $g->idmedic; ?>" name="txtidmedic">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Numero de documento</label><span class="badge badge-danger">*</span>
            <input type="text" maxlength="14" value="<?php echo  $g->nummedc; ?>" required class="form-control" id="nummedic"  name="nummedic" placeholder="ejmp: ejemplo01@gmail.com">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-email" class="badge badge-danger"></span>
        </div>
    </div>


        <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Telefono</label><span class="badge badge-danger">*</span>
            <input type="text" maxlength="14" value="<?php echo  $g->telemed; ?>" required class="form-control" id="telemedic"  name="telemedic" placeholder="ejmp: ejemplo01@gmail.com">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-email" class="badge badge-danger"></span>
        </div>
    </div>

                <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Genero</label><span class="badge badge-danger">*</span>
           
            <select class="form-control"   name="jenemedic">
                <option value="<?php echo  $g->genero; ?>"><?php echo  $g->genero; ?></option>
                <option>-------Seleccione-------</option>
                <option value="masculino">Masculino</option>
                <option value="femenino">Femenino</option>
            </select>
            <small id="emailHelp2" class="form-text text-muted"></small>
        </div>
    </div>


                    <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Consultorio</label><span class="badge badge-danger">*</span>
           
            <select class="form-control"  required name="consulmedic">
                <option value="<?php echo  $g->idconsul; ?>"><?php echo  $g->nomconsul; ?></option>
                <option>-------Seleccione-------</option>
                            <?php
            $stmt = $connect->prepare("SELECT * FROM consultorio where estado='1' ");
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
            <small id="emailHelp2" class="form-text text-muted"></small>
        </div>
    </div>

                    <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Correo</label><span class="badge badge-danger">*</span>
            <input type="email" value="<?php echo  $g->correo; ?>" id="corrdoc"  class="form-control"  name="corrdoc">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-direc" class="badge badge-danger"></span>
        </div>
    </div>


                    <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Direccion</label><span class="badge badge-danger">*</span>
            <input type="text" value="<?php echo  $g->direccmed; ?>" id="direcmedic"  class="form-control"  name="direcmedic">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-direc" class="badge badge-danger"></span>
        </div>
    </div>
              </div>

                              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stupdmedic'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>  
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>
<!------------------------------------------------------- info ------------------------------------------->
<div class="modal fade" id="info_<?php echo  $g->idmedic; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
     <div class="modal-content">
        <div class="modal-header">
                <label class="control-label" style="text-align: center;"><strong><center>Informacion del medico</center></strong></label>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
               
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <form enctype="multipart/form-data" method="POST" action="" autocomplete="off">
              <div class="row">
                       <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Nombres y apellidos</label>
            <input type="text" disabled  value="<?php echo  $g->nommedic; ?>" class="form-control" id="nomvmedic" name="nomvmedic" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $g->idmedic; ?>" name="txtidmedic">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Numero de documento</label>
            <input type="text" value="<?php echo  $g->nummedc; ?>" disabled class="form-control" id="nummedic"  name="nummedic" placeholder="ejmp: ejemplo01@gmail.com">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-email" class="badge badge-danger"></span>
        </div>
    </div>


        <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Telefono</label>
            <input type="text" value="<?php echo  $g->telemed; ?>" disabled class="form-control" id="telemedic"  name="telemedic" placeholder="ejmp: ejemplo01@gmail.com">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-email" class="badge badge-danger"></span>
        </div>
    </div>

                <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Genero</label>
           
            <input type="text" disabled value="<?php echo  $g->genero; ?>" id="corrdoc"  class="form-control"  name="corrdoc">
            <small id="emailHelp2" class="form-text text-muted"></small>
        </div>
    </div>


                    <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Consultorio</label>
           
            <input type="text" disabled value="<?php echo  $g->nomconsul; ?>" id="corrdoc"  class="form-control"  name="corrdoc">
            <small id="emailHelp2" class="form-text text-muted"></small>
        </div>
    </div>

                    <div class="col-md-6 col-lg-4">
        <div class="form-group">
            <label for="email2">Correo</label>
            <input type="email" disabled value="<?php echo  $g->correo; ?>" id="corrdoc"  class="form-control"  name="corrdoc">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-direc" class="badge badge-danger"></span>
        </div>
    </div>


                    <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Direccion</label>
            <input type="text" disabled value="<?php echo  $g->direccmed; ?>" id="direcmedic"  class="form-control"  name="direcmedic">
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

<div class="modal fade" id="psd_<?php echo  $g->idmedic; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
            <input type="text"  disabled value="<?php echo  $g->nommedic; ?>" class="form-control" id="nommedicc" name="nommedicc" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $g->idmedic; ?>" name="txtidmedic">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-name" class="badge badge-danger"></span>
        </div>
    </div>

                <div class="col-md-6 col-lg-12">
        <div class="form-group">
            <label for="email2">Nueva contraseña</label><span class="badge badge-danger">*</span>
            <input type="password"  required class="form-control" id="cladoc"  name="cladoc">
            <small id="emailHelp2" class="form-text text-muted"></small>
            <span id="error-email" class="badge badge-danger"></span>
        </div>
    </div>
              </div>

                              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='material-icons' data-toggle='tooltip' title='crear'>close</i>Cancelar</button>
                
                 <button class="btn btn-dark" name='stupdmedipsd'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>  
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>

<!------------------------------------------------ actualizar foto ------------------------------------------->

<div class="modal fade" id="photo_<?php echo  $g->idmedic; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
            <input type="text"  disabled value="<?php echo  $g->nommedic; ?>" class="form-control" id="nommedicc" name="nommedicc" placeholder="ejmp: juar ramirez">
            <input type="hidden" value="<?php echo  $g->idmedic; ?>" name="txtidmedic">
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
                
                 <button class="btn btn-dark" name='stupdmedift'><i class='material-icons' data-toggle='tooltip' title='crear'>save</i>Guardar</button>
            </div>  
            </form>  
          </div>  
        </div> 
     </div> 
  </div>  
</div>