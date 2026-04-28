<?php
include 'db_connection.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $conn->query("DELETE FROM suppliers WHERE id = $id");
}
header("Location: supplier.php");
?>