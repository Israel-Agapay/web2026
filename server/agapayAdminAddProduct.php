<?php

    include_once("agapayConnection.php");

    if(isset($_POST['AddProduct'])){
        $agapayname = $_POST['agapayname'];
        $agapayunit = $_POST['agapayunit'];
        $agapayprice_per_unit = $_POST['agapayprice_per_unit'];
        $imageName = $_FILES['agapayimage_url']['name'];
        $imageTmp = $_FILES['agapayimage_url']['tmp_name'];

        $imagePath = "../adminside/ImageAssets/" . $imageName;

        move_uploaded_file($imageTmp,$imagePath);

        $addProducts = mysqli_query($agapay_conn,"INSERT INTO products
        (
            agapayname,agapayunit,agapayprice_per_unit,agapayimage_url
        )VALUES
        (
            '$agapayname','$agapayunit','$agapayprice_per_unit','$imagePath'
        )");

        if($addProducts){
           header("Location: ../adminside/agapayAdminViewProducts.php");
            exit();
        }else{
            echo "<script>alert('Product not successfully added!')</script>";
        }
    }

?>