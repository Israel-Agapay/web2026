<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ORDER PRODUCT</title>
    <link rel="stylesheet" href="../design/agapayProductOrder.css">
</head>
<body>
    <?php
        include_once("../server/agapayConnection.php");
        $id =  $_GET['id'];

        $products = mysqli_query($agapay_conn, "SELECT orders.*,products.agapayimage_url
            FROM orders INNER JOIN products ON orders.item_id = products.agapayproduct_id
            WHERE orders.order_id='$id'
        ");

        $row = mysqli_fetch_assoc($products);
    ?>

    <h1>Your Order</h1>
    <form action="../server/agapayOrderSubmit.php" method="POST">
        <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
        <input type="hidden" name="product_id" value="<?php echo $row['item_id']; ?>">
        
        <div class="main-Box">
            <div class="photo">
                <img src="<?php echo $row['agapayimage_url']?>" alt="Phone">
            </div>

            <div class="child-Box">
                <div class="form-Row">
                    <label>QUANTITY:</label>
                    <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>" readonly>
                </div>
                <div class="form-Row">
                    <label>PRICE:</label>
                    <input type="number" name="price" value="<?php echo $row['total_price']?>" readonly>
                </div>
                <div class="form-Row">
                    <label>NAME OF BUYER: </label>
                    <input type="text" name="name" value="<?php echo $row['name']?>" readonly>
                </div>
                <div class="form-Row">
                    <label>MOBILE NUMBER: </label>
                    <input type="number" name="customer_contact" value="<?php echo $row['customer_contact']?>" readonly>
                </div>
                <div>
                    <button class="submitButton" name="orderSubmit">SUBMIT</button>
                </div>
            </div>
        </div>
    </form>

</body>
</html>