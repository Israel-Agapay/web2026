<?php

session_start();

include_once("agapayConnection.php");

$client_ID = $_SESSION['client_ID'];

$logout = mysqli_query($agapay_conn,
    "UPDATE client
     SET agapayStatus = 1
     WHERE client_ID = '$client_ID'
     AND agapayType = 0"
);

session_destroy();

header("Location: ../clientside/agapayHeaderButtons.php");
exit();

?>