<?php

include_once("agapayConnection.php");

if(isset($_POST['agapayAdminLogin'])){

    $agapayUsername = $_POST['agapayUsername'];
    $agapayPassword = $_POST['agapayPassword'];

    $Login = mysqli_query($agapay_conn,
        "SELECT * FROM client
        WHERE agapayUsername='$agapayUsername' 
        AND agapayPassword='$agapayPassword'
        AND agapayType = 1"
    );

    if(mysqli_num_rows($Login) > 0){

        header("location: ../adminside/agapayAdminMainPage.html");
        exit();

    }else{

        echo "<script>
                alert('Not found this account for Admin!');
                window.location.href='../adminside/agapayAdminLogin.php';
              </script>";

    }
}
?>