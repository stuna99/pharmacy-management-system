<?php
$suppliers = mysqli_query($conn, "SELECT s.*, COUNT(d.id) as drug_count FROM suppliers s LEFT JOIN drugs d ON s.id = d.supplier_id GROUP BY s.id ORDER BY s.name ASC");
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="color: #2c5f2d;">🏭 Suppliers</h2>
        <button class="btn btn-primary" onclick="openModal('addSupplierModal')">+ Add New Supplier</button>
    </div>
    
    <table>
        <tr>
            <th>Supplier Name</th>
            <th>Contact</th>
            <th>Email</th>
            <th>Address</th>
            <th>Drugs Supplied</th>
            <th>Actions</th>
        </tr>
        <?php while ($supplier = mysqli_fetch_assoc($suppliers)): ?>
        <tr>
            <td><?= htmlspecialchars($supplier['name']) ?></td>
            <td><?= htmlspecialchars($supplier['contact']) ?></td>
            <td><?= htmlspecialchars($supplier['email']) ?></td>
            <td><?= htmlspecialchars($supplier['address']) ?></td>
            <td><?= $supplier['drug_count'] ?> drug(s)</td>
            <td>
                <a href="?delete=suppliers&id=<?= $supplier['id'] ?>&return=suppliers" class="btn btn-danger" onclick="return confirm('Delete this supplier?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- Add Supplier Modal -->
<div id="addSupplierModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('addSupplierModal')">&times;</span>
        <h2 style="margin-bottom: 20px; color: #2c5f2d;">Add New Supplier</h2>
        <form method="POST">
            <div class="form-group">
                <label>Supplier Name *</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" name="contact" placeholder="07XXXXXXXX">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email">
            </div>
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" rows="3"></textarea>
            </div>
            <button type="submit" name="add_supplier" class="btn btn-primary">Add Supplier</button>
        </form>
    </div>
</div>