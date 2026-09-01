<?php
    include_once("agapayConnection.php");

    if(isset($_POST['saveChanges'])){
      $agapayproduct_id = $_POST['agapayproduct_id'];
      $agapayname = $_POST['agapayname'];
      $agapayunit = $_POST['agapayunit'];
      $agapayprice_per_unit = $_POST['agapayprice_per_unit'];

      if(isset($_FILES['productImage']) && $_FILES['productImage']['error'] === 0){
        $imageName = $_FILES['productImage']['name'];
        $imageTmp = $_FILES['productImage']['tmp_name'];

        $imageUpload = "../adminside/ImageAssets/".$imageName;

        move_uploaded_file($imageTmp,$imageUpload);

        $update = mysqli_query($agapay_conn,
        "UPDATE products SET 
        agapayname='$agapayname',
        agapayunit='$agapayunit',
        agapayprice_per_unit='$agapayprice_per_unit',
        agapayimage_url='$imageUpload'
        WHERE agapayproduct_id='$agapayproduct_id'
        ");
      }else{
         $update = mysqli_query($agapay_conn,
        "UPDATE products SET 
        agapayname='$agapayname',
        agapayunit='$agapayunit',
        agapayprice_per_unit='$agapayprice_per_unit'
        WHERE agapayproduct_id='$agapayproduct_id'
        ");
      }
      if($update){
        header("location: ../adminside/agapayAdminViewProducts.php");
        exit();
      }else{

      }
    }
?>