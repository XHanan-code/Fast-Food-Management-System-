<?php
include '../config/db.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    
    // First, check if category exists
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
    
    // If no error occurred with category, insert product
    if (!isset($error)) {
        $insert_query = "INSERT INTO products (product_name, price, category_id) 
                         VALUES ('$product_name', '$price', '$category_id')";
        
        if (mysqli_query($conn, $insert_query)) {
            // Redirect to index page after successful insertion
            header("Location: index.php?message=Product added successfully!");
            exit();
        } else {
            $error = "Error adding product: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Product - Fast Food Management</title>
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
        .back-btn {
            text-align: center;
            margin-bottom: 20px;
        }
        .back-btn a {
            background: #3498db;
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 10px;
            font-weight: bold;
            font-size: 14px;
            transition: 0.3s;
        }
        .back-btn a:hover {
            background: #2980b9;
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
        }
        .form-group input:focus {
            border-color: #e74c3c;
            outline: none;
        }
        .btn-submit {
            background: #27ae60;
            color: white;
            padding: 14px 25px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: 0.3s;
        }
        .btn-submit:hover {
            background: #1e8449;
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
        }
    </style>
</head>
<body>
<div class="container">
    <div class="logo">
        <h1>➕ Add New Food Item</h1>
    </div>

    <!-- <div class="back-btn">
        <a href="index.php">← Back to Products</a>
    </div> -->

    <?php if (isset($_GET['message'])): ?>
        <div class="message success">
            <?php echo htmlspecialchars($_GET['message']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="message error">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" id="productForm">
        <div class="form-group">
            <label for="product_name">Product Name <span class="required">*</span></label>
            <input type="text" id="product_name" name="product_name" required 
                   placeholder="Enter product name (e.g., Cheese Burger, Veg Pizza)">
        </div>

        <div class="form-group">
            <label for="price">Price (Rs) <span class="required">*</span></label>
            <input type="number" id="price" name="price" required 
                   placeholder="Enter price" step="0.01" min="0.01">
            <div class="hint">Enter price in rupees (e.g., 199.99)</div>
        </div>

        <div class="form-group">
            <label for="category_name">Category <span class="required">*</span></label>
            <input type="text" id="category_name" name="category_name" required 
                   placeholder="Enter category (e.g., Burgers, Pizzas, Drinks)">
            <div class="hint">Type a new category or use an existing one</div>
            
            <!-- Popular category suggestions -->
            <div class="category-suggestions">
                <h4>💡 Popular Categories:</h4>
                <div class="suggestion-tags">
                    <span class="tag" onclick="selectCategory('Burgers')">Burgers</span>
                    <span class="tag" onclick="selectCategory('Pizzas')">Pizzas</span>
                    <span class="tag" onclick="selectCategory('Drinks')">Drinks</span>
                    <span class="tag" onclick="selectCategory('Sides')">Sides</span>
                    <span class="tag" onclick="selectCategory('Desserts')">Desserts</span>
                    <span class="tag" onclick="selectCategory('Sandwiches')">Sandwiches</span>
                    <span class="tag" onclick="selectCategory('Breakfast')">Breakfast</span>
                    <span class="tag" onclick="selectCategory('Combo Meals')">Combo Meals</span>
                </div>
            </div>
        </div>

        <button type="submit" class="btn-submit">💾 Save Product</button>
    </form>
</div>

<script>
// Function to auto-fill category when clicked
function selectCategory(category) {
    document.getElementById('category_name').value = category;
    document.getElementById('category_name').focus();
}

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
            document.getElementById('product_name').style.borderColor = '#ddd';
        }
        
        if (!price || parseFloat(price) <= 0) {
            errors.push('Please enter a valid price (greater than 0)');
            document.getElementById('price').style.borderColor = '#e74c3c';
        } else {
            document.getElementById('price').style.borderColor = '#ddd';
        }
        
        if (!category) {
            errors.push('Please enter a category');
            document.getElementById('category_name').style.borderColor = '#e74c3c';
        } else {
            document.getElementById('category_name').style.borderColor = '#ddd';
        }
        
        if (errors.length > 0) {
            e.preventDefault();
            alert('Please fix the following errors:\n\n' + errors.join('\n'));
            return false;
        }
        
        // Show loading confirmation
        const btn = document.querySelector('.btn-submit');
        btn.innerHTML = '⏳ Saving...';
        btn.disabled = true;
        
        return true;
    });
    
    // Real-time validation
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.value.trim()) {
                this.style.borderColor = '#27ae60';
            } else {
                this.style.borderColor = '#ddd';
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
            } else {
                tag.style.backgroundColor = '#e9ecef';
                tag.style.color = '#495057';
            }
        });
    });
});
</script>
</body>
</html>