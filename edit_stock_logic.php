<?php
include 'db_connection.php';

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['stock_name'];
    $cat = $_POST['category'];
    $sup = $_POST['supplier'];
    $qty = $_POST['quantity'];
    $stat = $_POST['status'];

    $sql = "UPDATE stocks SET stock_name='$name', category='$cat', supplier='$sup', quantity='$qty', status='$stat' WHERE id=$id";
    $conn->query($sql);
}
header("Location: stock.php");
?>