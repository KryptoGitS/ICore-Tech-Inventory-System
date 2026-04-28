<?php
session_start(); 

// 2. Redirect to login if the user isn't logged in at all
if (!isset($_SESSION['admin_name'])) {
    header("Location: login.php");
    exit();
}

include 'db_connection.php';

// 3. Fetch Data for the Dashboard
// Total unique product names
$total_products = $conn->query("SELECT COUNT(*) as total FROM stocks")->fetch_assoc()['total'];

// Total quantity of all items combined
$total_qty_result = $conn->query("SELECT SUM(quantity) as total_qty FROM stocks")->fetch_assoc();
$total_qty = $total_qty_result['total_qty'] ?? 0;

// Items that need attention (Low Stock)
$low_stock = $conn->query("SELECT COUNT(*) as low FROM stocks WHERE status = 'Low Stock'")->fetch_assoc()['low'];

// Fetch User Count (Only if Admin)
$user_count = 0;
if ($_SESSION['user_role'] == 'Admin') {
    $user_res = $conn->query("SELECT COUNT(*) as u_total FROM users");
    $user_count = ($user_res) ? $user_res->fetch_assoc()['u_total'] : 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICore Tech - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f2f5; overflow-x: hidden; }
        #sideBarWrapper { min-width: 250px; width: 250px; min-height: 100vh; background-color: #ffffff; border-right: 1px solid #dee2e6; }
        .nav-link { color: #495057; font-weight: 500; padding: 12px 20px; border-radius: 8px; margin: 4px 10px; text-decoration: none; display: flex; align-items: center; }
        .nav-link:hover, .nav-link.active { background-color: #5170ff; color: white !important; }
        .nav-link img { width: 24px; margin-right: 10px; filter: grayscale(1); }
        .nav-link.active img, .nav-link:hover img { filter: brightness(0) invert(1); }
        .stat-card { border: none; border-radius: 15px; transition: transform 0.2s; box-shadow: 0 4px 12px rgba(0,0,0,0.05); text-decoration: none; color: inherit; background: white; display: flex; flex-direction: column; align-items: center; padding: 30px 10px; }
        .stat-card:hover { transform: translateY(-5px); color: #5170ff; }
        .icon-box { background-color: #f8faff; padding: 15px; border-radius: 12px; margin-bottom: 10px; }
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
            </div>
        </div>
    </nav>

    <div class="d-flex">
        <div id="sideBarWrapper" class="d-none d-md-block shadow-sm">
            <div class="py-4 text-center">
                <img src="Assets/icore_logo.png" alt="logo" width="80">
            </div>
            <nav class="nav flex-column">
                <a class="nav-link active" href="index.php"><img src="Assets/homeIcon.png"> Home</a>
                <a class="nav-link" href="stock.php"><img src="Assets/stockIcon.png"> Stocks</a>
                <a class="nav-link" href="chart.php"><img src="Assets/chartIcon.png"> Chart</a>
                <a class="nav-link" href="supplier.php"><img src="Assets/supplierIcon.png"> Suppliers</a>
                <a class="nav-link" href="item.php"><img src="Assets/itemsIcon.png"> Items</a>
                
                <hr class="mx-3 my-2 text-muted">
                <a class="nav-link text-danger" href="logout.php" onclick="return confirm('Are you sure you want to log out?')">
                    <img src="Assets/userIcon.png" style="filter: invert(44%) sepia(91%) saturate(1243%) hue-rotate(330deg) brightness(95%) contrast(107%);"> Logout
                </a>
            </nav>
        </div>

        <main class="flex-grow-1 p-4">
            <div class="mb-4">
                <h2 class="fw-bold text-dark">Dashboard</h2>
                <p class="text-muted">Inventory Summary Reports</p>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card stat-card p-3 border-0 border-start border-primary border-4" style="align-items: flex-start;">
                        <big class="text-muted">Total Stock Quantity</big>
                        <h4 class="fw-bold mb-2"><?php echo number_format($total_qty); ?> Items</h4>
                    </div>
                </div>

                <?php if($_SESSION['user_role'] == 'Admin'): ?>
                <div class="col-md-4">
                    <div class="card stat-card p-3 border-0 border-start border-success border-4" style="align-items: flex-start;">
                        <big class="text-muted">Registered Admin/Staff</big>
                        <h4 class="fw-bold mb-0"><?php echo $user_count; ?> Accounts</h4>
                    </div>
                </div>
                <?php endif; ?>

                <?php if($_SESSION['user_role'] == 'Staff'): ?>
                <div class="col-md-4">
                    <div class="card stat-card p-3 border-0 border-start border-info border-4" style="align-items: flex-start;">
                        <big class="text-muted">Inventory Reports</big>
                        <div class="d-flex w-100 justify-content-between align-items-center mt-2">
                            <h5 class="fw-bold mb-0">Generate PDF</h5>
                            <a href="report_print.php" target="_blank" class="btn btn-sm btn-primary shadow-sm" style="border-radius: 8px; background-color: #5170ff; border: none;">
                                🖨️ Print
                            </a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="col-md-4">
                    <div class="card stat-card p-3 border-0 border-start border-warning border-4" style="align-items: flex-start;">
                        <big class="text-muted">Attention Needed</big>
                        <h4 class="fw-bold mb-2 text-warning"><?php echo $low_stock; ?> Low Stock Items</h4>
                    </div>
                </div>
            </div>

            <hr>

            <div class="mt-4">
                <h4 class="fw-bold mb-4">Quick Navigation</h4>
                <div class="row g-4 text-center">
                    <div class="col-6 col-lg-3">
                        <a href="stock.php" class="stat-card">
                            <div class="icon-box"><img src="Assets/stockIcon.png" width="40"></div>
                            <h6 class="fw-bold mb-0">Monitoring</h6>
                        </a>
                    </div>
                    <div class="col-6 col-lg-3">
                        <a href="chart.php" class="stat-card">
                            <div class="icon-box"><img src="Assets/chartIcon.png" width="40"></div>
                            <h6 class="fw-bold mb-0">Analytics</h6>
                        </a>
                    </div>
                    <div class="col-6 col-lg-3">
                        <a href="item.php" class="stat-card">
                            <div class="icon-box"><img src="Assets/itemsIcon.png" width="40"></div>
                            <h6 class="fw-bold mb-0"><?php echo ($_SESSION['user_role'] == 'Admin') ? 'Manage Items' : 'View Catalog'; ?></h6>
                        </a>
                    </div>
                    <div class="col-6 col-lg-3">
                        <a href="logout.php" class="stat-card" onclick="return confirm('Are you sure you want to log out?')">
                            <div class="icon-box"><img src="Assets/userIcon.png" width="40" style="filter: invert(44%) sepia(91%) saturate(1243%) hue-rotate(330deg) brightness(95%) contrast(107%);"></div>
                            <h6 class="fw-bold mb-0 text-danger">Logout</h6>
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>