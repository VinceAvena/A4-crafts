<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'auth.php';

if (!Auth::isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$current_user = Auth::getCurrentUser();
$user_id = $current_user['id'];
$message = isset($_GET['success'])
    ? 'Your order has been placed successfully.'
    : '';
$error = '';
$selected_service_id = isset($_GET['service_id']) ? (int)$_GET['service_id'] : 0;
$services = [];

$services_result = $conn->query("SELECT id, title, description, base_price FROM services WHERE is_active = 1 ORDER BY title ASC");
if ($services_result) {
    while ($service = $services_result->fetch_assoc()) {
        $services[] = $service;
    }
} else {
    $error = "Unable to load services: " . $conn->error;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_order'])) {
    $service_id = isset($_POST['service_id']) ? (int)$_POST['service_id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
    $notes = trim($_POST['notes'] ?? '');

    if ($service_id <= 0 || $quantity <= 0) {
        $error = 'Please select a service and enter a valid quantity.';
    } else {
        $stmt = $conn->prepare("SELECT title, base_price FROM services WHERE id = ? AND is_active = 1");
        $stmt->bind_param('i', $service_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $error = 'Selected service is not available.';
        } else {
            $service = $result->fetch_assoc();
            $service_title = $service['title'];
            $price = $service['base_price'] * $quantity;

            $insert = $conn->prepare("INSERT INTO orders (user_id, service_type, quantity, price, status, notes) VALUES (?, ?, ?, ?, 'pending', ?)");
            $insert->bind_param('isids', $user_id, $service_title, $quantity, $price, $notes);

            if ($insert->execute()) {

    header("Location: orders.php?success=1");
    exit();

} else {

    die("Database Error: " . $insert->error);

}
        }
    }
}

$orders = [];
$stmt = $conn->prepare("SELECT id, order_date, service_type, quantity, price, status, notes FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($order = $result->fetch_assoc()) {
    $orders[] = $order;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A4 Prints & Crafts - My Orders</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <div class="logo">A4 Prints & Crafts</div>
                <ul class="nav-links">
                    <li><a href="index.php#services">Home</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="orders.php">My Orders</a></li>
                    <li><a href="index.php#contact">Contact</a></li>
                </ul>
                <div class="auth-buttons">
                    <div class="user-info">
                        <div class="user-avatar"><?php echo strtoupper(substr($current_user['username'], 0, 1)); ?></div>
                        <div>
                            <p style="margin: 0; font-size: 0.875rem;"><?php echo htmlspecialchars($current_user['full_name']); ?></p>
                            <small style="color: var(--text-light);"><?php echo htmlspecialchars($current_user['username']); ?></small>
                        </div>
                    </div>
                    <button class="btn btn-logout" onclick="logout()">Logout</button>
                </div>
            </nav>
        </div>
    </header>

    <main class="orders-page">
        <div class="container">
            <h1>My Orders</h1>
            <p>Welcome back, <?php echo htmlspecialchars($current_user['full_name']); ?>. Review your order history or place a new order below.</p>

            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <section class="order-form-section">
                <h2>Place a New Order</h2>
                <form method="post" class="order-form">
                    <div class="form-group">
                        <label for="service_id">Select Service</label>
                        <select id="service_id" name="service_id" required>
                            <option value="">Choose a service</option>
                            <?php foreach ($services as $serviceOption): ?>
                                <option value="<?php echo (int)$serviceOption['id']; ?>" <?php echo ($selected_service_id === (int)$serviceOption['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($serviceOption['title']); ?> - ₱<?php echo number_format($serviceOption['base_price'], 2); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input type="number" id="quantity" name="quantity" min="1" value="1" required>
                    </div>
                    <div class="form-group">
                        <label for="notes">Notes / Instructions</label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Add any details or delivery instructions."></textarea>
                    </div>
                    <button type="submit" name="submit_order" class="btn btn-primary">Place Order</button>
                </form>
            </section>

            <section class="order-history">
                <h2>Order History</h2>
                <?php if (empty($orders)): ?>
                    <div class="card">
                        <p>You have not placed any orders yet.</p>
                        <p><a href="services.php">Browse services to place your first order.</a></p>
                    </div>
                <?php else: ?>
                    <div class="orders-table">
                        <div class="orders-grid">
                            <?php foreach ($orders as $order): ?>
                                <div class="order-card">
                                    <div class="order-card-header">
                                        <h3><?php echo htmlspecialchars($order['service_type']); ?></h3>
                                        <span class="order-status <?php echo htmlspecialchars($order['status']); ?>"><?php echo ucfirst($order['status']); ?></span>
                                    </div>
                                    <p><strong>Ordered:</strong> <?php echo htmlspecialchars($order['order_date']); ?></p>
                                    <p><strong>Quantity:</strong> <?php echo (int)$order['quantity']; ?></p>
                                    <p><strong>Price:</strong> ₱<?php echo number_format($order['price'], 2); ?></p>
                                    <?php if (!empty($order['notes'])): ?>
                                        <p><strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($order['notes'])); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 A4 Prints & Crafts. All rights reserved.</p>
            <p>248 Parada Road, Valenzuela, Metro Manila, Philippines</p>
        </div>
    </footer>

    <script>
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                const formData = new FormData();
                formData.append('action', 'logout');
                fetch('auth.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = 'index.php';
                    }
                })
                .catch(() => {
                    window.location.href = 'index.php';
                });
            }
        }
    </script>
</body>
</html>
