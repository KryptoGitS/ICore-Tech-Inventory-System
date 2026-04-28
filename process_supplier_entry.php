<?php
session_start();
include 'db_connection.php';

// Security: Kick out anyone who isn't an Admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
    die("Unauthorized access."); 
}

// Check if the 'Save Supplier' button was actually clicked
if (isset($_POST['submit_supplier'])) {
    
    // 1. Grab and sanitize the data from the form
    $supplier_name = mysqli_real_escape_string($conn, $_POST['supplier_name']);
    $contact_name = mysqli_real_escape_string($conn, $_POST['contact_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // 2. Prepare the SQL Insert command
    $sql = "INSERT INTO suppliers (supplier_name, contact_name, email, address) 
            VALUES ('$supplier_name', '$contact_name', '$email', '$address')";

    // 3. Execute and Redirect
    if ($conn->query($sql)) {
        // Success! Send them back to the master hub with a success message
        header("Location: item.php?status=success"); 
        exit();
    } else {
        // If it fails, print the exact error so we can fix it
        echo "Database Error: " . $conn->error;
    }
} else {
    echo "Form was not submitted correctly.";
}
?>