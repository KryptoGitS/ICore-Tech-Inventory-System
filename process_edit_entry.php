<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
    die("Unauthorized access."); 
}

if (isset($_POST['update_item'])) {
    $id = $_POST['item_id'];
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $price = $_POST['price'];
    $qty = $_POST['qty'];

    // 1. Recalculate the Status based on the new quantity!
    $status = 'On Stock'; 
    if ($qty <= 5 && $qty > 0) {
        $status = 'Low Stock';
    } elseif ($qty == 0) {
        $status = 'Out of Stock';
    }

    // 2. Update the Master Catalog (Price)
    $sql1 = "UPDATE items SET price='$price' WHERE id='$id'";
    
    // 3. Update the Inventory (Quantity and NEW Status)
    $sql2 = "UPDATE stocks SET quantity='$qty', status='$status' WHERE stock_name='$product_name'";

    if ($conn->query($sql1) && $conn->query($sql2)) {
        header("Location: item.php?status=success");
        exit();
    } else {
        echo "Database Error: " . $conn->error;
    }
}
?>