<?
session_start(); 
include 'db_connection.php'; // Go back one folder to find connection

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'Admin') {
    die("Error: Unauthorized Access.");
}

if (isset($_POST['submit'])) {
    // Get form data
    $name = $_POST['stock_name'];
    $cat = $_POST['category'];
    $sup = $_POST['supplier'];
    $qty = $_POST['quantity'];
    $stat = $_POST['status'];

    // SQL to insert data
    $sql = "INSERT INTO stocks (stock_name, category, supplier, quantity, status) 
            VALUES ('$name', '$cat', '$sup', '$qty', '$stat')";

    if ($conn->query($sql) === TRUE) {
        // Redirect back to stock page after success
        header("Location: stock.php");
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>