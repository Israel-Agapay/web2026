<?php

    include_once("agapayConnection.php");

    if(isset($_POST['orderSubmit'])){
        $order_id = $_POST['order_id'];
        $product_id = $_POST['product_id'];
        $quantity = $_POST['quantity'];
        $price = $_POST['price'];

        $SaveSubmitOrder = mysqli_query($agapay_conn,"INSERT INTO order_items
        (
            order_id,product_id,quantity,price
        )VALUES
        (
            $order_id,$product_id,$quantity,$price
        )");

        if($SaveSubmitOrder){
            header("location: ../clientside/agapayProductsContent.php");
            exit();
        }else{

        }
    }

?>