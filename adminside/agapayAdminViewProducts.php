<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRODUCT VIEW</title>
    <link rel="stylesheet" href="../design/agapayAdminViewProducts.css">
</head>
<body>
    <?php
        include_once("../server/agapayConnection.php");

        $products = mysqli_query($agapay_conn,"SELECT * FROM products");

    ?>

    <h1>Available Products</h1>

    <table>
        <tr>
            <th>PRODUCT NAME</th>
            <th>UNIT</th>
            <th>PRICE PER UNIT</th>
            <th>IMAGE</th>
            <th>ACTIONS</th>
        </tr>
    <?php while($row = mysqli_fetch_assoc($products)){?>
        <tr>
            <td><?php echo $row ['agapayname']?></td>
            <td><?php echo $row ['agapayunit']?></td>
            <td><?php echo $row ['agapayprice_per_unit']?></td>
            <td><img src="../ImageAssets/<?php echo $row ['agapayimage_url']?>" alt="Phone"></td>
            <td>    
                <a href="../adminside/agapayAdminEditProducts.php?id=<?php echo $row['agapayproduct_id']?>">
                    <button type="button" name="agapayEditProduct">Edit</button>
                </a>

                    <form action="../server/agapayAdminRemove.php" method="POST">
                        <input type="hidden" name="agapayproduct_id" value="<?php echo $row['agapayproduct_id']?>">
                        <button name="itemRemove">Delete</button>
                    </form>

                <a href="agapayAdminAddProduct.html"><button>Add Products</button></a>
            </td>
        </tr>
    <?php }?>
    </table>
</body>
</html>