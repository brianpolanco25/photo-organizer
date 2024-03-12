<?php
    

    if(isset($_POST['order'])){
        //
        $stck=$_POST['st'];
        $quanti=$_POST['quantity'];
        $idmedicam=$_POST['stpro'];
        //
        $user_id=$_POST['pdrus'];
        $nomcl=$_POST['cxtip'];
        //$idcaj=$_POST['cxtcajaa'];
        $method=$_POST['cxtcre'];
        //$placed_on = date('d-M-Y');
        $placed_on=$_POST['txtdate'];
        $dateee= date('d-M-Y');

        $tipc = $_POST['cxcom'];
        $tott = $_POST['txttotalll'];

        $cart_total = 0;
        $cart_products[] = '';

        $card_id=$_POST['idcart'];
        $total_products1=$_POST['product1'];
        $quantity1 = $_POST['canti'];

        $cart_query = $connect->prepare("SELECT cart.idv, cart.user_id, medicamento.idmedicam, medicamento.codmedi, medicamento.nommedic, medicamento.stock, medicamento.prec, medicamento.feexpira, cart.name, cart.price, cart.quantity FROM cart INNER JOIN medicamento ON cart.idmedicam = medicamento.idmedicam WHERE  user_id = ?");
        $cart_query->execute([$user_id]);


        if($cart_query->rowCount() > 0){
      while($cart_item = $cart_query->fetch(PDO::FETCH_ASSOC)){
         $cart_products[] = $cart_item['name'].' ( '.$cart_item['quantity'].' )';
         $sub_total = ($cart_item['prec'] * $cart_item['quantity']);
         $cart_total += $sub_total;
      };
   };


   $total_products = implode(', ', $cart_products);

   $order_query = $connect->prepare("SELECT * FROM `orders` WHERE method = ?  AND total_products = ? AND total_price = ? AND tipc = ?");
   $order_query->execute([$method, $total_products, $cart_total, $tipc]);


   if($cart_total == 0){
      $message[] = 'Tu carrito esta vacío';
   }elseif($order_query->rowCount() > 0){
      $message[] = 'pedido realizado ya!';
   }else{

      $insert_order = $connect->prepare("INSERT INTO `orders`(user_id, nomcl,method, total_products, total_price, placed_on,payment_status, tipc) VALUES(?,?,?,?,?,?, 'Aceptado', ?)");
      $insert_order->execute([$user_id, $nomcl, $method,$total_products, $cart_total, $placed_on, $tipc]);
      
      $delete_cart = $connect->prepare("DELETE FROM `cart` WHERE user_id = ?");
      $delete_cart->execute([$user_id]);



      $tamanio = count($quantity1);
      for ($i=0; $i < $tamanio ; $i++) { 
          $statement3 = $connect->prepare("UPDATE medicamento SET stock = stock - $quantity1[$i] WHERE idmedicam = $total_products1[$i];");
          $inserted = $statement3->execute(); 
      }


      if ($inserted>0) {
          echo '<script type="text/javascript">
swal("¡Registrado!", "La venta se realizo con exito", "success").then(function() {
            window.location = "../historial/venta.php";
        });
        </script>'; 
      }



     
     
   }


    }

?>