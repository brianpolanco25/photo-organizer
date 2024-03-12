<?php

echo '
<div class="col-sm-6" id="periodo">
                                <div class="form-group">
                                    <label for="modal_contact_lastname">Grado</label>
                                    <div class="input-group">
<select name="txtgrd" class="form-control">
';
require '../../backend/bd/ctconex.php'; 

$stmt = $connect->prepare('SELECT medicos.foto,medicos.idmedic, medicos.genero,medicos.st,medicos.nommedic, 
 medicos.nummedc, medicos.telemed, medicos.direccmed, consultorio.idconsul, consultorio.nomconsul, consultorio.descr, 
 medicos.correo, medicos.state FROM medicos INNER JOIN consultorio ON medicos.idconsul = consultorio.idconsul');
$stmt->execute();
echo '<option value="0">--Seleccione un medico--</option>';

 	while($row=$stmt->fetch(PDO::FETCH_ASSOC))
         {
           
         if($row['idconsul'] == $_GET['c']){
			echo "<option value='".$row['idmedic']."'>".$row['nommedic']."</option>";;
		}


        	 ?>
       		 
           <?php
        }
        echo '
        </div>
                                </div>
                            </div>
        </select>
        ';
  

 ?>



