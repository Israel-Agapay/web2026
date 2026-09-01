<?php
    include_once("agapayConnection.php");

    if(isset($_POST['agapayRegister'])){
        $agapayFname = $_POST['agapayFname'];
        $agapayLname = $_POST['agapayLname'];
        $agapayEmail = $_POST['agapayEmail'];
        $agapayUsername = $_POST['agapayUsername'];
        $agapayPassword = $_POST['agapayPassword'];
        $agapayConPassword = $_POST['agapayConPassword'];
        $agapayType = 0;
        $agapayStatus = 0;


        if($agapayPassword != $agapayConPassword){
                echo "<script>alert('Password does not match!'); window.location.href='../clientside/agapayRegister.html'</script>"; 
            exit();
        }else{
            $addClient = mysqli_query($agapay_conn,"INSERT INTO client
            (
                agapayFname,agapayLname,agapayEmail,agapayUsername,agapayPassword,agapayConPassword,
                agapayType,agapayStatus
            ) VALUES
            (
                '$agapayFname','$agapayLname','$agapayEmail','$agapayUsername','$agapayPassword',
                '$agapayConPassword','$agapayType','$agapayStatus'
            )");

            if($addClient){
                header("location: ../clientside/agapayLogin.html");
                exit();
            }else{
                echo "<script>alert('Not successfully registered'); window.location.href='agapayRegister.html'</script>";       }
        }
    }
?>