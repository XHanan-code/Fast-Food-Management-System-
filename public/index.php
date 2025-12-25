<?php
include '../config/db.php';

// Fetch products with category names
$query = "SELECT p.product_id, p.product_name, p.price, c.category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.category_id 
          ORDER BY p.product_id ASC";
$result = mysqli_query($conn, $query);

// Check for success message from create.php
$message = '';
if (isset($_GET['message'])) {
    $message = $_GET['message'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Fast Food Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #ff7e5f, #feb47b);
        }
        .container {
            width: 90%;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo h1 {
            font-size: 48px;
            color: #e74c3c;
            font-weight: 700;
        }
        .add-btn {
            text-align: center;
            margin-bottom: 20px;
        }
        .add-btn a {
            background: #27ae60;
            color: #fff;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            font-size: 16px;
            transition: 0.3s;
        }
        .add-btn a:hover {
            background: #1e8449;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: #e74c3c;
            color: #fff;
            padding: 15px;
            font-size: 18px;
        }
        td {
            padding: 12px;
            text-align: center;
            font-size: 16px;
            border-bottom: 1px solid #f2f2f2;
        }
        tr:hover {
            background: #fdecea;
        }
        td i {
            color: #e67e22;
        }
        /* Message styling */
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
            animation: fadeIn 0.5s ease-in-out;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        /* Animation for message */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Action buttons */
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .btn-edit {
            background: #3498db;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-edit:hover {
            background: #2980b9;
        }
        .btn-delete {
            background: #e74c3c;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-delete:hover {
            background: #c0392b;
        }
        .price-cell {
            font-weight: 600;
            color: #2c3e50;
        }
        .price-cell i {
            margin-right: 5px;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
            font-size: 18px;
        }
        .empty-state i {
            font-size: 48px;
            color: #bdc3c7;
            margin-bottom: 20px;
            display: block;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="logo">
        <h1>🍔 Fast Food Management System 🍟</h1>
    </div>

    <!-- Display success message -->
    <?php if ($message): ?>
        <div class="message success">
            ✅ <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="add-btn">
        <a href="create.php">➕ Add New Food</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Price (Rs)</th>
            <th>Actions</th>
        </tr>
        
        <?php 
        if (mysqli_num_rows($result) > 0):
            while($row = mysqli_fetch_assoc($result)): 
        ?>
        <tr>
            <td>#<?= $row['product_id'] ?></td>
            <td><?= htmlspecialchars($row['product_name']) ?></td>
            <td><?= $row['category_name'] ?? 'Uncategorized' ?></td>
            <td class="price-cell">
                <i>Pkr</i><?= number_format($row['price'], 2) ?>
            </td>
            <td>
                <div class="action-buttons">
                    <a href="update.php?id=<?= $row['product_id'] ?>" class="btn-edit">✏️ Edit</a>
                    <a href="delete.php?id=<?= $row['product_id'] ?>" 
                       class="btn-delete" 
                       onclick="return confirm('Are you sure you want to delete this item?')">🗑️ Delete</a>
                </div>
            </td>
        </tr>
        <?php 
            endwhile;
        else: 
        ?>
        <tr>
            <td colspan="5">
                <div class="empty-state">
                    <i>🍕</i>
                    <p>No food items found. Click "Add New Food" to get started!</p>
                </div>
            </td>
        </tr>
        <?php endif; ?>
    </table>
    
    <?php 
    // Display record count
    $count_query = "SELECT COUNT(*) as total FROM products";
    $count_result = mysqli_query($conn, $count_query);
    $count_row = mysqli_fetch_assoc($count_result);
    ?>
    <div style="margin-top: 20px; text-align: center; color: #7f8c8d; font-size: 14px;">
        Total Products: <strong><?= $count_row['total'] ?></strong>
    </div>
</div>

<script>
// Auto-hide success message after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const message = document.querySelector('.message');
    if (message) {
        setTimeout(() => {
            message.style.opacity = '0';
            message.style.transition = 'opacity 0.5s';
            setTimeout(() => {
                message.style.display = 'none';
            }, 500);
        }, 5000);
    }
    
    // Add animation to table rows
    const tableRows = document.querySelectorAll('table tr');
    tableRows.forEach((row, index) => {
        row.style.animationDelay = `${index * 0.05}s`;
        row.style.animation = 'fadeIn 0.3s ease-in-out';
    });
});
</script>
</body>
</html>