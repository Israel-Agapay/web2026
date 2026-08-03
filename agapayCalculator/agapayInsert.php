<?php

    include_once("agapayConnection.php");

    if(isset($_POST['agapayRegister'])){

        $agapayFname = $_POST['agapayFname'];
        $agapayLname = $_POST['agapayLname'];
        $agapayEmail = $_POST['agapayEmail'];
        $agapayUsername = $_POST['agapayUsername'];
        $agapayPassword = $_POST['agapayPassword'];
        $agapayConPassword = $_POST['agapayConPassword'];
        $agapayPhoneNumber = $_POST['agapayPhoneNumber'];
        $agapayStressAdd = $_POST['agapayStressAdd'];
        $agapayBarangay = $_POST['agapayBarangay'];
        $agapayCity = $_POST['agapayCity'];
        $agapayStateProvince = $_POST['agapayStateProvince'];
        $agapayZipCode = $_POST['agapayZipCode'];
        $agapayCountry = $_POST['agapayCountry'];


        $registration = mysqli_query($agapay_conn, "INSERT INTO agapayregistration(
        agapayFname,agapayLname,agapayEmail,agapayUsername,agapayPassword,agapayConPassword,
        agapayPhoneNumber,agapayStressAdd,agapayBarangay,agapayCity,agapayStateProvince,agapayZipCode
        ,agapayCountry
        ) VALUES ('$agapayFname','$agapayLname','$agapayEmail','$agapayUsername','$agapayPassword','$agapayConPassword',
        '$agapayPhoneNumber','$agapayStressAdd','$agapayBarangay','$agapayCity','$agapayStateProvince','$agapayZipCode',
        '$agapayCountry'
        )");

        if($registration){
            echo '<script>alert ("Account registered successfully!")</script>';
            header("location: agapayLogin.php");
            exit();
        }else{
            echo '<scirpt>alert ("Account Registered Failed!")</script>';
        }

    }

?>