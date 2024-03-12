 <?php 
 require '../../backend/bd/ctconex.php';
 echo '<option>--------Seleccione--------</option>';
 $stmt = $connect->prepare('SELECT * FROM consultorio WHERE estado ="1"');

  $stmt->execute();


  while($row=$stmt->fetch(PDO::FETCH_ASSOC))
        {
            extract($row);
            ?>
            <option value="<?php echo $idconsul; ?>"><?php echo $nomconsul; ?></option>

            <?php
        }

  ?>
