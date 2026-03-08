<?php
$customers = mysqli_query($conn, "SELECT c.*, COUNT(s.id) as total_purchases, COALESCE(SUM(s.total_amount), 0) as total_spent FROM customers c LEFT JOIN sales s ON c.id = s.customer_id GROUP BY c.id ORDER BY c.name ASC");
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="color: #2c5f2d;">👥 Customer Records</h2>
        <button class="btn btn-primary" onclick="openModal('addCustomerModal')">+ Add New Customer</button>
    </div>
    
    <table>
        <tr>
            <th>Name</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Total Purchases</th>
            <th>Total Spent</th>
            <th>Registered</th>
            <th>Actions</th>
        </tr>
        <?php while ($customer = mysqli_fetch_assoc($customers)): ?>
        <tr>
            <td><?= htmlspecialchars($customer['name']) ?></td>
            <td><?= htmlspecialchars($customer['phone']) ?></td>
            <td><?= htmlspecialchars($customer['address']) ?></td>
            <td><?= $customer['total_purchases'] ?></td>
            <td><?= format_currency($customer['total_spent']) ?></td>
            <td><?= format_date($customer['created_at']) ?></td>
            <td>
                <a href="?delete=customers&id=<?= $customer['id'] ?>&return=customers" class="btn btn-danger" onclick="return confirm('Delete this customer?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- Add Customer Modal -->
<div id="addCustomerModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('addCustomerModal')">&times;</span>
        <h2 style="margin-bottom: 20px; color: #2c5f2d;">Add New Customer</h2>
        <form method="POST">
            <div class="form-group">
                <label>Customer Name *</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="07XXXXXXXX">
            </div>
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" rows="3"></textarea>
            </div>
            <button type="submit" name="add_customer" class="btn btn-primary">Add Customer</button>
        </form>
    </div>
</div>