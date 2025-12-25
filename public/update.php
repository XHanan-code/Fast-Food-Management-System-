<?php
include '../config/db.php';

// Check if product ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php?error=Invalid product ID");
    exit();
}

$product_id = mysqli_real_escape_string($conn, $_GET['id']);

// Fetch product details
$product_query = "SELECT p.*, c.category_name 
                  FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.category_id 
                  WHERE p.product_id = '$product_id'";
$product_result = mysqli_query($conn, $product_query);

if (mysqli_num_rows($product_result) == 0) {
    header("Location: index.php?error=Product not found");
    exit();
}

$product = mysqli_fetch_assoc($product_result);

// Handle form submission for update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    
    // Debug: Show what's being submitted
    // echo "Product Name: $product_name<br>";
    // echo "Price: $price<br>";
    // echo "Category: $category_name<br>";
    
    // Check if category exists
    $category_check = "SELECT category_id FROM categories WHERE LOWER(category_name) = LOWER('$category_name')";
    $category_result = mysqli_query($conn, $category_check);
    
    if (mysqli_num_rows($category_result) > 0) {
        // Category exists, get its ID
        $category_row = mysqli_fetch_assoc($category_result);
        $category_id = $category_row['category_id'];
    } else {
        // Category doesn't exist, create new category
        $insert_category = "INSERT INTO categories (category_name) VALUES ('$category_name')";
        if (mysqli_query($conn, $insert_category)) {
            $category_id = mysqli_insert_id($conn);
        } else {
            $error = "Error creating category: " . mysqli_error($conn);
        }
    }
    
    // If no error occurred with category, update product
    if (!isset($error)) {
        $update_query = "UPDATE products 
                         SET product_name = '$product_name', 
                             price = '$price', 
                             category_id = '$category_id' 
                         WHERE product_id = '$product_id'";
        
        if (mysqli_query($conn, $update_query)) {
            // Redirect to index page after successful update
            header("Location: index.php?message=Product updated successfully!");
            exit();
        } else {
            $error = "Error updating product: " . mysqli_error($conn);
        }
    }
}

