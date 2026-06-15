<?php
require_once 'auth.php';

// Check if user is logged in
$is_logged_in = Auth::isLoggedIn();
$current_user = Auth::getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A4 Prints & Crafts - Print, Scan & Creative Services</title>
    <meta name="description" content="A4 Prints & Crafts - High-quality printing, scanning, lamination, and creative services. Professional photocopying, custom cards, and personalized gifts.">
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
                        <button class="btn btn-secondary" onclick="openLoginModal()">Login</button>
                        <button class="btn btn-primary" onclick="openRegisterModal()">Register</button>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h1>Welcome to A4 Prints & Crafts</h1>
            <p>High-quality printing, copying, and creative services for your personal and business needs</p>
            <?php if ($is_logged_in): ?>
                <p style="font-size: 1rem; opacity: 0.9;">Welcome back, <?php echo htmlspecialchars($current_user['full_name']); ?>!</p>
            <?php else: ?>
                <button class="btn btn-primary" style="font-size: 1rem; padding: 0.75rem 1.5rem;" onclick="openLoginModal()">Get Started</button>
            <?php endif; ?>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <div class="services-grid">
                <!-- Document & Photo Printing -->
                <div class="service-card">
                    <img src="https://images.unsplash.com/photo-1503694978374-8a2fa686963a?w=600&h=400&fit=crop&auto=format" alt="Photo Printing" class="service-image">
                    <div class="service-content">
                        <div class="service-icon">🖨️</div>
                        <h3>Document & Photo Printing</h3>
                        <p>High-quality prints for documents, IDs, photos, and more — fast turnaround, affordable rates.</p>
                    </div>
                </div>

                <!-- Photocopy & Scanning -->
                <div class="service-card">
                    <img src="https://images.unsplash.com/photo-1562240020-ce31ccb0fa7d?w=600&h=400&fit=crop&auto=format" alt="Photocopying" class="service-image">
                    <div class="service-content">
                        <div class="service-icon">📋</div>
                        <h3>Photocopy & Scanning</h3>
                        <p>Reliable photocopying and document scanning services for personal and business needs.</p>
                    </div>
                </div>

                <!-- Sticker & Cards -->
                <div class="service-card">
                    <img src="https://images.unsplash.com/photo-1625768376503-68d2495d78c5?w=600&h=400&fit=crop&auto=format" alt="Sticker Printing" class="service-image">
                    <div class="service-content">
                        <div class="service-icon">🏷️</div>
                        <h3>Sticker, Calling Card & Loyalty Card Printing</h3>
                        <p>Custom stickers, professional calling cards, and loyalty cards printed to your exact specs.</p>
                    </div>
                </div>

                <!-- Lamination -->
                <div class="service-card">
                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&h=400&fit=crop&auto=format" alt="Lamination" class="service-image">
                    <div class="service-content">
                        <div class="service-icon">✨</div>
                        <h3>Lamination</h3>
                        <p>Protect your important documents, IDs, and prints with our quality lamination service.</p>
                    </div>
                </div>

                <!-- Sintra Board -->
                <div class="service-card">
                    <img src="https://images.unsplash.com/photo-1572375992501-4b0892d50c69?w=600&h=400&fit=crop&auto=format" alt="Sintra Board" class="service-image">
                    <div class="service-content">
                        <div class="service-icon">🖼️</div>
                        <h3>Sintra Board Printing</h3>
                        <p>Durable Sintra board prints for signs, displays, menus, and business advertising materials.</p>
                    </div>
                </div>

                <!-- Canva Templates -->
                <div class="service-card">
                    <img src="https://images.unsplash.com/photo-1561070791-2526d30994b5?w=600&h=400&fit=crop&auto=format" alt="Canva Templates" class="service-image">
                    <div class="service-content">
                        <div class="service-icon">📐</div>
                        <h3>Canva Templates</h3>
                        <p>Wholesale and retail Canva templates — fully editable, beginner-friendly designs for entrepreneurs.</p>
                    </div>
                </div>

                <!-- Invitations & Calendars -->
                <div class="service-card">
                    <img src="https://images.unsplash.com/photo-1508615039623-a25605d2938d?w=600&h=400&fit=crop&auto=format" alt="Invitations" class="service-image">
                    <div class="service-content">
                        <div class="service-icon">🎉</div>
                        <h3>Invitations & Calendars</h3>
                        <p>Beautiful custom invitations for birthdays, weddings, and events, plus personalized calendars.</p>
                    </div>
                </div>

                <!-- Gift & Personalized Items -->
                <div class="service-card">
                    <img src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=600&h=400&fit=crop&auto=format" alt="Gift Items" class="service-image">
                    <div class="service-content">
                        <div class="service-icon">🎁</div>
                        <h3>Gift & Personalized Items</h3>
                        <p>Souvenir items, personalized gifts, and printing business supplies — perfect for any occasion.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section" id="contact">
        <div class="container">
            <h2 class="section-title">Contact Us</h2>
            <div class="contact-info">
                <div class="contact-card">
                    <h3>📍 Address</h3>
                    <p>248 Parada Road, Fortune Village 5<br>1442 Valenzuela, Metro Manila, Philippines</p>
                </div>
                <div class="contact-card">
                    <h3>📞 Phone</h3>
                    <a href="tel:+639650670321">+63 965 067 0321</a>
                    <p>Available: 9:00 AM - 6:00 PM, Monday to Saturday</p>
                </div>
                <div class="contact-card">
                    <h3>✉️ Email</h3>
                    <a href="mailto:a4varietyshop@gmail.com">a4varietyshop@gmail.com</a>
                    <p>We'll respond within 24 hours</p>
                </div>
                <div class="contact-card">
                    <h3>🌐 Social Media</h3>
                    <a href="https://facebook.com/A4PrintsAndCrafts" target="_blank">Facebook</a><br>
                    <a href="https://m.me/A4PrintsAndCrafts" target="_blank">Messenger</a><br>
                    <a href="https://tiktok.com/@a4varietyshop" target="_blank">TikTok</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Login Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <span>Login</span>
                <button class="close-btn" onclick="closeLoginModal()">&times;</button>
            </div>
            <form id="loginForm" onsubmit="handleLogin(event)">
                <div id="loginAlert"></div>
                <div class="form-group">
                    <label for="loginUsername">Username or Email</label>
                    <input type="text" id="loginUsername" name="username" required>
                </div>
                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" name="password" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Login</button>
                    <button type="button" class="btn btn-secondary" onclick="closeLoginModal()">Cancel</button>
                </div>
                <div class="toggle-form">
                    Don't have an account? <a onclick="toggleForms()">Register here</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Register Modal -->
    <div id="registerModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <span>Create Account</span>
                <button class="close-btn" onclick="closeRegisterModal()">&times;</button>
            </div>
            <form id="registerForm" onsubmit="handleRegister(event)">
                <div id="registerAlert"></div>
                <div class="form-group">
                    <label for="registerFullName">Full Name</label>
                    <input type="text" id="registerFullName" name="full_name" required>
                </div>
                <div class="form-group">
                    <label for="registerUsername">Username</label>
                    <input type="text" id="registerUsername" name="username" required>
                </div>
                <div class="form-group">
                    <label for="registerEmail">Email</label>
                    <input type="email" id="registerEmail" name="email" required>
                </div>
                <div class="form-group">
                    <label for="registerPassword">Password</label>
                    <input type="password" id="registerPassword" name="password" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Register</button>
                    <button type="button" class="btn btn-secondary" onclick="closeRegisterModal()">Cancel</button>
                </div>
                <div class="toggle-form">
                    Already have an account? <a onclick="toggleForms()">Login here</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024 A4 Prints & Crafts. All rights reserved.</p>
            <p>248 Parada Road, Valenzuela, Metro Manila, Philippines</p>
        </div>
    </footer>

    <script>
        // Modal Functions
        function openLoginModal() {
            document.getElementById('loginModal').classList.add('active');
        }

        function closeLoginModal() {
            document.getElementById('loginModal').classList.remove('active');
            document.getElementById('loginForm').reset();
            document.getElementById('loginAlert').innerHTML = '';
        }

        function openRegisterModal() {
            document.getElementById('registerModal').classList.add('active');
        }

        function closeRegisterModal() {
            document.getElementById('registerModal').classList.remove('active');
            document.getElementById('registerForm').reset();
            document.getElementById('registerAlert').innerHTML = '';
        }

        function toggleForms() {
            closeLoginModal();
            closeRegisterModal();
            if (document.getElementById('loginModal').classList.contains('active')) {
                closeLoginModal();
                openRegisterModal();
            } else if (document.getElementById('registerModal').classList.contains('active')) {
                closeRegisterModal();
                openLoginModal();
            } else {
                openLoginModal();
                setTimeout(() => {
                    closeLoginModal();
                    openRegisterModal();
                }, 100);
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            let loginModal = document.getElementById('loginModal');
            let registerModal = document.getElementById('registerModal');
            if (event.target === loginModal) {
                closeLoginModal();
            }
            if (event.target === registerModal) {
                closeRegisterModal();
            }
        }

        // Handle Login
        function handleLogin(event) {
            event.preventDefault();
            const username = document.getElementById('loginUsername').value;
            const password = document.getElementById('loginPassword').value;
            const alertDiv = document.getElementById('loginAlert');

            const formData = new FormData();
            formData.append('action', 'login');
            formData.append('username', username);
            formData.append('password', password);

            fetch('auth.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alertDiv.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    alertDiv.innerHTML = '<div class="alert alert-error">' + data.message + '</div>';
                }
            })
            .catch(error => {
                alertDiv.innerHTML = '<div class="alert alert-error">An error occurred. Please try again.</div>';
            });
        }

        // Handle Register
        function handleRegister(event) {
            event.preventDefault();
            const fullName = document.getElementById('registerFullName').value;
            const username = document.getElementById('registerUsername').value;
            const email = document.getElementById('registerEmail').value;
            const password = document.getElementById('registerPassword').value;
            const alertDiv = document.getElementById('registerAlert');

            const formData = new FormData();
            formData.append('action', 'register');
            formData.append('full_name', fullName);
            formData.append('username', username);
            formData.append('email', email);
            formData.append('password', password);

            fetch('auth.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alertDiv.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
                    document.getElementById('registerForm').reset();
                    setTimeout(() => {
                        closeRegisterModal();
                        openLoginModal();
                    }, 1500);
                } else {
                    alertDiv.innerHTML = '<div class="alert alert-error">' + data.message + '</div>';
                }
            })
            .catch(error => {
                alertDiv.innerHTML = '<div class="alert alert-error">An error occurred. Please try again.</div>';
            });
        }

        // Handle Logout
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
                        location.reload();
                    }
                })
                .catch(error => {
                    console.error('Logout error:', error);
                    location.reload();
                });
            }
        }
    </script>
</body>
</html>
