<?php

require("common.php");
if (!isset($_SESSION['email'])) {
    header('location: index.php');
    exit;
}
$user_id = (int) $_SESSION['user_id'];
$item_ids = array_filter(array_map('intval', explode(',', isset($_GET['itemsid']) ? $_GET['itemsid'] : '')));
if (empty($item_ids)) {
    header('location: cart.php');
    exit;
}
$item_ids_string = implode(',', $item_ids);

//We will change the status of the items purchased by the user to 'Confirmed'
$query = "UPDATE user_item SET status=2 WHERE user_id=" . $user_id . " AND item_id IN (" . $item_ids_string . ") and status= 1 ";
mysqli_query($con, $query) or die($mysqli_error($con));
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta name="viewport" content="width = device-width, initial-scale = 1">
        <title>Success | Life Style Store</title>
        <link href="css/bootstrap.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
    </head>
    <body>
        <?php include 'header.php'; ?>

        <div class="container-fluid" id="content">
            <div class="col-md-12">
                <div class="col-lg-4 col-md-6 ">
                    <img src="img/thanks.png" style="float: left;">
                </div>
                <div class="jumbotron">
                      <h3 align="center">YAY!! Your order is confirmed. Thank you for shopping with us.</h3><hr>
                    <p align="center">Click <a href="products.php">here</a> to purchase any other item.</p>
                </div>
            </div>
        </div>
        <?php include("includes/footer.php");
        ?>
    </body>
</html>