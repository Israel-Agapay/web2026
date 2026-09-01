<?php
    include_once("agapayConnection.php");

    if(isset($_POST['productOrder'])){
        $item_id  = $_POST['agapayproduct_id'];
        $price  = $_POST['txt_price'];
        $name  = $_POST['txt_name'];
        $customer_contact  = $_POST['txt_contact'];
        $quantity  = $_POST['txt_qty'];

        $total_price = $quantity * $price;

        $date_time = date('Y-m-d H:i:s');

        $save = mysqli_query($agapay_conn,"INSERT INTO orders
        (
            total_price,date_time,customer_contact,item_id,name,quantity
        )VALUES
        (
            '$total_price','$date_time','$customer_contact','$item_id','$name','$quantity'
        )");
        if($save){
            $order_id = mysqli_insert_id($agapay_conn);
            header("location: ../clientside/agapayProductOrder.php?id=$order_id");
            exit();
        }else{

        }
    }
?>