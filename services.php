<?php
require_once 'auth.php';

$is_logged_in = Auth::isLoggedIn();
if (!$is_logged_in) {
    header("Location: index.php");
    exit();
}
$current_user = Auth::getCurrentUser();

$services = [];
$error = '';
$iconMap = [
    'printer' => '🖨️',
    'scan' => '📄',
    'sticker' => '🏷️',
    'layers' => '✨',
    'image' => '🖼️',
    'template' => '📐',
    'gift' => '🎉',
    'package' => '🎁'
];

$result = $conn->query("SELECT id, title, description, icon, base_price FROM services WHERE is_active = 1 ORDER BY id ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $row['icon_emoji'] = $iconMap[$row['icon']] ?? '🛠️';
        $services[] = $row;
    }
} else {
    $error = "Unable to load services: " . $conn->error;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A4 Prints & Crafts - Services</title>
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
                    <?php if ($is_logged_in): ?>
                        <li><a href="orders.php">My Orders</a></li>
                    <?php endif; ?>
                    <li><a href="index.php#contact">Contact</a></li>
                </ul>
                <div class="auth-buttons">
                    <?php if ($is_logged_in): ?>
                        <div class="user-info">
                            <div class="user-avatar"><?php echo strtoupper(substr($current_user['username'], 0, 1)); ?></div>
                            <div>
                                <p style="margin: 0; font-size: 0.875rem;"><?php echo htmlspecialchars($current_user['full_name']); ?></p>
                                <small style="color: var(--text-light);"><?php echo htmlspecialchars($current_user['username']); ?></small>
                            </div>
                        </div>
                        <button class="btn btn-logout" onclick="logout()">Logout</button>
                    <?php else: ?>
                        <a class="btn btn-secondary" href="index.php">Login</a>
                        <a class="btn btn-primary" href="index.php">Register</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <section class="services-page">
        <div class="container">
            <h1>Our Services</h1>
            <?php if ($is_logged_in): ?>
                <p>Choose from our available printing, copying, and creative services. Select a service below to place your order.</p>
            <?php else: ?>
                <p>Browse our available printing, copying, and creative services. Log in to place an order.</p>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="services-grid">
                <?php if (empty($services)): ?>
                    <div class="service-card">
                        <p>No services are available right now. Please check back later.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($services as $service): ?>
                        <div class="service-card">
                            <div class="service-card-top">
                                <div class="service-icon"><?php echo $service['icon_emoji']; ?></div>
                                <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                            </div>
                            <p><?php echo htmlspecialchars($service['description']); ?></p>
                            <p class="service-price">From ₱<?php echo number_format($service['base_price'], 2); ?></p>
                            <?php if ($is_logged_in): ?>
                                <a class="btn btn-primary" href="orders.php?service_id=<?php echo (int)$service['id']; ?>">Order Now</a>
                            <?php else: ?>
                                <a class="btn btn-secondary" href="index.php">Login to Order</a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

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
                        window.location.reload();
                    }
                })
                .catch(() => {
                    window.location.reload();
                });
            }
        }
    </script>
</body>
</html>
