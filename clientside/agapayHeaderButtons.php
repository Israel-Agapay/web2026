<?php session_start();?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HEADER BUTTONS</title>

    <link rel="stylesheet" href="../design/agapayHeaderButton.css">
</head>

<body>
    <?php if(isset($_SESSION['agapayLogin']) && $_SESSION['agapayLogin'] === true){?>
    <a href="../server/agapayLogout.php">
        <button class="agapayLogout">Logout</button>
    </a>
    <?php }else{?>
   <a href="agapayRegister.html" target="_top"><button class="agapayRegister">Register</button></a>
   <a href="agapayLogin.html" target="_top"><button class="agapayLogin">Login</button></a>
    <?php }?>

</body>
</html>