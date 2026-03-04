<?php
require_once '../config.php';
if (!isAdmin()) redirect('../index.php');

// Handle product actions
if (isset($_POST['add_product'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $image = $conn->real_escape_string($_POST['image']);
    
    $sql = "INSERT INTO products (name, description, price, stock, image) 
            VALUES ('$name', '$description', $price, $stock, '$image')";
    
    if ($conn->query($sql)) {
        $_SESSION['success'] = "Product added successfully!";
    }
    redirect('products.php');
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM products WHERE id = $id");
    $_SESSION['success'] = "Product deleted successfully!";
    redirect('products.php');
}

if (isset($_POST['update_product'])) {
    $id = intval($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $image = $conn->real_escape_string($_POST['image']);
    
    $sql = "UPDATE products SET name='$name', description='$description', 
            price=$price, stock=$stock, image='$image' WHERE id=$id";
    
    if ($conn->query($sql)) {
        $_SESSION['success'] = "Product updated successfully!";
    }
    redirect('products.php');
}

$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1 class="logo">⚡ Admin Panel</h1>
            <ul class="nav-links">
                <li><a href="../index.php">Store Front</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="products.php" class="active">Products</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="../auth.php?logout=1">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h2>Manage Products</h2>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <button class="btn btn-primary" onclick="document.getElementById('addModal').style.display='block'">+ Add New Product</button>
        
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($product = $products->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $product['id']; ?></td>
                    <td><?php echo $product['name']; ?></td>
                    <td>₹<?php echo number_format($product['price'], 2); ?></td>
                    <td><?php echo $product['stock']; ?></td>
                    <td><?php echo $product['image']; ?></td>
                    <td>
                        <button class="btn btn-sm" onclick='editProduct(<?php echo json_encode($product); ?>)'>Edit</button>
                        <a href="products.php?delete=<?php echo $product['id']; ?>" 
                           class="btn btn-sm btn-danger" 
                           onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Add Product Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('addModal').style.display='none'">&times;</span>
            <h3>Add New Product</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" required></textarea>
                </div>
                <div class="form-group">
                    <label>Price</label>
                    <input type="number" step="0.01" name="price" required>
                </div>
                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" name="stock" required>
                </div>
                <div class="form-group">
                    <label>Image Filename (e.g., product.jpg)</label>
                    <input type="text" name="image" required>
                </div>
                <button type="submit" name="add_product" class="btn btn-primary">Add Product</button>
            </form>
        </div>
    </div>

    <!-- Edit Product Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('editModal').style.display='none'">&times;</span>
            <h3>Edit Product</h3>
            <form method="POST" id="editForm">
                <input type="hidden" name="id" id="edit_id">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name" id="edit_name" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" id="edit_description" required></textarea>
                </div>
                <div class="form-group">
                    <label>Price</label>
                    <input type="number" step="0.01" name="price" id="edit_price" required>
                </div>
                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" name="stock" id="edit_stock" required>
                </div>
                <div class="form-group">
                    <label>Image Filename</label>
                    <input type="text" name="image" id="edit_image" required>
                </div>
                <button type="submit" name="update_product" class="btn btn-primary">Update Product</button>
            </form>
        </div>
    </div>

    <script>
        function editProduct(product) {
            document.getElementById('edit_id').value = product.id;
            document.getElementById('edit_name').value = product.name;
            document.getElementById('edit_description').value = product.description;
            document.getElementById('edit_price').value = product.price;
            document.getElementById('edit_stock').value = product.stock;
            document.getElementById('edit_image').value = product.image;
            document.getElementById('editModal').style.display = 'block';
        }
    </script>
</body>
</html>