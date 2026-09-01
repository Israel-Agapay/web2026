<?php
    include_once("agapayConnection.php");

    if(isset($_POST['itemRemove'])){
        $agapayproduct_id = $_POST['agapayproduct_id'];

        $Remove = mysqli_query($agapay_conn, "DELETE FROM products  WHERE agapayproduct_id='$agapayproduct_id'");

        if($Remove){
            header("location: ../adminside/agapayAdminViewProducts.php");
            exit();
        }else{

        }
    }
?>