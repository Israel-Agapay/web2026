<?php
    include_once("agapayConnection.php");

    if(isset($_POST['approveCustomer'])){
        $client_ID = $_POST['client_ID'];

        $approve = mysqli_query($agapay_conn,
        "UPDATE client SET agapayStatus = 1
        WHERE client_ID='$client_ID'");

        if($approve){
            header("location: ../adminside/agapayAdminViewCustomers.php");
            exit();
        }else{

        }
    }
?>