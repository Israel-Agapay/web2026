<?php

    include_once("agapayConnection.php");

    if(isset($_POST['agapayLogin'])){
        $username = $_POST['agapayUsername'];
        $password = $_POST['agapayPassword'];

        $query = mysqli_query($agapay_conn,"SELECT * FROM agapayregistration WHERE agapayUsername = '$username'
        AND agapayPassword='$password'");

        if(mysqli_num_rows($query) > 0){
            header("location: agapayCalculator.php");
            exit();
        }else{
            echo "<script>alert('Invalid Username or Password');</script>";
        }

    }

?>