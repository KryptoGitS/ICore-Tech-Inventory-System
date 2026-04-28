<?php
session_start();
include 'db_connection.php';

// Security: Only allow Admins to register new items
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
    die("Unauthorized access. Only Admins can perform this action."); 
}

// Check if the "Push to Inventory" button was clicked
if (isset($_POST['submit'])) {
    
    // 1. Grab and sanitize the data from the form
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = $_POST['price'];
    $qty = $_POST['qty'];
    $supplier = mysqli_real_escape_string($conn, $_POST['supplier_name']);

    // 2. Automatically calculate the Stock Status based on the quantity entered
    $status = 'On Stock'; // Default
    if ($qty <= 5 && $qty > 0) {
        $status = 'Low Stock';
    } elseif ($qty == 0) {
        $status = 'Out of Stock';
    }

    // 3. TASK A: Save to the Master Items Catalog (Price & Supplier Link)
    $sql_items = "INSERT INTO items (product_name, category, price, supplier) 
                  VALUES ('$product_name', '$category', '$price', '$supplier')";
    
    // 4. TASK B: Save to the Stocks Inventory (Quantity & Status)
    $sql_stocks = "INSERT INTO stocks (stock_name, category, quantity, status, supplier) 
                   VALUES ('$product_name', '$category', '$qty', '$status', '$supplier')";

    // 5. Execute BOTH tasks
    if ($conn->query($sql_items) && $conn->query($sql_stocks)) {
        // Success! Send them back to the Master Hub with a success alert
        header("Location: item.php?status=success"); 
        exit();
    } else {
        // If it fails, show the exact error
        echo "<div style='color:red; font-family:sans-serif; padding:20px;'>
              <strong>Database Error:</strong> " . $conn->error . "
              </div>";
    }
} else {
    echo "Form was not submitted correctly.";
}
?>