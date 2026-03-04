<?php
require_once 'config.php';

// Get all products
$sql = "SELECT * FROM products WHERE stock > 0 ORDER BY created_at DESC";
$products = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gadgests Electronics - Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1 class="logo">⚡ Gadgets Electronics</h1>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="my-orders.php">My Orders</a></li>
                    <li><a href="cart.php">Cart (<span id="cart-count">0</span>)</a></li>
                    <?php if (isAdmin()): ?>
                        <li><a href="admin/dashboard.php">Admin Panel</a></li>
                    <?php endif; ?>
                    <li><a href="auth.php?logout=1">Logout (<?php echo $_SESSION['username']; ?>)</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <div class="hero">
        <div class="container">
            <h2>Welcome to Gadgets Electronics</h2>
            <h1>All type of essential gadgets are available</h1>
        </div>
    </div>

    <div class="container">
        <h2 class="section-title">Our Products</h2>
        
        <div class="products-grid">
            <?php while($product = $products->fetch_assoc()): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                    </div>
                    <div class="product-info">
                        <h3><?php echo $product['name']; ?></h3>
                        <p class="description"><?php echo $product['description']; ?></p>
                        <p class="stock">Stock: <?php echo $product['stock']; ?> units</p>
                        <div class="product-footer">
                            <span class="price">₹<?php echo number_format($product['price'], 2); ?></span>
                            <button class="btn btn-primary add-to-cart" 
                                    data-id="<?php echo $product['id']; ?>"
                                    data-name="<?php echo $product['name']; ?>"
                                    data-price="<?php echo $product['price']; ?>">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2026 Gada Electronics. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/cart.js"></script>
</body>
</html>