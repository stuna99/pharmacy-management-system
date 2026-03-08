<?php
$drugs = mysqli_query($conn, "SELECT d.*, s.name as supplier_name FROM drugs d LEFT JOIN suppliers s ON d.supplier_id = s.id ORDER BY d.name ASC");
$suppliers = mysqli_query($conn, "SELECT * FROM suppliers ORDER BY name ASC");
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="color: #2c5f2d;">💊 Drug Inventory</h2>
        <button class="btn btn-primary" onclick="openModal('addModal')">+ Add New Drug</button>
    </div>
    
    <table>
        <tr>
            <th>Drug Name</th>
            <th>Generic Name</th>
            <th>Supplier</th>
            <th>Batch #</th>
            <th>Quantity</th>
            <th>Unit Price</th>
            <th>Selling Price</th>
            <th>Expiry Date</th>
            <th>Actions</th>
        </tr>
        <?php while ($drug = mysqli_fetch_assoc($drugs)): ?>
        <tr>
            <td><?= htmlspecialchars($drug['name']) ?></td>
            <td><?= htmlspecialchars($drug['generic_name']) ?></td>
            <td><?= htmlspecialchars($drug['supplier_name']) ?></td>
            <td><?= htmlspecialchars($drug['batch_number']) ?></td>
            <td>
                <?= $drug['quantity'] ?>
                <?php if ($drug['quantity'] < 20): ?>
                    <span class="badge badge-danger">Critical</span>
                <?php elseif ($drug['quantity'] < 50): ?>
                    <span class="badge badge-warning">Low</span>
                <?php endif; ?>
            </td>
            <td><?= format_currency($drug['unit_price']) ?></td>
            <td><?= format_currency($drug['selling_price']) ?></td>
            <td><?= format_date($drug['expiry_date']) ?></td>
            <td>
                <button class="btn btn-secondary" onclick="editDrug(<?= $drug['id'] ?>, '<?= addslashes($drug['name']) ?>', '<?= addslashes($drug['generic_name']) ?>', <?= $drug['supplier_id'] ?>, '<?= $drug['batch_number'] ?>', <?= $drug['quantity'] ?>, <?= $drug['unit_price'] ?>, <?= $drug['selling_price'] ?>, '<?= $drug['expiry_date'] ?>')">Edit</button>
                <a href="?delete=drugs&id=<?= $drug['id'] ?>&return=inventory" class="btn btn-danger" onclick="return confirm('Delete this drug?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- Add Drug Modal -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('addModal')">&times;</span>
        <h2 style="margin-bottom: 20px; color: #2c5f2d;">Add New Drug</h2>
        <form method="POST">
            <div class="form-group">
                <label>Drug Name *</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Generic Name</label>
                <input type="text" name="generic_name">
            </div>
            <div class="form-group">
                <label>Supplier *</label>
                <select name="supplier_id" required>
                    <option value="">Select Supplier</option>
                    <?php 
                    mysqli_data_seek($suppliers, 0);
                    while ($sup = mysqli_fetch_assoc($suppliers)): 
                    ?>
                        <option value="<?= $sup['id'] ?>"><?= htmlspecialchars($sup['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Batch Number *</label>
                <input type="text" name="batch_number" required>
            </div>
            <div class="form-group">
                <label>Quantity *</label>
                <input type="number" name="quantity" required min="0">
            </div>
            <div class="form-group">
                <label>Unit Price (UGX) *</label>
                <input type="number" name="unit_price" required min="0" step="0.01">
            </div>
            <div class="form-group">
                <label>Selling Price (UGX) *</label>
                <input type="number" name="selling_price" required min="0" step="0.01">
            </div>
            <div class="form-group">
                <label>Expiry Date *</label>
                <input type="date" name="expiry_date" required>
            </div>
            <button type="submit" name="add_drug" class="btn btn-primary">Add Drug</button>
        </form>
    </div>
</div>

<!-- Edit Drug Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('editModal')">&times;</span>
        <h2 style="margin-bottom: 20px; color: #2c5f2d;">Edit Drug</h2>
        <form method="POST">
            <input type="hidden" name="drug_id" id="edit_drug_id">
            <div class="form-group">
                <label>Drug Name *</label>
                <input type="text" name="name" id="edit_name" required>
            </div>
            <div class="form-group">
                <label>Generic Name</label>
                <input type="text" name="generic_name" id="edit_generic_name">
            </div>
            <div class="form-group">
                <label>Supplier *</label>
                <select name="supplier_id" id="edit_supplier_id" required>
                    <?php 
                    mysqli_data_seek($suppliers, 0);
                    while ($sup = mysqli_fetch_assoc($suppliers)): 
                    ?>
                        <option value="<?= $sup['id'] ?>"><?= htmlspecialchars($sup['name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Batch Number *</label>
                <input type="text" name="batch_number" id="edit_batch_number" required>
            </div>
            <div class="form-group">
                <label>Quantity *</label>
                <input type="number" name="quantity" id="edit_quantity" required min="0">
            </div>
            <div class="form-group">
                <label>Unit Price (UGX) *</label>
                <input type="number" name="unit_price" id="edit_unit_price" required min="0" step="0.01">
            </div>
            <div class="form-group">
                <label>Selling Price (UGX) *</label>
                <input type="number" name="selling_price" id="edit_selling_price" required min="0" step="0.01">
            </div>
            <div class="form-group">
                <label>Expiry Date *</label>
                <input type="date" name="expiry_date" id="edit_expiry_date" required>
            </div>
            <button type="submit" name="update_drug" class="btn btn-primary">Update Drug</button>
        </form>
    </div>
</div>