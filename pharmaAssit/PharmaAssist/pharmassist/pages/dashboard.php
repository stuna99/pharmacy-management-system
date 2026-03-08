<?php
// Get statistics
$total_drugs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM drugs"))['count'];
$low_stock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM drugs WHERE quantity < 50"))['count'];
$total_customers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM customers"))['count'];
$today_sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_amount), 0) as total FROM sales WHERE DATE(sale_date) = CURDATE()"))['total'];
$month_sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_amount), 0) as total FROM sales WHERE MONTH(sale_date) = MONTH(CURDATE()) AND YEAR(sale_date) = YEAR(CURDATE())"))['total'];

// Expiring drugs (within 3 months)
$expiring = mysqli_query($conn, "SELECT d.*, s.name as supplier_name FROM drugs d LEFT JOIN suppliers s ON d.supplier_id = s.id WHERE d.expiry_date <= DATE_ADD(CURDATE(), INTERVAL 3 MONTH) AND d.expiry_date >= CURDATE() ORDER BY d.expiry_date ASC LIMIT 5");

// Low stock drugs
$low_stock_drugs = mysqli_query($conn, "SELECT d.*, s.name as supplier_name FROM drugs d LEFT JOIN suppliers s ON d.supplier_id = s.id WHERE d.quantity < 50 ORDER BY d.quantity ASC LIMIT 5");

// Recent sales
$recent_sales = mysqli_query($conn, "SELECT s.*, c.name as customer_name FROM sales s LEFT JOIN customers c ON s.customer_id = c.id ORDER BY s.sale_date DESC LIMIT 5");
?>

<div class="stats">
    <div class="stat-card">
        <p>Total Drugs</p>
        <h3><?= $total_drugs ?></h3>
    </div>
    <div class="stat-card">
        <p>Low Stock Items</p>
        <h3><?= $low_stock ?></h3>
    </div>
    <div class="stat-card">
        <p>Total Customers</p>
        <h3><?= $total_customers ?></h3>
    </div>
    <div class="stat-card">
        <p>Today's Sales</p>
        <h3><?= format_currency($today_sales) ?></h3>
    </div>
    <div class="stat-card">
        <p>Month's Sales</p>
        <h3><?= format_currency($month_sales) ?></h3>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px;">
    <div class="card">
        <h2 style="margin-bottom: 15px; color: #2c5f2d;">⚠️ Low Stock Alert</h2>
        <?php if (mysqli_num_rows($low_stock_drugs) > 0): ?>
            <table>
                <tr>
                    <th>Drug Name</th>
                    <th>Quantity</th>
                    <th>Status</th>
                </tr>
                <?php while ($drug = mysqli_fetch_assoc($low_stock_drugs)): ?>
                <tr>
                    <td><?= htmlspecialchars($drug['name']) ?></td>
                    <td><?= $drug['quantity'] ?></td>
                    <td>
                        <?php if ($drug['quantity'] < 20): ?>
                            <span class="badge badge-danger">Critical</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Low</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p style="color: #28a745;">✓ All drugs are well stocked!</p>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2 style="margin-bottom: 15px; color: #2c5f2d;">📅 Expiring Soon</h2>
        <?php if (mysqli_num_rows($expiring) > 0): ?>
            <table>
                <tr>
                    <th>Drug Name</th>
                    <th>Expiry Date</th>
                    <th>Days Left</th>
                </tr>
                <?php while ($drug = mysqli_fetch_assoc($expiring)): 
                    $days = floor((strtotime($drug['expiry_date']) - time()) / 86400);
                ?>
                <tr>
                    <td><?= htmlspecialchars($drug['name']) ?></td>
                    <td><?= format_date($drug['expiry_date']) ?></td>
                    <td>
                        <?php if ($days < 30): ?>
                            <span class="badge badge-danger"><?= $days ?> days</span>
                        <?php else: ?>
                            <span class="badge badge-warning"><?= $days ?> days</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p style="color: #28a745;">✓ No drugs expiring soon!</p>
        <?php endif; ?>
    </div>
</div>

<div class="card" style="margin-top: 20px;">
    <h2 style="margin-bottom: 15px; color: #2c5f2d;">🧾 Recent Sales</h2>
    <?php if (mysqli_num_rows($recent_sales) > 0): ?>
        <table>
            <tr>
                <th>Receipt #</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Payment</th>
                <th>Date</th>
            </tr>
            <?php while ($sale = mysqli_fetch_assoc($recent_sales)): ?>
            <tr>
                <td>#<?= $sale['id'] ?></td>
                <td><?= htmlspecialchars($sale['customer_name']) ?></td>
                <td><?= format_currency($sale['total_amount']) ?></td>
                <td><?= $sale['payment_method'] ?></td>
                <td><?= date('d/m/Y H:i', strtotime($sale['sale_date'])) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No sales recorded yet.</p>
    <?php endif; ?>
</div>