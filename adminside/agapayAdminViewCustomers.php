<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CUSTOMER VIEW</title>
    <link rel="stylesheet" href="../design/agapayAdminViewCustomers.css">
</head>

<body>

<?php

include_once("../server/agapayConnection.php");

$clients = mysqli_query($agapay_conn,"SELECT * FROM client");

?>

<h1>Customer Page</h1>

<table>

    <tr>
        <th><h2>FIRST NAME</h2></th>
        <th><h2>LAST NAME</h2></th>
        <th><h2>EMAIL</h2></th>
        <th><h2>TYPE</h2></th>
        <th><h2>STATUS</h2></th>
    </tr>


    <?php while($row = mysqli_fetch_assoc($clients)): ?>

    <tr>

        <td>
            <h2><?php echo $row['agapayFname']; ?></h2>
        </td>
        <td>
            <h2><?php echo $row['agapayLname']; ?></h2>
        </td>
        <td>
            <h2><?php echo $row['agapayEmail']; ?></h2>
        </td>
        <td>
            <h2><?php echo $row['agapayType'] == 0 ? 'Client' : 'Admin'; ?></h2>
        </td>

       <td>
            <?php if($row['agapayType'] == 1):?>

            <h2>Active</h2>
            
            <?php elseif($row['agapayStatus'] == 0):?>

                <form action="../server/agapayApproveCustomer.php" method="POST">
                    <input type="hidden" name="client_ID" value="<?php  echo $row['client_ID']?>">
                    <button name="approveCustomer">Approve</button>
                </form>
            <?php else:?>

                <h2><?php echo $row['agapayStatus'] == 1 ? 'Inactive' : 'Active'?></h2>
            <?php endif;?>
       </td>
    </tr>

    <?php endwhile; ?>

</table>

</body>
</html>