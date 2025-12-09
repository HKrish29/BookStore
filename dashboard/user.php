<?php
session_start();
require_once('../config/database.php');

// Check if logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: ../login/login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];

// Get real statistics from database
$stats = [];

// Total orders
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM orders WHERE user_id = ?");
$stmt->execute([$user_id]);
$stats['total_orders'] = $stmt->fetch()['total'];

// Wishlist items
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM wishlist WHERE user_id = ?");
$stmt->execute([$user_id]);
$stats['wishlist_items'] = $stmt->fetch()['total'];

// Reviews written
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM reviews WHERE user_id = ?");
$stmt->execute([$user_id]);
$stats['reviews_written'] = $stmt->fetch()['total'];

// Pending reviews (orders delivered but not reviewed)
$stmt = $pdo->prepare("SELECT COUNT(DISTINCT oi.book_id) as total
                       FROM order_items oi
                       JOIN orders o ON oi.order_id = o.id
                       WHERE o.user_id = ? AND o.status = 'delivered'
                       AND oi.book_id NOT IN (SELECT book_id FROM reviews WHERE user_id = ?)");
$stmt->execute([$user_id, $user_id]);
$stats['pending_reviews'] = $stmt->fetch()['total'];

// Total spent
$stmt = $pdo->prepare("SELECT COALESCE(SUM(total_amount), 0) as total FROM orders WHERE user_id = ? AND status != 'cancelled'");
$stmt->execute([$user_id]);
$stats['total_spent'] = $stmt->fetch()['total'];

// Recent orders
$recent_orders_sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC LIMIT 5";
$stmt = $pdo->prepare($recent_orders_sql);
$stmt->execute([$user_id]);
$recent_orders = $stmt->fetchAll();

// Wishlist books
$wishlist_sql = "SELECT b.*, w.added_at 
                 FROM wishlist w 
                 JOIN books b ON w.book_id = b.id 
                 WHERE w.user_id = ? 
                 ORDER BY w.added_at DESC 
                 LIMIT 8";
$stmt = $pdo->prepare($wishlist_sql);
$stmt->execute([$user_id]);
$wishlist_books = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - BookStore</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f5f5;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #1e7e34;
            color: white;
            min-height: 100vh;
            padding: 20px 0;
        }

        .sidebar-header {
            padding: 0 20px 30px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h2 {
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255,255,255,0.1);
        }

        .sidebar-menu i {
            margin-right: 10px;
            width: 20px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 30px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .top-bar h1 {
            font-size: 2rem;
            color: #333;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .stat-card.primary {
            background: linear-gradient(135deg, #1e7e34 0%, #28a745 100%);
            color: white;
        }

        .stat-card.success {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            color: white;
        }

        .stat-card.warning {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            color: white;
        }

        .stat-card.info {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        /* Quick Actions */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .action-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: all 0.3s;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .action-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .action-card h3 {
            margin-bottom: 10px;
            color: #333;
        }

        .action-card p {
            color: #666;
            font-size: 0.9rem;
        }

        .action-btn {
            margin-top: 15px;
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            color: white;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-blue {
            background: #007bff;
        }

        .btn-green {
            background: #28a745;
        }

        .btn-cyan {
            background: #17a2b8;
        }

        .btn-red {
            background: #dc3545;
        }

        /* Data Section */
        .data-section {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .data-section h2 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #666;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-delivered {
            background: #d4edda;
            color: #155724;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-book"></i> BookStore</h2>
            <p style="opacity: 0.7; font-size: 0.9rem;">Customer Panel</p>
        </div>
        <ul class="sidebar-menu">
            <li><a href="user.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="view_orders.php"><i class="fas fa-shopping-bag"></i> My Orders</a></li>
            <li><a href="#" onclick="window.location.reload()"><i class="fas fa-heart"></i> My Wishlist</a></li>
            <li><a href="#"><i class="fas fa-star"></i> My Reviews</a></li>
            <li><a href="#"><i class="fas fa-user"></i> My Profile</a></li>
            <li><a href="../index.php"><i class="fas fa-globe"></i> Browse Books</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="top-bar">
            <h1>👤 Welcome back, <?php echo htmlspecialchars($user_name); ?>!</h1>
            <div class="user-info">
                <span><?php echo htmlspecialchars($user_email); ?></span>
                <a href="../login/logout.php" class="logout-btn">Logout</a>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card primary">
                <div class="stat-value"><?php echo $stats['total_orders']; ?></div>
                <div class="stat-label">Total Orders</div>
            </div>

            <div class="stat-card success">
                <div class="stat-value"><?php echo $stats['wishlist_items']; ?></div>
                <div class="stat-label">Wishlist Items</div>
            </div>

            <div class="stat-card warning">
                <div class="stat-value"><?php echo $stats['reviews_written']; ?></div>
                <div class="stat-label">Reviews Written</div>
            </div>

            <div class="stat-card info">
                <div class="stat-value">₹<?php echo number_format($stats['total_spent'], 2); ?></div>
                <div class="stat-label">Total Spent</div>
            </div>
        </div>

        <!-- Quick Actions -->
        <h2 style="margin-bottom: 20px; color: #333;">🚀 Quick Actions</h2>
        <div class="quick-actions">
            <div class="action-card" onclick="window.location.href='../index.php'">
                <div class="action-icon" style="color: #007bff;">🔍</div>
                <h3>Browse Books</h3>
                <p>Discover your next favorite book</p>
                <button class="action-btn btn-blue">Explore</button>
            </div>

            <div class="action-card" onclick="window.location.href='../cart.php'">
                <div class="action-icon" style="color: #28a745;">🛒</div>
                <h3>View Cart</h3>
                <p>Complete your purchase</p>
                <button class="action-btn btn-green">View Cart</button>
            </div>

            <div class="action-card" onclick="window.location.href='view_orders.php'">
                <div class="action-icon" style="color: #17a2b8;">📦</div>
                <h3>Order History</h3>
                <p>Track your past orders</p>
                <button class="action-btn btn-cyan">View Orders</button>
            </div>

            <div class="action-card" onclick="scrollToWishlist()">
                <div class="action-icon" style="color: #dc3545;">❤️</div>
                <h3>My Wishlist</h3>
                <p>Books you want to read</p>
                <button class="action-btn btn-red">View Wishlist</button>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="data-section">
            <h2><i class="fas fa-shopping-bag"></i> Recent Orders</h2>
            <?php if (count($recent_orders) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                        <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="view_orders.php?id=<?php echo $order['id']; ?>" style="color: #007bff; text-decoration: none;">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="no-data">
                <i class="fas fa-shopping-cart" style="font-size: 3rem; color: #ddd; margin-bottom: 15px;"></i>
                <p>No orders yet. <a href="../index.php" style="color: #28a745;">Start shopping!</a></p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Wishlist -->
        <div class="data-section" id="wishlist-section">
            <h2><i class="fas fa-heart"></i> My Wishlist (<?php echo count($wishlist_books); ?>)</h2>
            <?php if (count($wishlist_books) > 0): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 20px;">
                <?php foreach ($wishlist_books as $book): ?>
                <div style="text-align: center;">
                    <div style="background: linear-gradient(135deg, #1e7e34 0%, #28a745 100%); color: white; padding: 40px 20px; border-radius: 10px; font-size: 2rem; margin-bottom: 10px;">
                        📚
                    </div>
                    <h4 style="font-size: 0.9rem; margin-bottom: 5px;"><?php echo htmlspecialchars(substr($book['title'], 0, 30)); ?></h4>
                    <p style="color: #666; font-size: 0.85rem; margin-bottom: 10px;">₹<?php echo number_format($book['price'], 2); ?></p>
                    <button onclick="addToCart(<?php echo $book['id']; ?>)" style="background: #28a745; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-size: 0.85rem;">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="no-data">
                <i class="fas fa-heart" style="font-size: 3rem; color: #ddd; margin-bottom: 15px;"></i>
                <p>Your wishlist is empty. <a href="../index.php" style="color: #28a745;">Browse books</a></p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function scrollToWishlist() {
            document.getElementById('wishlist-section').scrollIntoView({ behavior: 'smooth' });
        }

        function addToCart(bookId) {
            // Add to cart functionality
            alert('Added to cart! (Feature coming soon)');
        }
    </script>
</body>
</html>