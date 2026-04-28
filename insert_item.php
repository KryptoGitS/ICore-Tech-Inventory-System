<?php
include 'db_connection.php';

if(isset($_POST['submit'])){
    $name = $_POST['product_name'];
    $cat = $_POST['category'];
    $price = $_POST['price'];
    $sales = $_POST['sales'];

    $sql = "INSERT INTO items (product_name, category, price, sales) VALUES ('$name', '$cat', '$price', '$sales')";
    
    if($conn->query($sql)){
        header("Location: item.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>