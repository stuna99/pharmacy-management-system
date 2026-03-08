<?php
$drugs = mysqli_query($conn, "SELECT * FROM drugs WHERE quantity > 0 ORDER BY name ASC");
$customers = mysqli_query($conn, "SELECT * FROM customers ORDER BY name ASC");
?>

<div class="card">
    <h2 style="margin-bottom: 20px; color: #2c5f2d;">🛒 Point of Sale - New Sale</h2>
    
    <form method="POST" id="saleForm">
        <div class="form-group">
            <label>Customer *</label>
            <select name="customer_id" required>
                <?php while ($customer = mysqli_fetch_assoc($customers)): ?>
                    <option value="<?= $customer['id'] ?>"><?= htmlspecialchars($customer['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Payment Method *</label>
            <select name="payment_method" required>
                <option value="Cash">Cash</option>
                <option value="Mobile Money">Mobile Money (MTN/Airtel)</option>
                <option value="Card">Card</option>
            </select>
        </div>
        
        <h3 style="margin: 20px 0; color: #2c5f2d;">Items</h3>
        
        <div id="itemsContainer">
            <div class="item-row" style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr auto; gap: 10px; margin-bottom: 10px; align-items: end;">
                <div class="form-group" style="margin: 0;">
                    <label>Drug</label>
                    <select name="drug_id[]" onchange="updatePrice(this)" required>
                        <option value="">Select Drug</option>
                        <?php 
                        mysqli_data_seek($drugs, 0);
                        while ($drug = mysqli_fetch_assoc($drugs)): 
                        ?>
                            <option value="<?= $drug['id'] ?>" data-price="<?= $drug['selling_price'] ?>" data-stock="<?= $drug['quantity'] ?>">
                                <?= htmlspecialchars($drug['name']) ?> (Stock: <?= $drug['quantity'] ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group" style="margin: 0;">
                    <label>Quantity</label>
                    <input type="number" name="quantity[]" min="1" value="1" onchange="updateTotal()" required>
                </div>
                <div class="form-group" style="margin: 0;">
                    <label>Unit Price</label>
                    <input type="text" class="unit-price" readonly>
                </div>
                <div class="form-group" style="margin: 0;">
                    <label>Subtotal</label>
                    <input type="text" class="subtotal" readonly>
                </div>
                <div>
                    <label>&nbsp;</label>
                    <button type="button" class="btn btn-danger" onclick="removeItem(this)" style="margin-top: 5px;">Remove</button>
                </div>
            </div>
        </div>
        
        <button type="button" class="btn btn-secondary" onclick="addItem()">+ Add Item</button>
        
        <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 5px;">
            <h3 style="color: #2c5f2d;">Total: <span id="grandTotal">UGX 0</span></h3>
        </div>
        
        <button type="submit" name="process_sale" class="btn btn-primary" style="margin-top: 20px; width: 100%; padding: 15px; font-size: 18px;">Complete Sale</button>
    </form>
</div>

<script>
let drugOptions = `<?php 
    mysqli_data_seek($drugs, 0);
    while ($drug = mysqli_fetch_assoc($drugs)): 
?>
<option value="<?= $drug['id'] ?>" data-price="<?= $drug['selling_price'] ?>" data-stock="<?= $drug['quantity'] ?>">
    <?= htmlspecialchars($drug['name']) ?> (Stock: <?= $drug['quantity'] ?>)
</option>
<?php endwhile; ?>`;

function addItem() {
    const container = document.getElementById('itemsContainer');
    const newItem = document.createElement('div');
    newItem.className = 'item-row';
    newItem.style.cssText = 'display: grid; grid-template-columns: 2fr 1fr 1fr 1fr auto; gap: 10px; margin-bottom: 10px; align-items: end;';
    newItem.innerHTML = `
        <div class="form-group" style="margin: 0;">
            <select name="drug_id[]" onchange="updatePrice(this)">
                <option value="">Select Drug</option>
                ${drugOptions}
            </select>
        </div>
        <div class="form-group" style="margin: 0;">
            <input type="number" name="quantity[]" min="1" value="1" onchange="updateTotal()">
        </div>
        <div class="form-group" style="margin: 0;">
            <input type="text" class="unit-price" readonly>
        </div>
        <div class="form-group" style="margin: 0;">
            <input type="text" class="subtotal" readonly>
        </div>
        <div>
            <button type="button" class="btn btn-danger" onclick="removeItem(this)">Remove</button>
        </div>
    `;
    container.appendChild(newItem);
}

function removeItem(btn) {
    if (document.querySelectorAll('.item-row').length > 1) {
        btn.closest('.item-row').remove();
        updateTotal();
    } else {
        alert('At least one item is required!');
    }
}

function updatePrice(select) {
    const row = select.closest('.item-row');
    const option = select.options[select.selectedIndex];
    const price = option.dataset.price || 0;
    const stock = option.dataset.stock || 0;
    const qtyInput = row.querySelector('input[name="quantity[]"]');
    
    row.querySelector('.unit-price').value = 'UGX ' + parseFloat(price).toLocaleString();
    qtyInput.max = stock;
    
    updateTotal();
}

function updateTotal() {
    let total = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const select = row.querySelector('select[name="drug_id[]"]');
        const qty = parseFloat(row.querySelector('input[name="quantity[]"]').value) || 0;
        const option = select.options[select.selectedIndex];
        const price = parseFloat(option.dataset.price) || 0;
        const subtotal = price * qty;
        
        row.querySelector('.subtotal').value = 'UGX ' + subtotal.toLocaleString();
        total += subtotal;
    });
    
    document.getElementById('grandTotal').textContent = 'UGX ' + total.toLocaleString();
}

document.getElementById('saleForm').addEventListener('submit', function(e) {
    const items = document.querySelectorAll('.item-row');
    let hasValidItem = false;
    
    items.forEach(row => {
        const drugId = row.querySelector('select[name="drug_id[]"]').value;
        const qty = parseFloat(row.querySelector('input[name="quantity[]"]').value);
        if (drugId && qty > 0) {
            hasValidItem = true;
        }
    });
    
    if (!hasValidItem) {
        e.preventDefault();
        alert('Please add at least one valid item!');
    }
});
</script>