<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Content Products</title>
    <link rel="stylesheet" href="../design/agapayProductsContent.css">
</head>
<body>  
    <?php
        include_once("../server/agapayConnection.php");

        $products = mysqli_query($agapay_conn,"SELECT * FROM products");

    ?>
    <h1>Available Products</h1>

    <div class="Main-Box">
        <?php while($row = mysqli_fetch_assoc($products)){?>
            <div class="Main-ChildBox1">
                <img src="<?php echo $row['agapayimage_url']?>" alt="Phone">
                <h2>Product Name: <small><?php echo $row['agapayname']?></small></h2>
                <h2>Product Price: <small>₱<?php echo $row['agapayprice_per_unit']?></small></h2>
                <a href="../clientside/agapayViewProductPage.php?id=<?php echo $row['agapayproduct_id']?>">
                    <button name="viewProduct">View Product</button>
                </a>
            </div>
        <?php }?>
    </div>
</body>
</html>