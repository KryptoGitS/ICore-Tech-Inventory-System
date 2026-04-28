<?php
session_start();
if (!isset($_SESSION['admin_name'])) { header("Location: login.php"); exit(); }
include 'db_connection.php'; 

// A safe helper to catch exact database errors
function getCountSafe($conn, $query, $column) {
    $result = $conn->query($query);
    if ($result === false) {
        // This stops the page and tells you EXACTLY what is missing
        die("<div style='color:red; padding:20px; font-family:sans-serif;'><strong>Database Error:</strong> " . $conn->error . "<br><strong>Query:</strong> " . $query . "</div>");
    }
    $row = $result->fetch_assoc();
    return $row[$column] ?? 0;
}

// Get dynamic counts safely
$total_products = getCountSafe($conn, "SELECT COUNT(*) as total FROM stocks", 'total');
$total_qty = getCountSafe($conn, "SELECT SUM(quantity) as total_qty FROM stocks", 'total_qty');
$low_stock = getCountSafe($conn, "SELECT COUNT(*) as low FROM stocks WHERE status = 'Low Stock'", 'low');
$out_stock = getCountSafe($conn, "SELECT COUNT(*) as out_count FROM stocks WHERE status = 'Out of Stock'", 'out_count');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ICore Tech - Stock Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f2f5; overflow-x: hidden; }
        #sideBarWrapper { min-width: 250px; width: 250px; min-height: 100vh; background: white; border-right: 1px solid #dee2e6; }
        .nav-link { color: #495057; font-weight: 500; padding: 12px 20px; border-radius: 8px; margin: 4px 10px; display: flex; align-items: center; text-decoration: none; }
        .nav-link:hover, .nav-link.active { background-color: #5170ff; color: white !important; }
        .nav-link img { width: 24px; margin-right: 10px; filter: grayscale(1); }
        .nav-link.active img, .nav-link:hover img { filter: brightness(0) invert(1); }
        .stat-card { border: none; border-radius: 15px; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>

      <nav class="navbar navbar-dark sticky-top shadow-sm" style="background-color: #5170ff;">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="Assets/icore_logo.png" alt="Logo" width="40" height="30" class="me-2">
                <span class="fw-bold">ICore Tech</span>
            </a>
            
        <div class="text-white small">
                Welcome, <strong><?php echo $_SESSION['user_role']; ?></strong> (<?php echo $_SESSION['admin_name']; ?>)
                </nav>
            </div>
        </div>
    </nav>

    <div class="d-flex">
        <div id="sideBarWrapper" class="shadow-sm">
            <div class="py-4 text-center"><img src="Assets/icore_logo.png" width="80"></div>
            <nav class="nav flex-column">
                <a class="nav-link" href="index.php"><img src="Assets/homeIcon.png"> Home</a>
                <a class="nav-link active" href="stock.php"><img src="Assets/stockIcon.png"> Stocks</a>
                <a class="nav-link" href="chart.php"><img src="Assets/chartIcon.png"> Chart</a>
                <a class="nav-link" href="supplier.php"><img src="Assets/supplierIcon.png"> Suppliers</a>
                <a class="nav-link" href="item.php"><img src="Assets/itemsIcon.png"> Items</a>
                <hr class="mx-3 my-2 text-muted">
                <a class="nav-link text-danger" href="logout.php"><img src="Assets/userIcon.png" style="filter: invert(44%);"> Logout</a>
            </nav>
        </div>

        <main class="flex-grow-1 p-4">
            <div class="row align-items-center mb-4">
                <div class="col">
                    <h2 class="fw-bold text-dark">Stock Inventory</h2>
                    <p class="text-muted">Monitor your hardware supplies. (Use the Items tab to register new products).</p>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card stat-card shadow-sm h-100 border-0">
                        <div class="card-body d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3"><img src="Assets/productIcon.png" width="30"></div>
                            <div><small class="text-muted d-block">Total Products</small><span class="h4 fw-bold"><?php echo $total_products; ?></span></div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card stat-card shadow-sm h-100 border-0">
                        <div class="card-body d-flex align-items-center">
                            <div class="bg-info bg-opacity-10 p-3 rounded-circle me-3"><img src="Assets/list.png" width="30"></div>
                            <div><small class="text-muted d-block">Total Quantity</small><span class="h4 fw-bold"><?php echo number_format($total_qty); ?></span></div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card stat-card shadow-sm h-100 border-start border-warning border-4">
                        <div class="card-body d-flex align-items-center">
                            <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3"><img src="Assets/orangeWarningSign.png" width="30"></div>
                            <div><small class="text-muted d-block">Low Stock</small><span class="h4 fw-bold text-warning"><?php echo $low_stock; ?></span></div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card stat-card shadow-sm h-100 border-start border-danger border-4">
                        <div class="card-body d-flex align-items-center">
                            <div class="bg-danger bg-opacity-10 p-3 rounded-circle me-3"><img src="Assets/redWarningSign.png" width="30"></div>
                            <div><small class="text-muted d-block">Out of Stock</small><span class="h4 fw-bold text-danger"><?php echo $out_stock; ?></span></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-4" style="border-radius:15px;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Quantity</th>
                                <th>Status</th>
                                <th>Supplier Name</th>
                                <th>Supplier Contact</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            // SQL JOIN to pull the email from the suppliers table into the stocks table
                            $sql = "
                                SELECT 
                                    stocks.stock_name, stocks.category, stocks.quantity, stocks.status, 
                                    stocks.supplier, suppliers.email 
                                FROM stocks 
                                LEFT JOIN suppliers ON stocks.supplier = suppliers.supplier_name 
                                ORDER BY stocks.stock_name ASC
                            "; 
                            $result = $conn->query($sql);

                            if ($result && $result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    $status = htmlspecialchars($row['status']);
                                    $badgeClass = 'bg-success-subtle text-success'; 
                                    
                                    if ($status == 'Low Stock') $badgeClass = 'bg-warning-subtle text-warning';
                                    elseif ($status == 'Out of Stock') $badgeClass = 'bg-danger-subtle text-danger';

                                    echo "<tr>";
                                    echo "<td class='fw-bold text-dark'>" . htmlspecialchars($row['stock_name']) . "</td>";
                                    echo "<td><span class='badge bg-light text-dark border'>" . htmlspecialchars($row['category']) . "</span></td>";
                                    echo "<td class='fw-bold' style='font-size: 1.1rem;'>" . htmlspecialchars($row['quantity']) . "</td>";
                                    echo "<td><span class='badge rounded-pill $badgeClass border'>$status</span></td>";
                                    echo "<td><span class='fw-bold text-primary'>" . htmlspecialchars($row['supplier']) . "</span></td>";
                                    
                                    // Make the email a clickable link for quick contacting!
                                    $email = htmlspecialchars($row['email'] ?? 'N/A');
                                    if ($email !== 'N/A') {
                                        echo "<td><a href='mailto:$email' class='text-decoration-none'>$email</a></td>";
                                    } else {
                                        echo "<td class='text-muted'>$email</td>";
                                    }
                                    
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-center py-4 text-muted'>No stock items found in the database.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>