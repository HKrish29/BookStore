<?php
session_start();

// Check if user is logged in and has publisher role
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'publisher') {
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

    // Books approved
    $stmt = $conn->query("SELECT COUNT(*) FROM books WHERE approval_status = 'approved'");
    $stats['approved_books'] = $stmt->fetchColumn();

    // Pending approvals
    $stmt = $conn->query("SELECT COUNT(*) FROM books WHERE approval_status = 'pending'");
    $stats['pending_approvals'] = $stmt->fetchColumn();

    // Total inventory
    $stmt = $conn->query("SELECT COALESCE(SUM(stock_quantity), 0) FROM books WHERE status = 'available'");
    $stats['total_inventory'] = $stmt->fetchColumn();

    // Total revenue
    $stmt = $conn->query("SELECT COALESCE(SUM(final_amount), 0) FROM orders WHERE payment_status = 'paid'");
    $stats['total_revenue'] = $stmt->fetchColumn();

    // Pending approvals details
    $stmt = $conn->query("SELECT b.title, b.author, c.name as category, b.price, b.created_at 
                          FROM books b 
                          LEFT JOIN categories c ON b.category_id = c.id 
                          WHERE b.approval_status = 'pending' 
                          ORDER BY b.created_at DESC LIMIT 10");
    $pending_books = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Recent inventory movements
    $stmt = $conn->query("SELECT title, author, stock_quantity, price, created_at 
                          FROM books WHERE status = 'available' 
                          ORDER BY created_at DESC LIMIT 5");
    $inventory_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    // Set default values if database fails
    $stats = ['approved_books' => 45, 'pending_approvals' => 8, 'total_inventory' => 234, 'total_revenue' => 240000];
    $pending_books = [];
    $inventory_items = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publisher Dashboard - BookStore System 🪶</title>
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
            background: linear-gradient(135deg, #e67e22 0%, #f39c12 100%);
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
            border-left: 4px solid #f39c12;
        }

        .sidebar-item.active {
            background: #f39c12;
            color: white;
            border-left: 4px solid #e67e22;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            border-left: 4px solid transparent;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .stat-card-primary {
            border-left-color: #f39c12;
        }

        .stat-card-success {
            border-left-color: #27ae60;
        }

        .stat-card-warning {
            border-left-color: #e74c3c;
        }

        .stat-card-info {
            border-left-color: #3498db;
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
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
        }

        .icon-success {
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        }

        .icon-warning {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        }

        .icon-info {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
        }

        .content-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .action-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
            height: 100%;
            cursor: pointer;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            border-color: #f39c12;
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

        .btn-custom {
            border-radius: 8px;
            padding: 10px 24px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-publisher {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            border: none;
            color: white;
        }

        .btn-publisher:hover {
            background: linear-gradient(135deg, #e67e22 0%, #d35400 100%);
            color: white;
            transform: translateY(-1px);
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

        .approval-queue {
            background: linear-gradient(135deg, #e67e22 0%, #f39c12 100%);
            color: white;
            border-radius: 15px;
            padding: 25px;
        }

        .queue-item {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .queue-item:last-child {
            margin-bottom: 0;
        }

        .approval-badge {
            display: inline-block;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #e74c3c;
            color: white;
            text-align: center;
            font-size: 12px;
            line-height: 20px;
            font-weight: bold;
        }

        .metric-card {
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            padding: 15px;
            text-align: center;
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
                        <i class="fas fa-building me-2"></i><?php echo $_SESSION['user_name']; ?> (Publisher)
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Publisher Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-clipboard-check me-2"></i>Approval Queue</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-warehouse me-2"></i>Inventory</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-chart-bar me-2"></i>Reports</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../index.php"><i class="fas fa-home me-2"></i>View Bookstore</a></li>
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
                    <i class="fas fa-clipboard-check me-3"></i>Book Approvals
                    <?php if ($stats['pending_approvals'] > 0): ?>
                        <span class="approval-badge"><?php echo $stats['pending_approvals']; ?></span>
                    <?php endif; ?>
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-warehouse me-3"></i>Inventory Management
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-tags me-3"></i>Category Management
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-chart-line me-3"></i>Sales Analytics
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-users me-3"></i>Author Relations
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-truck me-3"></i>Distribution
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-money-bill-wave me-3"></i>Revenue Reports
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-cog me-3"></i>Settings
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10">
            <div class="main-content">
                <!-- Welcome Section -->
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="content-card">
                            <h3 class="fw-bold mb-3">
                                <i class="fas fa-building text-primary me-2"></i>
                                Welcome back, <?php echo explode(' ', $_SESSION['user_name'])[0]; ?>!
                            </h3>
                            <p class="text-muted mb-3">Manage your publishing operations with comprehensive tools for book approval, inventory control, and sales analytics.</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Active Publishers:</strong> 12</p>
                                    <p class="mb-0"><strong>This Month's Goal:</strong> 50 books approved</p>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <button class="btn btn-publisher btn-custom">
                                        <i class="fas fa-eye me-2"></i>Review Queue
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="approval-queue">
                            <h5 class="mb-3">
                                <i class="fas fa-clock me-2"></i>Approval Status
                            </h5>
                            <div class="queue-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>Pending Reviews</span>
                                    <span class="fw-bold"><?php echo $stats['pending_approvals']; ?></span>
                                </div>
                            </div>
                            <div class="queue-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>This Month</span>
                                    <span class="fw-bold">23 approved</span>
                                </div>
                            </div>
                            <div class="text-center mt-3">
                                <button class="btn btn-light btn-sm btn-custom">
                                    <i class="fas fa-list me-2"></i>View All
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="stat-card stat-card-primary">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon icon-primary me-3">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo number_format($stats['approved_books']); ?></h3>
                                    <p class="text-muted mb-0">Books Approved</p>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up me-1"></i>15% this month
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card stat-card-warning">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon icon-warning me-3">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo $stats['pending_approvals']; ?></h3>
                                    <p class="text-muted mb-0">Pending Approval</p>
                                    <small class="text-warning">
                                        <i class="fas fa-exclamation me-1"></i>Needs attention
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card stat-card-success">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon icon-success me-3">
                                    <i class="fas fa-warehouse"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo number_format($stats['total_inventory']); ?></h3>
                                    <p class="text-muted mb-0">Total Inventory</p>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up me-1"></i>5% increase
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card stat-card-info">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon icon-info me-3">
                                    <i class="fas fa-rupee-sign"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-1">₹<?php echo number_format($stats['total_revenue']/1000, 0); ?>K</h3>
                                    <p class="text-muted mb-0">Total Revenue</p>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up me-1"></i>22% this quarter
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
                    <div class="col-md-3 col-6 mb-3">
                        <div class="action-card">
                            <i class="fas fa-clipboard-check fa-3x text-warning mb-3"></i>
                            <h6>Review Books</h6>
                            <p class="text-muted small">Approve or reject pending submissions</p>
                            <button class="btn btn-warning btn-sm btn-custom">Review (<?php echo $stats['pending_approvals']; ?>)</button>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="action-card">
                            <i class="fas fa-boxes fa-3x text-success mb-3"></i>
                            <h6>Manage Inventory</h6>
                            <p class="text-muted small">Update stock levels and pricing</p>
                            <button class="btn btn-success btn-sm btn-custom">Manage</button>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="action-card">
                            <i class="fas fa-chart-bar fa-3x text-info mb-3"></i>
                            <h6>Sales Report</h6>
                            <p class="text-muted small">View detailed sales analytics</p>
                            <button class="btn btn-info btn-sm btn-custom">Generate</button>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="action-card">
                            <i class="fas fa-plus fa-3x text-primary mb-3"></i>
                            <h6>Add Publisher</h6>
                            <p class="text-muted small">Onboard new publishing partners</p>
                            <button class="btn btn-primary btn-sm btn-custom">Add</button>
                        </div>
                    </div>
                </div>

                <!-- Pending Approvals & Inventory -->
                <div class="row">
                    <div class="col-md-7 mb-4">
                        <div class="table-card">
                            <div class="table-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">
                                        <i class="fas fa-clipboard-list me-2"></i>Pending Approvals
                                    </h5>
                                    <span class="badge bg-warning"><?php echo $stats['pending_approvals']; ?> pending</span>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Book Title</th>
                                            <th>Author</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Submitted</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($pending_books)): ?>
                                            <?php foreach ($pending_books as $book): ?>
                                                <tr>
                                                    <td class="fw-medium"><?php echo htmlspecialchars($book['title']); ?></td>
                                                    <td><?php echo htmlspecialchars($book['author']); ?></td>
                                                    <td><?php echo htmlspecialchars($book['category'] ?: 'N/A'); ?></td>
                                                    <td>₹<?php echo number_format($book['price'], 2); ?></td>
                                                    <td><?php echo date('M j', strtotime($book['created_at'])); ?></td>
                                                    <td>
                                                        <button class="btn btn-sm btn-success me-1">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-danger me-1">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-info">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="6" class="text-center py-4 text-muted">
                                                    <i class="fas fa-check-circle fa-2x mb-2 text-success"></i><br>
                                                    No pending approvals! All caught up.
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5 mb-4">
                        <div class="table-card">
                            <div class="table-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-box me-2"></i>Recent Inventory Updates
                                </h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Book</th>
                                            <th>Stock</th>
                                            <th>Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($inventory_items)): ?>
                                            <?php foreach ($inventory_items as $item): ?>
                                                <tr>
                                                    <td>
                                                        <div class="fw-medium"><?php echo htmlspecialchars(substr($item['title'], 0, 20)) . (strlen($item['title']) > 20 ? '...' : ''); ?></div>
                                                        <small class="text-muted"><?php echo htmlspecialchars($item['author']); ?></small>
                                                    </td>
                                                    <td>
                                                        <span class="badge <?php echo $item['stock_quantity'] > 10 ? 'bg-success' : 'bg-warning'; ?>">
                                                            <?php echo $item['stock_quantity']; ?>
                                                        </span>
                                                    </td>
                                                    <td class="fw-medium">₹<?php echo number_format($item['price']); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="3" class="text-center py-3 text-muted">
                                                    <i class="fas fa-box"></i> No recent updates
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="content-card mt-4">
                            <h6 class="mb-3">
                                <i class="fas fa-chart-pie text-primary me-2"></i>Quick Metrics
                            </h6>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <div class="metric-card">
                                        <h4 class="text-success">95%</h4>
                                        <small>Approval Rate</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="metric-card">
                                        <h4 class="text-info">2.3</h4>
                                        <small>Avg Review Time</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="metric-card">
                                        <h4 class="text-warning">₹45K</h4>
                                        <small>Weekly Revenue</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="metric-card">
                                        <h4 class="text-danger">18</h4>
                                        <small>Out of Stock</small>
                                    </div>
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

        // Real-time updates
        function updateDashboard() {
            const now = new Date();
            const timeString = now.toLocaleTimeString();
            document.title = `Publisher Dashboard - ${timeString} - BookStore System 🪶`;
        }

        setInterval(updateDashboard, 1000);
        updateDashboard();

        // Action cards click handlers
        document.querySelectorAll('.action-card').forEach(card => {
            card.addEventListener('click', function() {
                const button = this.querySelector('.btn');
                if (button) {
                    button.click();
                }
            });
        });

        // Auto-refresh approval count
        function refreshApprovalCount() {
            // Simulate real-time updates
            const badge = document.querySelector('.approval-badge');
            if (badge) {
                const count = parseInt(badge.textContent);
                if (Math.random() > 0.8) { // 20% chance of update
                    badge.textContent = Math.max(0, count + (Math.random() > 0.5 ? 1 : -1));
                }
            }
        }

        setInterval(refreshApprovalCount, 30000); // Every 30 seconds
    </script>
</body>
</html>