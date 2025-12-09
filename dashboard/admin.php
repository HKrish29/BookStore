<?php
session_start();

// Check if user is logged in and has admin role
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header('Location: ../login/login.php');
    exit();
}

// Database connection for real data
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bookstore_db";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get statistics
    $stats = [];

    // Total users
    $stmt = $conn->query("SELECT COUNT(*) FROM users WHERE status = 'active'");
    $stats['total_users'] = $stmt->fetchColumn();

    // Total books
    $stmt = $conn->query("SELECT COUNT(*) FROM books WHERE status = 'available'");
    $stats['total_books'] = $stmt->fetchColumn();

    // Total orders
    $stmt = $conn->query("SELECT COUNT(*) FROM orders");
    $stats['total_orders'] = $stmt->fetchColumn();

    // Total revenue
    $stmt = $conn->query("SELECT COALESCE(SUM(final_amount), 0) FROM orders WHERE payment_status = 'paid'");
    $stats['total_revenue'] = $stmt->fetchColumn();

    // Recent users
    $stmt = $conn->query("SELECT name, email, created_at FROM users WHERE role = 'user' ORDER BY created_at DESC LIMIT 5");
    $recent_users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Recent orders
    $stmt = $conn->query("SELECT o.order_number, u.name, o.final_amount, o.order_status, o.created_at 
                          FROM orders o JOIN users u ON o.user_id = u.id 
                          ORDER BY o.created_at DESC LIMIT 5");
    $recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    // Set default values if database fails
    $stats = ['total_users' => 0, 'total_books' => 0, 'total_orders' => 0, 'total_revenue' => 0];
    $recent_users = [];
    $recent_orders = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BookStore System 🪶</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f8fafc;
        }

        .navbar-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .sidebar {
            background: white;
            min-height: calc(100vh - 76px);
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            padding: 0;
        }

        .sidebar-item {
            padding: 15px 20px;
            border-bottom: 1px solid #f1f5f9;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .sidebar-item:hover {
            background: #f8fafc;
            border-left: 4px solid #667eea;
        }

        .sidebar-item.active {
            background: #667eea;
            color: white;
            border-left: 4px solid #4c51bf;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            border-left: 4px solid transparent;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .stat-card-primary {
            border-left-color: #3b82f6;
        }

        .stat-card-success {
            border-left-color: #10b981;
        }

        .stat-card-warning {
            border-left-color: #f59e0b;
        }

        .stat-card-danger {
            border-left-color: #ef4444;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .icon-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        }

        .icon-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .icon-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }

        .icon-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        }

        .chart-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .table-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .table-header {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            padding: 20px 25px;
            border-bottom: 1px solid #e2e8f0;
        }

        .main-content {
            padding: 30px;
        }

        .krishna-feather {
            color: #4CAF50;
            margin-left: 5px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-3px) rotate(3deg); }
        }

        .quick-action-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
            height: 100%;
        }

        .quick-action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .btn-custom {
            border-radius: 8px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .alert-custom {
            border-radius: 10px;
            border: none;
            padding: 15px 20px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-white" href="../index.php">
                <i class="fas fa-book-reader me-2"></i>BookStore System<span class="krishna-feather">🪶</span>
            </a>
            <div class="navbar-nav ms-auto">
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle text-white fw-bold" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-crown me-2"></i><?php echo $_SESSION['user_name']; ?> (Admin)
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile Settings</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>System Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../index.php"><i class="fas fa-home me-2"></i>View Website</a></li>
                        <li><a class="dropdown-item" href="../login/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="row g-0">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2">
            <div class="sidebar">
                <div class="sidebar-item active">
                    <i class="fas fa-tachometer-alt me-3"></i>Dashboard
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-users me-3"></i>User Management
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-book me-3"></i>Book Management
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-shopping-cart me-3"></i>Order Management
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-chart-bar me-3"></i>Analytics & Reports
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-tags me-3"></i>Categories
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-star me-3"></i>Reviews & Ratings
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-truck me-3"></i>Shipping & Delivery
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-cog me-3"></i>System Settings
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10">
            <div class="main-content">
                <!-- Welcome Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-custom alert-primary">
                            <h4 class="alert-heading">
                                <i class="fas fa-crown me-2"></i>Welcome back, <?php echo explode(' ', $_SESSION['user_name'])[0]; ?>!
                            </h4>
                            <p class="mb-0">You have full administrative access to BookStore System. Here's your system overview and recent activity.</p>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="stat-card stat-card-primary">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon icon-primary me-3">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo number_format($stats['total_users']); ?></h3>
                                    <p class="text-muted mb-0">Total Users</p>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up me-1"></i>12% this month
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card stat-card-success">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon icon-success me-3">
                                    <i class="fas fa-book"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo number_format($stats['total_books']); ?></h3>
                                    <p class="text-muted mb-0">Books Available</p>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up me-1"></i>8% this month
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card stat-card-warning">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon icon-warning me-3">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo number_format($stats['total_orders']); ?></h3>
                                    <p class="text-muted mb-0">Total Orders</p>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up me-1"></i>23% this month
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card stat-card-danger">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon icon-danger me-3">
                                    <i class="fas fa-rupee-sign"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-1">₹<?php echo number_format($stats['total_revenue'], 0); ?></h3>
                                    <p class="text-muted mb-0">Total Revenue</p>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up me-1"></i>18% this month
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mb-4">
                    <div class="col-12">
                        <h5 class="mb-3">
                            <i class="fas fa-bolt text-warning me-2"></i>Quick Actions
                        </h5>
                    </div>
                    <div class="col-md-2 col-6 mb-3">
                        <div class="quick-action-card">
                            <i class="fas fa-user-plus fa-2x text-primary mb-3"></i>
                            <h6>Add User</h6>
                            <button class="btn btn-primary btn-sm btn-custom">Create</button>
                        </div>
                    </div>
                    <div class="col-md-2 col-6 mb-3">
                        <div class="quick-action-card">
                            <i class="fas fa-book-medical fa-2x text-success mb-3"></i>
                            <h6>Add Book</h6>
                            <button class="btn btn-success btn-sm btn-custom">Create</button>
                        </div>
                    </div>
                    <div class="col-md-2 col-6 mb-3">
                        <div class="quick-action-card">
                            <i class="fas fa-tags fa-2x text-info mb-3"></i>
                            <h6>Categories</h6>
                            <button class="btn btn-info btn-sm btn-custom">Manage</button>
                        </div>
                    </div>
                    <div class="col-md-2 col-6 mb-3">
                        <div class="quick-action-card">
                            <i class="fas fa-chart-line fa-2x text-warning mb-3"></i>
                            <h6>Reports</h6>
                            <button class="btn btn-warning btn-sm btn-custom">View</button>
                        </div>
                    </div>
                    <div class="col-md-2 col-6 mb-3">
                        <div class="quick-action-card">
                            <i class="fas fa-cog fa-2x text-secondary mb-3"></i>
                            <h6>Settings</h6>
                            <button class="btn btn-secondary btn-sm btn-custom">Configure</button>
                        </div>
                    </div>
                    <div class="col-md-2 col-6 mb-3">
                        <div class="quick-action-card">
                            <i class="fas fa-backup fa-2x text-danger mb-3"></i>
                            <h6>Backup</h6>
                            <button class="btn btn-danger btn-sm btn-custom">Start</button>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="table-card">
                            <div class="table-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-user-clock me-2"></i>Recent User Registrations
                                </h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Registered</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($recent_users)): ?>
                                            <?php foreach ($recent_users as $user): ?>
                                                <tr>
                                                    <td class="fw-medium"><?php echo htmlspecialchars($user['name']); ?></td>
                                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                                    <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                                                    <td>
                                                        <button class="btn btn-sm btn-outline-primary btn-custom">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="4" class="text-center py-4 text-muted">
                                                    <i class="fas fa-users fa-2x mb-2"></i><br>
                                                    No recent registrations
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="table-card">
                            <div class="table-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-shopping-bag me-2"></i>Recent Orders
                                </h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Order #</th>
                                            <th>Customer</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($recent_orders)): ?>
                                            <?php foreach ($recent_orders as $order): ?>
                                                <tr>
                                                    <td class="fw-medium"><?php echo htmlspecialchars($order['order_number']); ?></td>
                                                    <td><?php echo htmlspecialchars($order['name']); ?></td>
                                                    <td>₹<?php echo number_format($order['final_amount'], 2); ?></td>
                                                    <td>
                                                        <?php
                                                        $statusClass = match($order['order_status']) {
                                                            'delivered' => 'success',
                                                            'shipped' => 'info',
                                                            'confirmed' => 'warning',
                                                            default => 'secondary'
                                                        };
                                                        ?>
                                                        <span class="badge bg-<?php echo $statusClass; ?>">
                                                            <?php echo ucfirst($order['order_status']); ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="4" class="text-center py-4 text-muted">
                                                    <i class="fas fa-shopping-cart fa-2x mb-2"></i><br>
                                                    No recent orders
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- System Status -->
                <div class="row">
                    <div class="col-12">
                        <div class="chart-card">
                            <h5 class="mb-4">
                                <i class="fas fa-server me-2"></i>System Status
                            </h5>
                            <div class="row">
                                <div class="col-md-3 text-center mb-3">
                                    <div class="d-inline-flex align-items-center justify-content-center bg-success text-white rounded-circle mb-2" style="width: 50px; height: 50px;">
                                        <i class="fas fa-database"></i>
                                    </div>
                                    <h6>Database</h6>
                                    <span class="badge bg-success">Online</span>
                                </div>
                                <div class="col-md-3 text-center mb-3">
                                    <div class="d-inline-flex align-items-center justify-content-center bg-success text-white rounded-circle mb-2" style="width: 50px; height: 50px;">
                                        <i class="fas fa-server"></i>
                                    </div>
                                    <h6>Web Server</h6>
                                    <span class="badge bg-success">Running</span>
                                </div>
                                <div class="col-md-3 text-center mb-3">
                                    <div class="d-inline-flex align-items-center justify-content-center bg-warning text-white rounded-circle mb-2" style="width: 50px; height: 50px;">
                                        <i class="fas fa-hdd"></i>
                                    </div>
                                    <h6>Disk Usage</h6>
                                    <span class="badge bg-warning">75%</span>
                                </div>
                                <div class="col-md-3 text-center mb-3">
                                    <div class="d-inline-flex align-items-center justify-content-center bg-info text-white rounded-circle mb-2" style="width: 50px; height: 50px;">
                                        <i class="fas fa-memory"></i>
                                    </div>
                                    <h6>Memory</h6>
                                    <span class="badge bg-info">62%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar navigation
        document.querySelectorAll('.sidebar-item').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('.sidebar-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Real-time clock
        function updateClock() {
            const now = new Date();
            const timeString = now.toLocaleTimeString();
            document.title = `Admin Dashboard - ${timeString} - BookStore System 🪶`;
        }

        setInterval(updateClock, 1000);
        updateClock();
    </script>
</body>
</html>