<?php

session_start();
include_once("agapayConnection.php");

if(isset($_POST['agapayLogin'])){

    $agapayUsername = $_POST['agapayUsername'];
    $agapayPassword = $_POST['agapayPassword'];

    $Login = mysqli_query($agapay_conn,
        "SELECT * FROM client
        WHERE agapayUsername='$agapayUsername'
        AND agapayPassword='$agapayPassword'"
    );

    if(mysqli_num_rows($Login) > 0){

        $row = mysqli_fetch_assoc($Login);

        if($row['agapayStatus'] == 0){

            echo "<script>
                    alert('Your account is not yet approved by the admin.');
                    window.location.href='../clientside/agapayLogin.html';
                  </script>";

            exit();
        }

        if($row['agapayStatus'] == 1){

            $active = mysqli_query($agapay_conn,
                "UPDATE client
                 SET agapayStatus = 2
                 WHERE client_ID='{$row['client_ID']}'"
            );

            $_SESSION['agapayLogin'] = true;
            $_SESSION['client_ID'] = $row['client_ID'];


            header("location: ../clientside/agapayMainPage.html");
            exit();
        }

    }else{

        echo "<script>
                alert('Incorrect Password or Username!');
                window.location.href='../clientside/agapayLogin.html';
              </script>";

    }
}

?>