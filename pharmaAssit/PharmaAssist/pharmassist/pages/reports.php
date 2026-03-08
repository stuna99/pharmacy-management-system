<?php
// Sales analytics
$today_sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count, COALESCE(SUM(total_amount), 0) as total FROM sales WHERE DATE(sale_date) = CURDATE()"));
$week_sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count, COALESCE(SUM(total_amount), 0) as total FROM sales WHERE YEARWEEK(sale_date) = YEARWEEK(CURDATE())"));
$month_sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count, COALESCE(SUM(total_amount), 0) as total FROM sales WHERE MONTH(sale_date) = MONTH(CURDATE()) AND YEAR(sale_date) = YEAR(CURDATE())"));
$year_sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count, COALESCE(SUM(total_amount), 0) as total FROM sales WHERE YEAR(sale_date) = YEAR(CURDATE())"));

// Top selling drugs
$top_drugs = mysqli_query($conn, "SELECT d.name, SUM(si.quantity) as total_sold, SUM(si.subtotal) as revenue FROM sale_items si JOIN drugs d ON si.drug_id = d.id GROUP BY si.drug_id ORDER BY total_sold DESC LIMIT 10");

// Monthly revenue trend
$monthly_trend = mysqli_query($conn, "SELECT DATE_FORMAT(sale_date, '%b %Y') as month, SUM(total_amount) as revenue FROM sales WHERE sale_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) GROUP BY YEAR(sale_date), MONTH(sale_date) ORDER BY sale_date ASC");

// Payment methods
$payment_stats = mysqli_query($conn, "SELECT payment_method, COUNT(*) as count, SUM(total_amount) as total FROM sales GROUP BY payment_method");
?>

<div class="card">
    <h2 style="margin-bottom: 20px; color: #2c5f2d;">📈 Sales Analytics & Reports</h2>
    
    <div class="stats">
        <div class="stat-card">
            <p>Today's Sales</p>
            <h3><?= format_currency($today_sales['total']) ?></h3>
            <small><?= $today_sales['count'] ?> transaction(s)</small>
        </div>
        <div class="stat-card">
            <p>This Week</p>
            <h3><?= format_currency($week_sales['total']) ?></h3>
            <small><?= $week_sales['count'] ?> transaction(s)</small>
        </div>
        <div class="stat-card">
            <p>This Month</p>
            <h3><?= format_currency($month_sales['total']) ?></h3>
            <small><?= $month_sales['count'] ?> transaction(s)</small>
        </div>
        <div class="stat-card">
            <p>This Year</p>
            <h3><?= format_currency($year_sales['total']) ?></h3>
            <small><?= $year_sales['count'] ?> transaction(s)</small>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 20px; margin-top: 20px;">
    <div class="card">
        <h3 style="margin-bottom: 15px; color: #2c5f2d;">🏆 Top Selling Drugs</h3>
        <table>
            <tr>
                <th>Drug Name</th>
                <th>Units Sold</th>
                <th>Revenue</th>
            </tr>
            <?php while ($drug = mysqli_fetch_assoc($top_drugs)): ?>
            <tr>
                <td><?= htmlspecialchars($drug['name']) ?></td>
                <td><?= $drug['total_sold'] ?></td>
                <td><?= format_currency($drug['revenue']) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <div class="card">
        <h3 style="margin-bottom: 15px; color: #2c5f2d;">💳 Payment Methods</h3>
        <table>
            <tr>
                <th>Method</th>
                <th>Transactions</th>
                <th>Total Amount</th>
            </tr>
            <?php while ($payment = mysqli_fetch_assoc($payment_stats)): ?>
            <tr>
                <td><?= $payment['payment_method'] ?></td>
                <td><?= $payment['count'] ?></td>
                <td><?= format_currency($payment['total']) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<div class="card" style="margin-top: 20px;">
    <h3 style="margin-bottom: 15px; color: #2c5f2d;">📊 Revenue Trend (Last 6 Months)</h3>
    <table>
        <tr>
            <th>Month</th>
            <th>Revenue</th>
        </tr>
        <?php while ($trend = mysqli_fetch_assoc($monthly_trend)): ?>
        <tr>
            <td><?= $trend['month'] ?></td>
            <td><?= format_currency($trend['revenue']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>