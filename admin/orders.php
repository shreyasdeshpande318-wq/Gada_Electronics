<?php
require_once '../config.php';
if (!isAdmin()) redirect('../index.php');

// Handle status update
if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = $conn->real_escape_string($_POST['status']);
    
    $conn->query("UPDATE orders SET status = '$status' WHERE id = $order_id");
    $_SESSION['success'] = "Order status updated!";
    redirect('orders.php');
}

$orders = $conn->query("SELECT o.*, u.username, COUNT(oi.id) as item_count 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.id 
                        LEFT JOIN order_items oi ON o.id = oi.order_id 
                        GROUP BY o.id 
                        ORDER BY o.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1 class="logo">⚡ Admin Panel</h1>
            <ul class="nav-links">
                <li><a href="../index.php">Store Front</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="orders.php" class="active">Orders</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="../auth.php?logout=1">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h2>Manage Orders</h2>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <table class="table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($order = $orders->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td><?php echo $order['username']; ?></td>
                    <td><?php echo $order['item_count']; ?></td>
                    <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                    <td>
                        <span class="status status-<?php echo $order['status']; ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                    <td>
                        <button class="btn btn-sm" onclick='viewOrder(<?php echo json_encode($order); ?>)'>View</button>
                        <button class="btn btn-sm" onclick='updateStatus(<?php echo $order['id']; ?>)'>Update Status</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- View Order Modal -->
    <div id="viewModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('viewModal').style.display='none'">&times;</span>
            <h3>Order Details</h3>
            <div id="orderDetails"></div>
        </div>
    </div>

    <!-- Update Status Modal -->
    <div id="statusModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('statusModal').style.display='none'">&times;</span>
            <h3>Update Order Status</h3>
            <form method="POST">
                <input type="hidden" name="order_id" id="status_order_id">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="shipped">Shipped</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
            </form>
        </div>
    </div>

    <script>
        function viewOrder(order) {
            const details = `
                <p><strong>Order ID:</strong> #${order.id}</p>
                <p><strong>Customer:</strong> ${order.username}</p>
                <p><strong>Amount:</strong> ₹${parseFloat(order.total_amount).toFixed(2)}</p>
                <p><strong>Status:</strong> ${order.status}</p>
                <p><strong>Shipping Address:</strong><br>${order.shipping_address.replace(/\n/g, '<br>')}</p>
                <p><strong>Date:</strong> ${order.created_at}</p>
            `;
            document.getElementById('orderDetails').innerHTML = details;
            document.getElementById('viewModal').style.display = 'block';
        }
        
        function updateStatus(orderId) {
            document.getElementById('status_order_id').value = orderId;
            document.getElementById('statusModal').style.display = 'block';
        }
    </script>
</body>
</html>