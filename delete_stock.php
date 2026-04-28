<?php
include 'db_connection.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $conn->query("DELETE FROM stocks WHERE id = $id");
}
header("Location: stock.php");
?>