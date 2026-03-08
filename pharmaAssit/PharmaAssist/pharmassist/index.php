<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Handle all POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Add Drug
    if (isset($_POST['add_drug'])) {
        $stmt = $conn->prepare("INSERT INTO drugs (name, generic_name, supplier_id, batch_number, quantity, unit_price, selling_price, expiry_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssissdds", $_POST['name'], $_POST['generic_name'], $_POST['supplier_id'], $_POST['batch_number'], $_POST['quantity'], $_POST['unit_price'], $_POST['selling_price'], $_POST['expiry_date']);
        $stmt->execute();
        header("Location: index.php?page=inventory&success=Drug added successfully");
        exit;
    }
    
    // Update Drug
    if (isset($_POST['update_drug'])) {
        $stmt = $conn->prepare("UPDATE drugs SET name=?, generic_name=?, supplier_id=?, batch_number=?, quantity=?, unit_price=?, selling_price=?, expiry_date=? WHERE id=?");
        $stmt->bind_param("ssissddsi", $_POST['name'], $_POST['generic_name'], $_POST['supplier_id'], $_POST['batch_number'], $_POST['quantity'], $_POST['unit_price'], $_POST['selling_price'], $_POST['expiry_date'], $_POST['drug_id']);
        $stmt->execute();
        header("Location: index.php?page=inventory&success=Drug updated successfully");
        exit;
    }
    
    // Add Supplier
    if (isset($_POST['add_supplier'])) {
        $stmt = $conn->prepare("INSERT INTO suppliers (name, contact, email, address) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $_POST['name'], $_POST['contact'], $_POST['email'], $_POST['address']);
        $stmt->execute();
        header("Location: index.php?page=suppliers&success=Supplier added successfully");
        exit;
    }
    
    // Add Customer
    if (isset($_POST['add_customer'])) {
        $stmt = $conn->prepare("INSERT INTO customers (name, phone, address) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $_POST['name'], $_POST['phone'], $_POST['address']);
        $stmt->execute();
        header("Location: index.php?page=customers&success=Customer added successfully");
        exit;
    }
    
    // Process Sale
    if (isset($_POST['process_sale'])) {
        $customer_id = $_POST['customer_id'];
        $payment_method = $_POST['payment_method'];
        $total = 0;
        
        // Calculate total
        foreach ($_POST['drug_id'] as $key => $drug_id) {
            if ($drug_id && $_POST['quantity'][$key] > 0) {
                $drug = mysqli_fetch_assoc(mysqli_query($conn, "SELECT selling_price FROM drugs WHERE id=$drug_id"));
                $total += $drug['selling_price'] * $_POST['quantity'][$key];
            }
        }
        
        // Insert sale
        $stmt = $conn->prepare("INSERT INTO sales (customer_id, total_amount, payment_method) VALUES (?, ?, ?)");
        $stmt->bind_param("ids", $customer_id, $total, $payment_method);
        $stmt->execute();
        $sale_id = $conn->insert_id;
        
        // Insert sale items and update inventory
        foreach ($_POST['drug_id'] as $key => $drug_id) {
            if ($drug_id && $_POST['quantity'][$key] > 0) {
                $qty = $_POST['quantity'][$key];
                $drug = mysqli_fetch_assoc(mysqli_query($conn, "SELECT selling_price, quantity FROM drugs WHERE id=$drug_id"));
                $price = $drug['selling_price'];
                $subtotal = $price * $qty;
                
                // Insert sale item
                $stmt = $conn->prepare("INSERT INTO sale_items (sale_id, drug_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("iiidd", $sale_id, $drug_id, $qty, $price, $subtotal);
                $stmt->execute();
                
                // Update inventory
                mysqli_query($conn, "UPDATE drugs SET quantity = quantity - $qty WHERE id = $drug_id");
            }
        }
        
        header("Location: index.php?page=sales&success=Sale completed - Receipt #$sale_id");
        exit;
    }
}

// Handle DELETE actions
if (isset($_GET['delete'])) {
    $table = $_GET['delete'];
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM $table WHERE id=$id");
    header("Location: index.php?page=" . $_GET['return']);
    exit;
}

// Get current page
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PharmAssist - Uganda Pharmacy Management</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .header { background: #2c5f2d; color: white; padding: 15px 30px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .header h1 { font-size: 24px; }
        .container { display: flex; min-height: calc(100vh - 60px); }
        .sidebar { width: 250px; background: white; padding: 20px; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
        .sidebar a { display: block; padding: 12px 15px; margin: 5px 0; text-decoration: none; color: #333; border-radius: 5px; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #2c5f2d; color: white; }
        .content { flex: 1; padding: 30px; }
        .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: linear-gradient(135deg, #2c5f2d 0%, #4a9d4f 100%); color: white; padding: 20px; border-radius: 8px; }
        .stat-card h3 { font-size: 32px; margin: 10px 0; }
        .stat-card p { opacity: 0.9; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; font-weight: 600; color: #2c5f2d; }
        tr:hover { background: #f8f9fa; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin: 5px; }
        .btn-primary { background: #2c5f2d; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn:hover { opacity: 0.9; }
        input, select, textarea { padding: 10px; border: 1px solid #ddd; border-radius: 5px; width: 100%; margin: 5px 0; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #333; }
        .alert { padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-warning { background: #fff3cd; color: #856404; border: 1px solid #ffeaa7; }
        .badge { padding: 5px 10px; border-radius: 3px; font-size: 12px; }
        .badge-danger { background: #dc3545; color: white; }
        .badge-warning { background: #ffc107; color: #333; }
        .badge-success { background: #28a745; color: white; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
        .modal-content { background: white; margin: 50px auto; padding: 30px; border-radius: 8px; max-width: 600px; max-height: 80vh; overflow-y: auto; }
        .close { float: right; font-size: 28px; cursor: pointer; color: #999; }
        .close:hover { color: #333; }
    </style>
</head>
<body>
    <div class="header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h1>🏥 PharmAssist A Pharmacy Management System</h1>
            <div style="color: white;">
                <span>👤 <?= htmlspecialchars($_SESSION['full_name']) ?></span>
                <a href="?logout=1" style="color: white; margin-left: 20px; text-decoration: none; background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 5px;">🚪 Logout</a>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="sidebar">
            <a href="index.php?page=dashboard" class="<?= $page == 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a>
            <a href="index.php?page=inventory" class="<?= $page == 'inventory' ? 'active' : '' ?>">💊 Drug Inventory</a>
            <a href="index.php?page=sales" class="<?= $page == 'sales' ? 'active' : '' ?>">💰 Sales</a>
            <a href="index.php?page=pos" class="<?= $page == 'pos' ? 'active' : '' ?>">🛒 New Sale (POS)</a>
            <a href="index.php?page=customers" class="<?= $page == 'customers' ? 'active' : '' ?>">👥 Customers</a>
            <a href="index.php?page=suppliers" class="<?= $page == 'suppliers' ? 'active' : '' ?>">🏭 Suppliers</a>
            <a href="index.php?page=reports" class="<?= $page == 'reports' ? 'active' : '' ?>">📈 Analytics</a>
            <hr style="margin: 15px 0; border: none; border-top: 1px solid #ddd;">
            <a href="register.php">👤 User Management</a>
        </div>
        
        <div class="content">
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
            <?php endif; ?>
            
            <?php
            // PAGE ROUTING
            switch($page) {
                case 'dashboard':
                    include 'pages/dashboard.php';
                    break;
                case 'inventory':
                    include 'pages/inventory.php';
                    break;
                case 'sales':
                    include 'pages/sales.php';
                    break;
                case 'pos':
                    include 'pages/pos.php';
                    break;
                case 'customers':
                    include 'pages/customers.php';
                    break;
                case 'suppliers':
                    include 'pages/suppliers.php';
                    break;
                case 'reports':
                    include 'pages/reports.php';
                    break;
                default:
                    include 'pages/dashboard.php';
            }
            ?>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).style.display = 'block';
        }
        
        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }
        
        function editDrug(id, name, generic, supplier, batch, qty, unit, selling, expiry) {
            document.getElementById('edit_drug_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_generic_name').value = generic;
            document.getElementById('edit_supplier_id').value = supplier;
            document.getElementById('edit_batch_number').value = batch;
            document.getElementById('edit_quantity').value = qty;
            document.getElementById('edit_unit_price').value = unit;
            document.getElementById('edit_selling_price').value = selling;
            document.getElementById('edit_expiry_date').value = expiry;
            openModal('editModal');
        }
        
        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>