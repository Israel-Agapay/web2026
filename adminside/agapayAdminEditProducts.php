<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDIR PRODUCTS</title>    
    <link rel="stylesheet" href="../design/agapayAdminEditProducts.css">
</head>
<body>
    <?php
        include_once("../server/agapayConnection.php");
        $id = $_GET['id'];
        
        $prodcuts = mysqli_query($agapay_conn,"SELECT * FROM products WHERE agapayproduct_id='$id'");
        $row = mysqli_fetch_assoc($prodcuts);
    ?>
    <form action="../server/agapayAdminUpdateProduct.php" method="POST" enctype="multipart/form-data">
         <table>
            <tr>
                <td><label>Product Name</label></td>
                <td>
                    <input 
                        type="text" 
                        name="agapayname"
                        value="<?php echo $row['agapayname']?>">
                </td>
            </tr>

            <tr>
                <td><label>Unit</label></td>
                <td>
                    <input 
                        type="number" 
                        name="agapayunit"
                        value="<?php echo $row['agapayunit']?>">
                </td>
            </tr>

            <tr>
                <td><label>Price per Unit</label></td>
                <td>
                    <input 
                        type="number" 
                        name="agapayprice_per_unit"
                        value="<?php echo $row['agapayprice_per_unit']?>">
                </td>
            </tr>

            <tr>
                <td><label>Current Image</label></td>
                <img src="<?php echo $row['agapayimage_url']?>" alt=""  width="100">
            </tr>

            <tr>
                <td><label>Change Image</label></td>
                <td>
                    <input 
                        type="file" 
                        name="productImage" 
                        accept="image/*">
                </td>
            </tr>

        </table>
        <input type="hidden" name="agapayproduct_id" value="<?php echo $row['agapayproduct_id']?>">
        <button type="submit" name="saveChanges" class="updateButton">
            UPDATE
        </button>

        <button type="button" class="cancelButton">
            Cancel
        </button>
    </form>
  
</body>
</html>