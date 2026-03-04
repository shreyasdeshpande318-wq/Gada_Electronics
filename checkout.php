<?php
require_once 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $shipping_address = $conn->real_escape_string($_POST['shipping_address']);
    $cart_data = json_decode($_POST['cart_data'], true);
    
    if (empty($cart_data)) {
        $_SESSION['error'] = "Cart is empty!";
        redirect('cart.php');
    }
    
    // Calculate total
    $total = 0;
    foreach ($cart_data as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Create order
        $sql = "INSERT INTO orders (user_id, total_amount, shipping_address, status) 
                VALUES ($user_id, $total, '$shipping_address', 'pending')";
        $conn->query($sql);
        $order_id = $conn->insert_id;
        
        // Add order items and update stock
        foreach ($cart_data as $item) {
            $product_id = $item['id'];
            $quantity = $item['quantity'];
            $price = $item['price'];
            
            // Check stock
            $check = $conn->query("SELECT stock FROM products WHERE id = $product_id");
            $product = $check->fetch_assoc();
            
            if ($product['stock'] < $quantity) {
                throw new Exception("Insufficient stock for " . $item['name']);
            }
            
            // Insert order item
            $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                    VALUES ($order_id, $product_id, $quantity, $price)";
            $conn->query($sql);
            
            // Update stock
            $conn->query("UPDATE products SET stock = stock - $quantity WHERE id = $product_id");
        }
        
        $conn->commit();
        $_SESSION['success'] = "Order placed successfully! Order ID: #" . $order_id;
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Order Success</title>
            <link rel="stylesheet" href="css/style.css">
        </head>
        <body>
            <nav class="navbar">
                <div class="container">
                    <h1 class="logo">⚡ Gadget Electronics</h1>
                </div>
            </nav>
            <div class="container">
                <div class="success-message">
                    <h2>✓ Order Placed Successfully!</h2>
                    <p>Your order ID is: <strong>#<?php echo $order_id; ?></strong></p>
                    <p>Total Amount: <strong>₹<?php echo number_format(₹total, 2); ?></strong></p>
                    <p>Your order will be shipped to:</p>
                    <p><em><?php echo nl2br(htmlspecialchars($shipping_address)); ?></em></p>
                    <a href="my-orders.php" class="btn btn-primary">View My Orders</a>
                    <a href="index.php" class="btn">Continue Shopping</a>
                </div>
            </div>
            <script>
                localStorage.removeItem('cart');
            </script>
        </body>
        </html>
        <?php
        
    } catch (Exception $e) {
        $conn->rollback();
        $_SESSION['error'] = $e->getMessage();
        redirect('cart.php');
    }
    
} else {
    redirect('cart.php');
}
?>