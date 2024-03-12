    <?php 
//require_once('../../backend/bd/ctconex.php');
if(isset($_POST['stupdarchivvvmedic']))
{

    $tituu=trim($_POST['titarc']);
    $descrip=trim($_POST['descconsul']);
    $idparc=trim($_POST['txtidarch']);
	
	$imgFile = $_FILES['foto']['name'];
    $tmp_dir = $_FILES['foto']['tmp_name'];
    $imgSize = $_FILES['foto']['size'];

    $upload_dir = '../../backend/img/subidas/'; // upload directory

    $imgExt = strtolower(pathinfo($imgFile,PATHINFO_EXTENSION)); // get image extension
  
   // valid image extensions
   $valid_extensions = array('jpeg', 'jpg', 'png', 'gif', 'pdf'); // valid extensions
  
   // rename uploading image
   $foto = rand(1000,1000000).".".$imgExt;

      // allow valid image file formats
   if(in_array($imgExt, $valid_extensions)){   
    // Check file size '5MB'
    if($imgSize < 5000000)    {
     move_uploaded_file($tmp_dir,$upload_dir.$foto);
    }
    else{
     $errMSG = "Sorry, your file is too large.";
    }
   }
   else{
    $errMSG = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";  
   }
	
    
try {

        $query = "UPDATE pacie_archi SET tituu=:tituu,descrip=:descrip,foto=:foto WHERE idparc=:idparc LIMIT 1";
        $statement = $connect->prepare($query);

        $data = [
            ':tituu' => $tituu,
			':descrip' => $descrip,
			':foto' => $foto,
            ':idparc' => $idparc
        ];
        $query_execute = $statement->execute($data);

        if($query_execute)
        {
            		echo '<script type="text/javascript">
swal("Actualizado!", "Actualizado correctamente!", "success");
        </script>';
            exit(0);
        }
        else
        {
        echo '<script type="text/javascript">
swal("Error!", "Error!", "error");
        </script>';
            exit(0);
        }

    } catch (PDOException $e) {
        echo $e->getMessage();
    }
    


    }

?>