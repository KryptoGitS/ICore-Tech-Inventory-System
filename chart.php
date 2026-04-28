<?php
session_start();
if (!isset($_SESSION['admin_name'])) { header("Location: login.php"); exit(); }
include 'db_connection.php';

// Fetch Categories for the Dropdown
$cat_res = $conn->query("SELECT DISTINCT category FROM stocks");
$categories = [];
while($row = $cat_res->fetch_assoc()) { $categories[] = $row['category']; }

// Fetch All Stock Data for JavaScript Filtering
$stock_res = $conn->query("SELECT stock_name, quantity, category FROM stocks");
$names = []; $qtys = []; $item_cats = [];
while($row = $stock_res->fetch_assoc()){
    $names[] = $row['stock_name'];
    $qtys[] = $row['quantity'];
    $item_cats[] = $row['category'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ICore Tech - Analytics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f2f5; }
        #sideBarWrapper { min-width: 250px; width: 250px; min-height: 100vh; background: white; border-right: 1px solid #dee2e6; }
        .nav-link { color: #495057; font-weight: 500; padding: 12px 20px; border-radius: 8px; margin: 4px 10px; text-decoration: none; display: flex; align-items: center; }
        .nav-link:hover, .nav-link.active { background-color: #5170ff; color: white !important; }
        .nav-link img { width: 24px; margin-right: 10px; filter: grayscale(1); }
        .nav-link.active img, .nav-link:hover img { filter: brightness(0) invert(1); }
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
            <div class="py-4 text-center"><img src="Assets/icore_logo.png" width="80"></div>
            <nav class="nav flex-column">
                    <a class="nav-link" href="index.php"><img src="Assets/homeIcon.png"> Home</a>
                    <a class="nav-link" href="stock.php"><img src="Assets/stockIcon.png"> Stocks</a>
                    <a class="nav-link" href="chart.php"><img src="Assets/chartIcon.png"> Chart</a>
                    <a class="nav-link" href="supplier.php"><img src="Assets/supplierIcon.png"> Suppliers</a>
                    <a class="nav-link" href="item.php"><img src="Assets/itemsIcon.png"> Items</a>
                    
                    <hr class="mx-3 my-2 text-muted">
                    <a class="nav-link text-danger" href="logout.php" onclick="return confirm('Are you sure you want to log out?')">
                        <img src="Assets/userIcon.png" style="filter: invert(44%) sepia(91%) saturate(1243%) hue-rotate(330deg) brightness(95%) contrast(107%);"> Logout
                    </a>
                </nav>
            </nav>
        </div>

        <main class="flex-grow-1 p-4">
            <h2 class="fw-bold mb-4">Inventory Analytics</h2>
            
            <div class="card border-0 shadow-sm mb-4 p-3">
                <label class="small fw-bold text-muted mb-2">Filter by Category</label>
                <select id="catFilter" class="form-select w-auto border-light bg-light" onchange="updateCharts()">
                    <option value="All">All Categories</option>
                    <?php foreach($categories as $c): ?>
                        <option value="<?php echo $c; ?>"><?php echo $c; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row g-4">
                <div class="col-lg-12">
                    <div class="card border-0 shadow-sm p-4" style="border-radius:15px; min-height: 400px;">
                        <canvas id="stockChart"></canvas>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const allNames = <?php echo json_encode($names); ?>;
        const allQtys = <?php echo json_encode($qtys); ?>;
        const allCats = <?php echo json_encode($item_cats); ?>;
        let myChart;

        function updateCharts() {
            const filter = document.getElementById('catFilter').value;
            let filteredLabels = [];
            let filteredData = [];

            for (let i = 0; i < allNames.length; i++) {
                if (filter === "All" || allCats[i] === filter) {
                    filteredLabels.push(allNames[i]);
                    filteredData.push(allQtys[i]);
                }
            }

            if (myChart) myChart.destroy();

            const ctx = document.getElementById('stockChart').getContext('2d');
            myChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: filteredLabels,
                    datasets: [{
                        label: 'Quantity on Hand',
                        data: filteredData,
                        backgroundColor: '#5170ff'
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        document.addEventListener("DOMContentLoaded", updateCharts);
    </script>
</body>
</html>