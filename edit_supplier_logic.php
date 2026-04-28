<?php
include 'db_connection.php';

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['supplier_name'];
    $contact = $_POST['contact_name'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $sql = "UPDATE suppliers SET supplier_name='$name', contact_name='$contact', email='$email', address='$address' WHERE id=$id";
    $conn->query($sql);
}
header("Location: supplier.php");
?>