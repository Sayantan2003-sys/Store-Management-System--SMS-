<?php
include_once(__DIR__ . "/../auth/check-auth.php");
include_once(__DIR__ . "/../db-connect/connect.php");

if(isset($_GET['deleteid'])) {
    $id = $_GET['deleteid'];

    $sql = "DELETE FROM `store` WHERE store_product_id=$id";
    $result = mysqli_query($con, $sql);

    if($result) {
        header("location: store-product-list.php");
        exit;
    } else {
        die(mysqli_error($con));
    }
}


?>