<?php
session_start();
include 'db_connection.php';
if (!isset($_SESSION['admin_name'])) { header("Location: login.php"); exit(); }

// 1. Get Summary Data for the Top Table
$total_products = $conn->query("SELECT COUNT(*) as total FROM stocks")->fetch_assoc()['total'];
$total_qty = $conn->query("SELECT SUM(quantity) as total_qty FROM stocks")->fetch_assoc()['total_qty'] ?? 0;
$low_stock = $conn->query("SELECT COUNT(*) as low FROM stocks WHERE status = 'Low Stock'")->fetch_assoc()['low'];
$out_stock = $conn->query("SELECT COUNT(*) as out_count FROM stocks WHERE status = 'Out of Stock'")->fetch_assoc()['out_count'];

// 2. Determine Staff Name 
$staff_name = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Staff Member';
$current_date = date("F j, Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print Inventory Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Arial', sans-serif; background-color: #f0f2f5; }
        
        /* The container looks like a piece of paper on the screen */
        .paper-container {
            background: white;
            width: 210mm; 
            min-height: 297mm; 
            margin: 40px auto;
            padding: 20mm;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        /* Screen Styles (Colorful) */
        .header-title { color: #5170ff; font-weight: bold; letter-spacing: 1px; }
        .table th { background-color: #f4f6ff !important; color: #333; }
        .comments-box { border: 1px solid #dee2e6; height: 150px; margin-top: 10px; border-radius: 5px; }
        .theme-text { color: #5170ff; }
        .header-border { border-bottom: 2px solid #5170ff; }

        /* THIS IS THE PRINT MAGIC: Forces Black & White */
        @media print {
            body { background: white; margin: 0; padding: 0; }
            .paper-container { width: 100%; box-shadow: none; margin: 0; padding: 0; }
            .no-print { display: none !important; } 
            @page { margin: 15mm; size: A4; }
            
            /* Force all text and borders to black */
            * {
                color: #000 !important;
                text-shadow: none !important;
                background: transparent !important;
            }
            
            /* Keep table borders visible but black */
            .table th, .table td { border-color: #000 !important; }
            
            /* Turn the logo grayscale */
            .print-logo { filter: grayscale(100%); }
            
            /* Make the header border solid black */
            .header-border { border-bottom: 2px solid #000 !important; }
            
            /* Make the comments box outline black */
            .comments-box { border: 1px solid #000 !important; }
        }
    </style>
</head>
<body>

    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-primary px-5 py-2 fw-bold shadow-sm" style="background-color: #5170ff; border: none; border-radius: 10px;">
            🖨️ Print / Save as PDF
        </button>
        <button onclick="window.close()" class="btn btn-outline-secondary ms-2 fw-bold">Close Tab</button>
    </div>

    <div class="paper-container">
        
        <div class="text-center header-border pb-3 mb-4">
            <img src="Assets/icore_logo.png" alt="ICore Tech Logo" width="90" class="mb-2 print-logo">
            <h1 class="header-title mb-0">ICORE TECH</h1>
            <h4 class="text-muted text-uppercase mt-1" style="font-size: 14pt;">Inventory Management Report</h4>
        </div>

        <div class="row mb-4">
            <div class="col-6">
                <p class="mb-1"><strong>Prepared by:</strong> <?php echo $staff_name; ?></p>
                <p class="mb-0"><strong>Date:</strong> <?php echo $current_date; ?></p>
            </div>
        </div>

        <h5 class="fw-bold theme-text mt-4">Stock Availability</h5>
        <table class="table table-bordered mb-4 border-dark">
            <thead>
                <tr>
                    <th>Total Products</th>
                    <th>Total Quantity</th>
                    <th>Low Stock</th>
                    <th>Out of Stock</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center fw-bold fs-5"><?php echo $total_products; ?></td>
                    <td class="text-center fw-bold fs-5"><?php echo number_format($total_qty); ?></td>
                    <td class="text-center fw-bold fs-5 text-warning"><?php echo $low_stock; ?></td>
                    <td class="text-center fw-bold fs-5 text-danger"><?php echo $out_stock; ?></td>
                </tr>
            </tbody>
        </table>

        <h5 class="fw-bold theme-text mt-4">Inventory Overview</h5>
        <table class="table table-bordered table-sm mb-4 border-dark">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Supplier</th>
                    <th class="text-center">Quantity</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $res = $conn->query("SELECT * FROM stocks ORDER BY category ASC, stock_name ASC");
                while($row = $res->fetch_assoc()) {
                    $status = htmlspecialchars($row['status']);
                    echo "<tr>";
                    echo "<td>".htmlspecialchars($row['stock_name'])."</td>";
                    echo "<td>".htmlspecialchars($row['category'])."</td>";
                    echo "<td>".htmlspecialchars($row['supplier'])."</td>";
                    echo "<td class='text-center fw-bold'>".htmlspecialchars($row['quantity'])."</td>";
                    echo "<td class='text-center'>$status</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>

        <h5 class="fw-bold theme-text mt-4">Comments / Notes:</h5>
        <div class="comments-box"></div>

    </div>

</body>
</html>