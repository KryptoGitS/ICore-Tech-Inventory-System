<?php
session_start(); 
include 'db_connection.php';

if(isset($_POST['submit'])){
    $name = $_POST['supplier_name'];
    $contact = $_POST['contact_name'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $sql = "INSERT INTO suppliers (supplier_name, contact_name, email, address) VALUES ('$name', '$contact', '$email', '$address')";
    
    if($conn->query($sql)){
        header("Location: supplier.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>