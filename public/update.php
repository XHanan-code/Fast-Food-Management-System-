<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/db.php';

// Get product ID
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch product details
$query = "SELECT p.*, c.category_name FROM products p 
          LEFT JOIN categories c ON p.category_id = c.category_id 
          WHERE p.product_id = $product_id";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $category_name = $_POST['category_name'];
    
    // Find or create category
    $cat_query = "SELECT category_id FROM categories WHERE category_name = '$category_name'";
    $cat_result = mysqli_query($conn, $cat_query);
    
    if (mysqli_num_rows($cat_result) > 0) {
        $cat_row = mysqli_fetch_assoc($cat_result);
        $category_id = $cat_row['category_id'];
    } else {
        mysqli_query($conn, "INSERT INTO categories (category_name) VALUES ('$category_name')");
        $category_id = mysqli_insert_id($conn);
    }
    
    // Update product
    $update_query = "UPDATE products SET 
                     product_name = '$product_name', 
                     price = '$price', 
                     category_id = '$category_id' 
                     WHERE product_id = $product_id";
    
    if (mysqli_query($conn, $update_query)) {
        header("Location: index.php?message=Product updated successfully!");
        exit();
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ff7e5f, #feb47b);
            margin: 0;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        
        h1 {
            color: #e74c3c;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            background: white !important;
        }
        
        input[type="text"]:focus,
        input[type="number"]:focus {
            border-color: #e74c3c;
            outline: none;
        }
        
        .btn-submit {
            background: #f39c12;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
        }
        
        .btn-submit:hover {
            background: #e67e22;
        }
        
        .btn-back {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Product</h1>
        
        <a href="index.php" class="btn-back">← Back</a>
        
        <?php if(isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="product_name" 
                       value="<?php echo $product['product_name']; ?>"
                       required>
            </div>
            
            <div class="form-group">
                <label>Price (Rs)</label>
                <input type="number" name="price" 
                       value="<?php echo $product['price']; ?>"
                       step="0.01" min="0.01" required>
            </div>
            
            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category_name" 
                       value="<?php echo $product['category_name']; ?>"
                       required>
            </div>
            
            <button type="submit" class="btn-submit">Update Product</button>
        </form>
    </div>
    
    <script>
        // Make sure all inputs are editable
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input');
            inputs.forEach(input => {
                // Remove any disabled/readonly attributes
                input.removeAttribute('disabled');
                input.removeAttribute('readonly');
                
                // Force editable style
                input.style.backgroundColor = 'white';
                input.style.color = 'black';
                input.style.cursor = 'text';
            });
            
            // Test if inputs are editable
            console.log('Testing input editability:');
            inputs.forEach((input, index) => {
                console.log(`Input ${index}:`, {
                    disabled: input.disabled,
                    readOnly: input.readOnly,
                    value: input.value
                });
            });
        });
    </script>
</body>
</html>