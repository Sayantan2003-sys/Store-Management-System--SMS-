<?php
include_once(__DIR__ . "/../auth/check-auth.php");
include_once(__DIR__ . "/../db-connect/connect.php");

if(isset($_GET['deleteid'])) {
    $id = $_GET['deleteid'];

    $sql = "DELETE FROM `admins` WHERE admin_id=$id";
    $result = mysqli_query($con, $sql);

    if($result) {
        header("location: admin-list.php");
        exit;
    } else {
        die(mysqli_error($con));
    }
}
?>