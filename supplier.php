<?php
session_start();
if (!isset($_SESSION['admin_name'])) { header("Location: login.php"); exit(); }
include 'db_connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ICore Tech - Supplier Directory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f2f5; overflow-x: hidden; }
        #sideBarWrapper { min-width: 250px; width: 250px; min-height: 100vh; background: white; border-right: 1px solid #dee2e6; }
        .nav-link { color: #495057; font-weight: 500; padding: 12px 20px; border-radius: 8px; margin: 4px 10px; display: flex; align-items: center; text-decoration: none; }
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
                </nav>
            </div>
        </div>
    </nav>

    <div class="d-flex">
        <div id="sideBarWrapper" class="shadow-sm">
            <div class="py-4 text-center"><img src="Assets/icore_logo.png" width="80"></div>
            <nav class="nav flex-column">
                <a class="nav-link" href="index.php"><img src="Assets/homeIcon.png"> Home</a>
                <a class="nav-link" href="stock.php"><img src="Assets/stockIcon.png"> Stocks</a>
                <a class="nav-link" href="chart.php"><img src="Assets/chartIcon.png"> Chart</a>
                <a class="nav-link active" href="supplier.php"><img src="Assets/supplierIcon.png"> Suppliers</a>
                <a class="nav-link" href="item.php"><img src="Assets/itemsIcon.png"> Items</a>
                <hr class="mx-3 my-2 text-muted">
                <a class="nav-link text-danger" href="logout.php"><img src="Assets/userIcon.png" style="filter: invert(44%);"> Logout</a>
            </nav>
        </div>

        <main class="flex-grow-1 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark">Supplier Directory</h2>
                    <p class="text-muted mb-0">A complete list of registered partners. (To register a new supplier, please use the Items menu).</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-4" style="border-radius:15px;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Company Name</th>
                                <th>Contact Person</th>
                                <th>Email Address</th>
                                <th>Physical Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $res = $conn->query("SELECT * FROM suppliers ORDER BY supplier_name ASC");
                            
                            if ($res && $res->num_rows > 0) {
                                while($row = $res->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td class='fw-bold text-primary'>".htmlspecialchars($row['supplier_name'])."</td>";
                                    echo "<td>".htmlspecialchars($row['contact_name'])."</td>";
                                    
                                    // Make the email clickable
                                    $email = htmlspecialchars($row['email']);
                                    echo "<td><a href='mailto:$email' class='text-decoration-none'>$email</a></td>";
                                    
                                    echo "<td class='text-muted'>".htmlspecialchars($row['address'])."</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center py-4 text-muted'>No suppliers registered yet.</td></tr>";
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