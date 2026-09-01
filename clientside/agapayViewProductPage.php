<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIEW PRODUCT</title> 
    <link rel="stylesheet" href="../design/agapayViewProductPage.css">
</head>
<body>
    <?php
        include_once("../server/agapayConnection.php");
        $id = $_GET['id'];

        $product = mysqli_query($agapay_conn,"SELECT * FROM products WHERE agapayproduct_id='$id'");

        $row = mysqli_fetch_assoc($product);

    ?>

    <h1>Order Information</h1>

<h2>ADD PRODUCT</h2>

<div class="main-Box">

    <img src="<?php echo $row['agapayimage_url']; ?>" alt="Phone">

    <form action="../server/agapayOrderNowAction.php" method="POST">

        <div class="child-Box">

            <input type="number" name="txt_price" value="<?php echo $row['agapayprice_per_unit']; ?>">

            <input type="text" placeholder="Enter name" name="txt_name" required>

            <input type="number" placeholder="Enter quantity" name="txt_qty" required>

            <input type="text" placeholder="Enter mobile number" name="txt_contact" required>

            <input type="hidden" name="agapayproduct_id" value="<?php echo $row['agapayproduct_id']; ?>">

        </div>

        <div class="buttonOrder">
                <button type="submit" name="productOrder">
                    ORDER NOW
                </button>
        </div>

    </form>

</div>
</body>
</html>