// Fetch all existing categories for suggestions
$categories_query = "SELECT DISTINCT category_name FROM categories ORDER BY category_name";
$categories_result = mysqli_query($conn, $categories_query);
$existing_categories = [];
while($cat = mysqli_fetch_assoc($categories_result)) {
    $existing_categories[] = $cat['category_name'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product - Fast Food Management</title>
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
            max-width: 600px;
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
            font-size: 36px;
            color: #e74c3c;
            font-weight: 700;
        }
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        .btn-back {
            background: #3498db;
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-back:hover {
            background: #2980b9;
        }
        .btn-delete {
            background: #e74c3c;
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-delete:hover {
            background: #c0392b;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            font-family: 'Montserrat', sans-serif;
            transition: border-color 0.3s;
            background: #fff !important;
        }
        .form-group input:focus {
            border-color: #e74c3c;
            outline: none;
            box-shadow: 0 0 5px rgba(231, 76, 60, 0.3);
        }
        .form-group input:disabled {
            background: #f5f5f5 !important;
            cursor: not-allowed;
        }
        .btn-submit {
            background: #f39c12;
            color: white;
            padding: 14px 25px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: 0.3s;
            margin-top: 20px;
        }
        .btn-submit:hover {
            background: #e67e22;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .message {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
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
        .required {
            color: #e74c3c;
        }
        .hint {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 5px;
            font-style: italic;
        }
        .category-suggestions {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 10px;
            margin-top: 10px;
        }
        .category-suggestions h4 {
            margin: 0 0 8px 0;
            font-size: 14px;
            color: #495057;
        }
        .suggestion-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .tag {
            background: #e9ecef;
            color: #495057;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .tag:hover {
            background: #007bff;
            color: white;
            transform: scale(1.05);
        }
        .product-id-display {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .product-id-display span {
            background: white;
            color: #e74c3c;
            padding: 3px 10px;
            border-radius: 20px;
            margin-left: 5px;
        }
        .form-header {
            color: #2c3e50;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .form-header h2 {
            margin: 0;
            font-size: 24px;
        }
        .debug-info {
            background: #f1f8e9;
            border: 1px solid #c5e1a5;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-family: monospace;
            font-size: 12px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="logo">
        <h1>✏️ Edit Food Item</h1>
    </div>

    <div class="product-id-display">
        Editing Product: <span>#<?php echo $product['product_id']; ?></span>
    </div>

    <div class="action-buttons">
        <a href="index.php" class="btn-back">← Back to Products</a>
        <a href="delete.php?id=<?php echo $product['product_id']; ?>" 
           class="btn-delete" 
           onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">
           🗑️ Delete Product
        </a>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="message error">
            <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="message error">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <!-- Debug Info (Remove in production) -->
    <!-- <div class="debug-info">
        <strong>Debug Info:</strong><br>
        Product ID: <?php echo $product['product_id']; ?><br>
        Product Name: <?php echo $product['product_name']; ?><br>
        Price: <?php echo $product['price']; ?><br>
        Category: <?php echo $product['category_name']; ?>
    </div> -->

    <div class="form-header">
        <h2>Product Information</h2>
    </div>

    <form method="POST" action="" id="productForm">
        <!-- Hidden field to preserve product ID -->
        <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
        
        <div class="form-group">
            <label for="product_name">Product Name <span class="required">*</span></label>
            <input type="text" id="product_name" name="product_name" required 
                   value="<?php echo htmlspecialchars($product['product_name']); ?>"
                   placeholder="Enter product name"
                   autocomplete="off"
                   autocorrect="off"
                   spellcheck="false">
        </div>

        <div class="form-group">
            <label for="price">Price (Rs) <span class="required">*</span></label>
            <input type="number" id="price" name="price" required 
                   value="<?php echo number_format($product['price'], 2, '.', ''); ?>"
                   placeholder="Enter price" 
                   step="0.01" 
                   min="0.01"
                   autocomplete="off">
            <div class="hint">Enter price in rupees (e.g., 199.99)</div>
        </div>

        <div class="form-group">
            <label for="category_name">Category <span class="required">*</span></label>
            <input type="text" id="category_name" name="category_name" required 
                   value="<?php echo htmlspecialchars($product['category_name']); ?>"
                   placeholder="Enter category"
                   autocomplete="off"
                   autocorrect="off"
                   spellcheck="false">
            <div class="hint">Type a new category or use an existing one</div>
            
            <!-- Existing categories suggestions -->
            <div class="category-suggestions">
                <h4>📁 Existing Categories:</h4>
                <div class="suggestion-tags" id="existingCategories">
                    <?php 
                    if (!empty($existing_categories)) {
                        foreach($existing_categories as $cat) {
                            echo '<span class="tag" onclick="selectCategory(\'' . htmlspecialchars($cat) . '\')">' . htmlspecialchars($cat) . '</span>';
                        }
                    } else {
                        echo '<span style="color:#7f8c8d; font-style:italic;">No categories found</span>';
                    }
                    ?>
                </div>
            </div>
        </div>

        <button type="submit" class="btn-submit">💾 Update Product</button>
    </form>
</div>

<script>
// Function to auto-fill category when clicked
function selectCategory(category) {
    document.getElementById('category_name').value = category;
    document.getElementById('category_name').focus();
    
    // Highlight the selected tag
    const tags = document.querySelectorAll('.tag');
    tags.forEach(tag => {
        if (tag.textContent === category) {
            tag.style.backgroundColor = '#27ae60';
            tag.style.color = 'white';
            tag.style.transform = 'scale(1.1)';
        } else {
            tag.style.backgroundColor = '#e9ecef';
            tag.style.color = '#495057';
            tag.style.transform = 'scale(1)';
        }
    });
}

// Initialize by highlighting current category
document.addEventListener('DOMContentLoaded', function() {
    const currentCategory = document.getElementById('category_name').value;
    if (currentCategory) {
        selectCategory(currentCategory);
    }
    
    // Enable all form fields (in case they were disabled)
    const formFields = document.querySelectorAll('input[type="text"], input[type="number"]');
    formFields.forEach(field => {
        field.disabled = false;
        field.readOnly = false;
        field.style.cursor = 'text';
    });
});

// Form validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('productForm');
    
    form.addEventListener('submit', function(e) {
        const productName = document.getElementById('product_name').value.trim();
        const price = document.getElementById('price').value;
        const category = document.getElementById('category_name').value.trim();
        
        let errors = [];
        
        if (!productName) {
            errors.push('Please enter a product name');
            document.getElementById('product_name').style.borderColor = '#e74c3c';
        } else {
            document.getElementById('product_name').style.borderColor = '#27ae60';
        }
        
        if (!price || parseFloat(price) <= 0) {
            errors.push('Please enter a valid price (greater than 0)');
            document.getElementById('price').style.borderColor = '#e74c3c';
        } else {
            document.getElementById('price').style.borderColor = '#27ae60';
        }
        
        if (!category) {
            errors.push('Please enter a category');
            document.getElementById('category_name').style.borderColor = '#e74c3c';
        } else {
            document.getElementById('category_name').style.borderColor = '#27ae60';
        }
        
        if (errors.length > 0) {
            e.preventDefault();
            alert('Please fix the following errors:\n\n' + errors.join('\n'));
            return false;
        }
        
        // Show loading confirmation
        const btn = document.querySelector('.btn-submit');
        const originalText = btn.innerHTML;
        btn.innerHTML = '⏳ Updating...';
        btn.disabled = true;
        
        // Add a small delay to show the loading state
        setTimeout(() => {
            // If form is still not submitted, revert button
            if (btn.disabled) {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        }, 5000);
        
        return true;
    });
    
    // Real-time validation and styling
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        // Remove any disabled or readonly attributes
        input.removeAttribute('disabled');
        input.removeAttribute('readonly');
        
        input.addEventListener('input', function() {
            if (this.value.trim()) {
                this.style.borderColor = '#27ae60';
                this.style.boxShadow = '0 0 5px rgba(39, 174, 96, 0.3)';
            } else {
                this.style.borderColor = '#ddd';
                this.style.boxShadow = 'none';
            }
        });
        
        // Add focus effect
        input.addEventListener('focus', function() {
            this.style.borderColor = '#e74c3c';
            this.style.boxShadow = '0 0 8px rgba(231, 76, 60, 0.3)';
        });
        
        input.addEventListener('blur', function() {
            if (this.value.trim()) {
                this.style.borderColor = '#27ae60';
                this.style.boxShadow = '0 0 3px rgba(39, 174, 96, 0.3)';
            } else {
                this.style.borderColor = '#ddd';
                this.style.boxShadow = 'none';
            }
        });
    });
    
    // Auto-capitalize first letter of each word in category
    const categoryInput = document.getElementById('category_name');
    categoryInput.addEventListener('blur', function() {
        if (this.value) {
            this.value = this.value
                .toLowerCase()
                .split(' ')
                .map(word => word.charAt(0).toUpperCase() + word.slice(1))
                .join(' ');
            selectCategory(this.value);
        }
    });
    
    // Suggest existing categories as user types
    categoryInput.addEventListener('input', function() {
        const value = this.value.toLowerCase();
        const tags = document.querySelectorAll('.tag');
        
        tags.forEach(tag => {
            if (tag.textContent.toLowerCase().includes(value) && value.length > 1) {
                tag.style.backgroundColor = '#ffeb3b';
                tag.style.color = '#000';
                tag.style.transform = 'scale(1.05)';
            } else if (tag.textContent === this.value) {
                tag.style.backgroundColor = '#27ae60';
                tag.style.color = 'white';
                tag.style.transform = 'scale(1.1)';
            } else {
                tag.style.backgroundColor = '#e9ecef';
                tag.style.color = '#495057';
                tag.style.transform = 'scale(1)';
            }
        });
    });
    
    // Format price on blur
    const priceInput = document.getElementById('price');
    priceInput.addEventListener('blur', function() {
        if (this.value) {
            const num = parseFloat(this.value);
            if (!isNaN(num)) {
                this.value = num.toFixed(2);
            }
        }
    });
    
    // Prevent form from being submitted multiple times
    let formSubmitted = false;
    form.addEventListener('submit', function() {
        if (formSubmitted) {
            return false;
        }
        formSubmitted = true;
        return true;
    });
});

// Force enable all inputs on page load
window.onload = function() {
    const allInputs = document.querySelectorAll('input');
    allInputs.forEach(input => {
        input.disabled = false;
        input.readOnly = false;
        input.style.backgroundColor = '#fff';
        input.style.cursor = 'text';
    });
};
</script>
</body>
</html>