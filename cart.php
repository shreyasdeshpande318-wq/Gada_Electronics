<?php
require_once 'config.php';
if (!isLoggedIn()) redirect('login.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Gada Electronics</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1 class="logo">⚡ Gadgets Electronics</h1>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="my-orders.php">My Orders</a></li>
                <li><a href="cart.php" class="active">Cart</a></li>
                <?php if (isAdmin()): ?>
                    <li><a href="admin/dashboard.php">Admin Panel</a></li>
                <?php endif; ?>
                <li><a href="auth.php?logout=1">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h2>Shopping Cart</h2>
        
        <div id="cart-items"></div>
        
        <div class="cart-summary">
            <h3>Order Summary</h3>
            <p>Total Items: <span id="total-items">0</span></p>
            <p>Total Amount: ₹<span id="total-amount">0.00</span></p>
            
            <form action="checkout.php" method="POST" id="checkout-form">
                <div class="form-group">
                    <label>Shipping Address</label>
                    <textarea name="shipping_address" required rows="3" placeholder="Enter your complete shipping address"></textarea>
                </div>
                <input type="hidden" name="cart_data" id="cart-data">
                <button type="submit" class="btn btn-primary btn-block">Proceed to Checkout</button>
            </form>
        </div>
    </div>

    <script src="js/cart.js"></script>
    <script>
        displayCart();
        
        document.getElementById('checkout-form').addEventListener('submit', function(e) {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            if (cart.length === 0) {
                e.preventDefault();
                alert('Your cart is empty!');
                return;
            }
            document.getElementById('cart-data').value = JSON.stringify(cart);
        });
    </script>
</body>
</html>