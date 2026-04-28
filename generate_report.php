<?php
session_start();
include 'db_connection.php';

// 1. Security Check: Ensure the user is logged in
if (!isset($_SESSION['admin_name'])) {
    header("Location: login.php");
    exit();
}

// 2. Set headers to tell the browser this is an Excel/CSV file
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=ICore_Inventory_Report_'.date('Y-m-d').'.csv');

// 3. Open the "output" stream
$output = fopen('php://output', 'w');

// 4. Create Column Headers
fputcsv($output, array('Product Name', 'Category', 'Supplier', 'Quantity', 'Status'));

// 5. Fetch Real Data from your 'stocks' table
$query = "SELECT stock_name, category, supplier, quantity, status FROM stocks ORDER BY stock_name ASC";
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
exit();
?>