<?php
session_start();
if (!isset($_SESSION['admin_name'])) { header("Location: login.php"); exit(); }
include 'db_connection.php'; 

// Handle Delete Request
if(isset($_GET['delete']) && $_SESSION['user_role'] == 'Admin'){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM items WHERE id=$id");
    header("Location: item.php?status=deleted");
    exit();
}

// Fetch existing suppliers for the dropdown
$supplier_list = $conn->query("SELECT supplier_name FROM suppliers ORDER BY supplier_name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ICore Tech - Master Catalog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f2f5; overflow-x: hidden; }
        #sideBarWrapper { min-width: 250px; width: 250px; min-height: 100vh; background: white; border-right: 1px solid #dee2e6; }
        .nav-link { color: #495057; font-weight: 500; padding: 12px 20px; border-radius: 8px; margin: 4px 10px; display: flex; align-items: center; text-decoration: none; }
        .nav-link:hover, .nav-link.active { background-color: #5170ff; color: white !important; }
        .nav-link img { width: 24px; margin-right: 10px; filter: grayscale(1); }
        .nav-link.active img, .nav-link:hover img { filter: brightness(0) invert(1); }
        
        /* Custom Dual-Pane Modal Styling */
        .modal-split-left { background-color: #ffffff; padding: 40px; }
        .modal-split-right { background-color: #5170ff; padding: 40px; color: #ffffff; }
        .modal-split-right .form-label { color: #e2e8f0; }
        .modal-split-right .form-control, .modal-split-right .form-select {
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
        }
        .modal-split-right .form-control::placeholder { color: rgba(255, 255, 255, 0.6); }
        .modal-split-right .form-control:focus, .modal-split-right .form-select:focus {
            background-color: rgba(255, 255, 255, 0.2);
            border-color: white;
            box-shadow: none;
            color: white;
        }
        /* Ensure dropdown options are readable */
        .modal-split-right .form-select option { color: #333; background: white; }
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
                <a class="nav-link" href="supplier.php"><img src="Assets/supplierIcon.png"> Suppliers</a>
                <a class="nav-link active" href="item.php"><img src="Assets/itemsIcon.png"> Items</a>
                <hr class="mx-3 my-2 text-muted">
                <a class="nav-link text-danger" href="logout.php"><img src="Assets/userIcon.png" style="filter: invert(44%);"> Logout</a>
            </nav>
        </div>

        <main class="flex-grow-1 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold">Master Catalog</h2>
                    <p class="text-muted mb-0">Manage all items and suppliers from this panel.</p>
                </div>
                <?php if($_SESSION['user_role'] == 'Admin'): ?>
                   <div>
                        <button class="btn btn-primary shadow-sm px-4 py-2" data-bs-toggle="modal" data-bs-target="#dualEntryModal" style="background-color: #5170ff; border:none; border-radius:10px; font-weight: 500;">
                            + Register Data
                        </button>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card border-0 shadow-sm p-4" style="border-radius:15px;">
                <h5 class="fw-bold mb-4">Master Item & Supplier Catalog</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Supplier Name</th>
                                <th>Supplier Email</th>
                                <?php if($_SESSION['user_role'] == 'Admin'): ?> <th class="text-center">Action</th> <?php endif; ?>
                            </tr>
                        </thead>
                       <tbody>
                            <?php 
                            // Unified SQL Query for the table
                            $query = "
                                SELECT 
                                    items.id, items.product_name, items.category, items.price, 
                                    items.supplier, suppliers.email, stocks.quantity 
                                FROM items 
                                LEFT JOIN suppliers ON items.supplier = suppliers.supplier_name 
                                LEFT JOIN stocks ON items.product_name = stocks.stock_name
                                ORDER BY items.id DESC
                            ";
                            $res = $conn->query($query);
                            
                            // The While Loop STARTS here
                            while($row = $res->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td class='fw-bold text-dark'>".htmlspecialchars($row['product_name'])."</td>";
                                echo "<td><span class='badge bg-light text-dark border'>".htmlspecialchars($row['category'])."</span></td>";
                                echo "<td>₱".number_format($row['price'], 2)."</td>";
                                echo "<td>".htmlspecialchars($row['supplier'])."</td>";
                                echo "<td>".htmlspecialchars($row['email'] ?? 'N/A')."</td>";
                                
                                // Print buttons IF they are an Admin
                                if($_SESSION['user_role'] == 'Admin') {
                                    
                                    $safe_name = htmlspecialchars(addslashes($row['product_name']));
                                    $qty = $row['quantity'] ?? 0;
                                    
                                    echo "<td class='text-center'>
                                            <button class='btn btn-sm btn-outline-secondary me-1' 
                                                data-bs-toggle='modal' 
                                                data-bs-target='#editItemModal'
                                                onclick='fillEditModal(".$row['id'].", \"$safe_name\", ".$row['price'].", $qty)'>Edit</button>
                                            <a href='item.php?delete=".$row['id']."' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Are you sure you want to delete this item?\")'>Delete</a>
                                          </td>";
                                } 
                                
                                echo "</tr>"; // Closes the HTML row
                            } // The While Loop ENDS here!
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div class="modal fade" id="dualEntryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" style="transition: all 0.3s ease;">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
                <div class="row g-0">
                    
                    <div class="col-md-5 modal-split-left" id="supplierPane" style="transition: all 0.3s ease;">
                        <h4 class="fw-bold mb-4" style="color: #5170ff;">1. Register Supplier</h4>
                        <form action="process_supplier_entry.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Company Name</label>
                                <input type="text" name="supplier_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Contact Person</label>
                                <input type="text" name="contact_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Email Address</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted">Physical Address</label>
                                <textarea name="address" class="form-control" rows="2" required></textarea>
                            </div>
                            <button type="submit" name="submit_supplier" class="btn btn-outline-primary w-100 fw-bold rounded-pill mb-3">Save Supplier Data</button>
                        </form>
                        
                        <hr class="text-muted">
                        <div class="text-center mt-3">
                            <p class="small text-muted mb-2">Supplier already exists?</p>
                            <button type="button" class="btn btn-light btn-sm border rounded-pill px-4 text-muted" onclick="skipToItem()">
                                Skip to Item Details ➔
                            </button>
                        </div>
                    </div>

                    <div class="col-md-7 modal-split-right position-relative" id="itemPane" style="transition: all 0.3s ease;">
                        <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-4" data-bs-dismiss="modal"></button>
                        
                        <button type="button" class="btn btn-sm btn-outline-light rounded-pill mb-3" id="backBtn" style="display: none;" onclick="backToSupplier()">
                            ← Wait, I need to add a Supplier
                        </button>

                        <h4 class="fw-bold mb-4 text-white">2. Register Item Details</h4>
                        <form action="process_master_entry.php" method="POST">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Product Name</label>
                                    <input type="text" name="product_name" class="form-control" placeholder="e.g. RAM" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Category</label>
                                    <input type="text" name="category" class="form-control" placeholder="e.g. Computer Parts" required>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Price (PHP)</label>
                                    <input type="number" name="price" class="form-control" step="0.01" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Initial Qty</label>
                                    <input type="number" name="qty" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Select Supplier</label>
                                    <select name="supplier_name" class="form-select" required>
                                        <option value="" disabled selected>Choose...</option>
                                        <?php 
                                        $supplier_list->data_seek(0);
                                        while($s = $supplier_list->fetch_assoc()): ?>
                                            <option value="<?php echo htmlspecialchars($s['supplier_name']); ?>"><?php echo htmlspecialchars($s['supplier_name']); ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                            </div>
                            <br>
                            <button type="submit" name="submit" class="btn bg-white w-100 fw-bold rounded-pill mt-2" style="color: #5170ff;">Push to Inventory</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editItemModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 15px;">
                <form action="process_edit_entry.php" method="POST">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title fw-bold text-dark">Update Item Info</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" name="item_id" id="edit_id">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Product Name (Read Only)</label>
                            <input type="text" name="product_name" id="edit_name" class="form-control bg-light" readonly>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-primary">Update Price (₱)</label>
                                <input type="number" name="price" id="edit_price" class="form-control" step="0.01" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-success">Update Quantity</label>
                                <input type="number" name="qty" id="edit_qty" class="form-control" required>
                            </div>
                        </div>
                        <p class="small text-muted mt-3 mb-0">Note: The system will automatically recalculate the status based on the new quantity.</p>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" name="update_item" class="btn btn-primary w-100 fw-bold rounded-pill" style="background-color: #5170ff;">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function fillEditModal(id, name, price, qty) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_price').value = price;
            document.getElementById('edit_qty').value = qty;
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    
    
    <script>
        function skipToItem() {
            // Hide the Supplier side
            document.getElementById('supplierPane').style.display = 'none';
            // Expand the Item side to full width
            let itemPane = document.getElementById('itemPane');
            itemPane.classList.remove('col-md-7');
            itemPane.classList.add('col-12');
            // Show the Back button
            document.getElementById('backBtn').style.display = 'inline-block';
        }

        function backToSupplier() {
            // Show the Supplier side again
            document.getElementById('supplierPane').style.display = 'block';
            // Shrink the Item side back to its original size
            let itemPane = document.getElementById('itemPane');
            itemPane.classList.remove('col-12');
            itemPane.classList.add('col-md-7');
            // Hide the Back button
            document.getElementById('backBtn').style.display = 'none';
        }
    </script>
</body>
</html>