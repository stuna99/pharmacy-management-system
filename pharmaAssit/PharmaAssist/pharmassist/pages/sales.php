<?php
$sales = mysqli_query($conn, "SELECT s.*, c.name as customer_name FROM sales s LEFT JOIN customers c ON s.customer_id = c.id ORDER BY s.sale_date DESC");
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="color: #2c5f2d;">💰 Sales History</h2>
        <a href="index.php?page=pos" class="btn btn-primary">+ New Sale</a>
    </div>
    
    <table>
        <tr>
            <th>Receipt #</th>
            <th>Customer</th>
            <th>Items</th>
            <th>Total Amount</th>
            <th>Payment Method</th>
            <th>Date & Time</th>
            <th>Actions</th>
        </tr>
        <?php while ($sale = mysqli_fetch_assoc($sales)): 
            $items = mysqli_query($conn, "SELECT si.*, d.name as drug_name FROM sale_items si JOIN drugs d ON si.drug_id = d.id WHERE si.sale_id = {$sale['id']}");
            $item_count = mysqli_num_rows($items);
        ?>
        <tr>
            <td><strong>#<?= $sale['id'] ?></strong></td>
            <td><?= htmlspecialchars($sale['customer_name']) ?></td>
            <td><?= $item_count ?> item(s)</td>
            <td><strong><?= format_currency($sale['total_amount']) ?></strong></td>
            <td><?= $sale['payment_method'] ?></td>
            <td><?= date('d/m/Y H:i', strtotime($sale['sale_date'])) ?></td>
            <td>
                <button class="btn btn-secondary" onclick="viewReceipt(<?= $sale['id'] ?>)">View Receipt</button>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- Receipt Modal -->
<div id="receiptModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('receiptModal')">&times;</span>
        <div id="receiptContent"></div>
        <button onclick="window.print()" class="btn btn-primary" style="margin-top: 20px;">🖨️ Print Receipt</button>
    </div>
</div>

<script>
function viewReceipt(saleId) {
    fetch('receipt.php?id=' + saleId)
        .then(response => response.text())
        .then(data => {
            document.getElementById('receiptContent').innerHTML = data;
            openModal('receiptModal');
        });
}
</script>