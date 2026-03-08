<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    die('Invalid receipt');
}

$sale_id = $_GET['id'];
$sale = mysqli_fetch_assoc(mysqli_query($conn, "SELECT s.*, c.name as customer_name, c.phone as customer_phone FROM sales s LEFT JOIN customers c ON s.customer_id = c.id WHERE s.id = $sale_id"));

if (!$sale) {
    die('Receipt not found');
}

$items = mysqli_query($conn, "SELECT si.*, d.name as drug_name FROM sale_items si JOIN drugs d ON si.drug_id = d.id WHERE si.sale_id = $sale_id");
?>

<div style="max-width: 400px; margin: 0 auto; font-family: 'Courier New', monospace;">
    <div style="text-align: center; border-bottom: 2px dashed #333; padding-bottom: 15px; margin-bottom: 15px;">
        <h2 style="margin: 0; color: #2c5f2d;">🏥 PharmAssist</h2>
        <p style="margin: 5px 0; font-size: 12px;">Uganda Pharmacy Management</p>
        <p style="margin: 5px 0; font-size: 12px;">Kampala, Uganda</p>
        <p style="margin: 5px 0; font-size: 12px;">Tel: 0700-000-000</p>
    </div>
    
    <div style="margin-bottom: 15px;">
        <p style="margin: 5px 0;"><strong>Receipt #:</strong> <?= $sale['id'] ?></p>
        <p style="margin: 5px 0;"><strong>Date:</strong> <?= date('d/m/Y H:i', strtotime($sale['sale_date'])) ?></p>
        <p style="margin: 5px 0;"><strong>Customer:</strong> <?= htmlspecialchars($sale['customer_name']) ?></p>
        <?php if ($sale['customer_phone']): ?>
        <p style="margin: 5px 0;"><strong>Phone:</strong> <?= htmlspecialchars($sale['customer_phone']) ?></p>
        <?php endif; ?>
        <p style="margin: 5px 0;"><strong>Payment:</strong> <?= $sale['payment_method'] ?></p>
    </div>
    
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
        <tr style="border-bottom: 1px solid #333;">
            <th style="text-align: left; padding: 5px;">Item</th>
            <th style="text-align: center; padding: 5px;">Qty</th>
            <th style="text-align: right; padding: 5px;">Price</th>
            <th style="text-align: right; padding: 5px;">Total</th>
        </tr>
        <?php while ($item = mysqli_fetch_assoc($items)): ?>
        <tr>
            <td style="padding: 5px; font-size: 12px;"><?= htmlspecialchars($item['drug_name']) ?></td>
            <td style="text-align: center; padding: 5px; font-size: 12px;"><?= $item['quantity'] ?></td>
            <td style="text-align: right; padding: 5px; font-size: 12px;"><?= number_format($item['unit_price'], 0) ?></td>
            <td style="text-align: right; padding: 5px; font-size: 12px;"><?= number_format($item['subtotal'], 0) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    
    <div style="border-top: 2px solid #333; padding-top: 10px;">
        <p style="text-align: right; font-size: 18px; margin: 0;"><strong>TOTAL: UGX <?= number_format($sale['total_amount'], 0) ?></strong></p>
    </div>
    
    <div style="text-align: center; margin-top: 20px; border-top: 2px dashed #333; padding-top: 15px;">
        <p style="font-size: 11px; margin: 5px 0;">Thank you for your business!</p>
        <p style="font-size: 11px; margin: 5px 0;">Get well soon!</p>
        <p style="font-size: 11px; margin: 5px 0;">Powered by PharmAssist</p>
    </div>
</div>