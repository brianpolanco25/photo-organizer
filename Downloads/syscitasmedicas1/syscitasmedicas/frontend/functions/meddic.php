  
  <?php 
  require '../../backend/bd/ctconex.php'; 
  $el_continente = $_POST['continente'];
  $stmt = $connect->query("SELECT * FROM medicos WHERE idconsul = $el_continente and st='1'");

  echo '<option>--------Seleccione--------</option>';

  while($row=$stmt->fetch(PDO::FETCH_ASSOC))
{

  echo '<option value="' . $row['idmedic']. '">' . $row['nommedic'] . '</option>' . "\n";
}

   ?>

  