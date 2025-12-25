<?php
include '../config/db.php';

// Check if product ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php?error=Invalid product ID");
    exit();
}

$product_id = intval($_GET['id']);

// Fetch product details for confirmation
$query = "SELECT * FROM products WHERE product_id = $product_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php?error=Product not found");
    exit();
}

$product = mysqli_fetch_assoc($result);

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $delete_query = "DELETE FROM products WHERE product_id = $product_id";
    
    if (mysqli_query($conn, $delete_query)) {
        header("Location: index.php?message=Product deleted successfully!");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ff7e5f, #feb47b);
            margin: 0;
            padding: 20px;
        }
        
        .container {
            max-width: 500px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .warning-icon {
            font-size: 60px;
            color: #e74c3c;
            margin-bottom: 20px;
        }
        
        .product-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
        }
        
        .product-info p {
            margin: 10px 0;
        }
        
        .product-info strong {
            color: #333;
        }
        
        .buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-delete {
            background: #e74c3c;
            color: white;
        }
        
        .btn-delete:hover {
            background: #c0392b;
        }
        
        .btn-cancel {
            background: #95a5a6;
            color: white;
        }
        
        .btn-cancel:hover {
            background: #7f8c8d;
        }
        
        h2 {
            color: #e74c3c;
            margin-bottom: 20px;
        }
        
        .warning {
            background: #ffeaa7;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #fdcb6e;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="warning-icon">⚠️</div>
        <h2>Delete Product</h2>
        
        <div class="warning">
            <strong>Warning:</strong> This action cannot be undone. The product will be permanently deleted.
        </div>
        
        <div class="product-info">
            <p><strong>Product ID:</strong> #<?php echo $product['product_id']; ?></p>
            <p><strong>Product Name:</strong> <?php echo htmlspecialchars($product['product_name']); ?></p>
            <p><strong>Price:</strong> Rs <?php echo number_format($product['price'], 2); ?></p>
        </div>
        
        <form method="POST" action="">
            <div class="buttons">
                <a href="index.php" class="btn btn-cancel">Cancel</a>
                <button type="submit" class="btn btn-delete" 
                        onclick="return confirm('Are you absolutely sure?')">
                    Delete Permanently
                </button>
            </div>
        </form>
    </div>
</body>
</html>