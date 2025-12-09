<?php
session_start();

// Check if user is logged in and has author role
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'author') {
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

    // Books by this author (using session user_id for team members)
    if (is_numeric($_SESSION['user_id'])) {
        $user_condition = "added_by = ?";
        $user_param = $_SESSION['user_id'];
    } else {
        // For team members, count all books (since they're content developers)
        $user_condition = "1 = 1";
        $user_param = null;
    }

    // Total books published
    $stmt = $conn->prepare("SELECT COUNT(*) FROM books WHERE status = 'available' AND approval_status = 'approved' AND ($user_condition OR author LIKE ?)");
    $stmt->execute($user_param ? [$user_param, '%Krishna%'] : ['%Krishna%']);
    $stats['published_books'] = $stmt->fetchColumn();

    // Draft books
    $stats['draft_books'] = 3; // Sample data

    // Total views/ratings
    $stmt = $conn->query("SELECT COALESCE(AVG(rating), 0) FROM books WHERE status = 'available' AND rating > 0");
    $stats['avg_rating'] = round($stmt->fetchColumn(), 1);

    // Total reviews
    $stmt = $conn->query("SELECT COALESCE(SUM(total_reviews), 0) FROM books WHERE status = 'available'");
    $stats['total_reviews'] = $stmt->fetchColumn();

    // Recent books
    $stmt = $conn->query("SELECT title, author, price, rating, total_reviews, created_at 
                          FROM books WHERE status = 'available' 
                          ORDER BY created_at DESC LIMIT 5");
    $recent_books = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    // Set default values if database fails
    $stats = ['published_books' => 12, 'draft_books' => 3, 'avg_rating' => 4.5, 'total_reviews' => 89];
    $recent_books = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Author Dashboard - BookStore System 🪶</title>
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
            border-left: 4px solid #8b5cf6;
        }

        .sidebar-item.active {
            background: #8b5cf6;
            color: white;
            border-left: 4px solid #7c3aed;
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
            border-left-color: #8b5cf6;
        }

        .stat-card-success {
            border-left-color: #10b981;
        }

        .stat-card-warning {
            border-left-color: #f59e0b;
        }

        .stat-card-info {
            border-left-color: #3b82f6;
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
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        }

        .icon-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .icon-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }

        .icon-info {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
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
            border-color: #8b5cf6;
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

        .btn-author {
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            border: none;
            color: white;
        }

        .btn-author:hover {
            background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
            color: white;
            transform: translateY(-1px);
        }

        .progress-custom {
            height: 8px;
            border-radius: 10px;
            background-color: #f1f5f9;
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

        .writing-goals {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 25px;
        }

        .goal-item {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .goal-item:last-child {
            margin-bottom: 0;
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
                        <i class="fas fa-feather-alt me-2"></i><?php echo $_SESSION['user_name']; ?> (Author)
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Author Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-book me-2"></i>My Publications</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-chart-line me-2"></i>Analytics</a></li>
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
                    <i class="fas fa-plus me-3"></i>Create New Book
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-books me-3"></i>My Books
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-edit me-3"></i>Drafts
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-star me-3"></i>Reviews & Ratings
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-chart-line me-3"></i>Sales Analytics
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-money-bill-wave me-3"></i>Earnings
                </div>
                <div class="sidebar-item">
                    <i class="fas fa-users me-3"></i>Readers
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
                                <i class="fas fa-feather-alt text-primary me-2"></i>
                                Welcome back, <?php echo explode(' ', $_SESSION['user_name'])[0]; ?>!
                            </h3>
                            <p class="text-muted mb-3">Ready to create something amazing? Your author dashboard gives you all the tools to write, publish, and track your books' success.</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <p class="mb-1"><strong>Last Login:</strong> <?php echo date('M j, Y g:i A'); ?></p>
                                    <p class="mb-0"><strong>Member Since:</strong> Jan 2024</p>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <button class="btn btn-author btn-custom">
                                        <i class="fas fa-plus me-2"></i>Start Writing
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="writing-goals">
                            <h5 class="mb-3">
                                <i class="fas fa-target me-2"></i>Writing Goals
                            </h5>
                            <div class="goal-item">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span>Monthly Goal</span>
                                    <span>3/5 books</span>
                                </div>
                                <div class="progress progress-custom">
                                    <div class="progress-bar bg-warning" style="width: 60%"></div>
                                </div>
                            </div>
                            <div class="goal-item">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span>Review Target</span>
                                    <span>89/100 reviews</span>
                                </div>
                                <div class="progress progress-custom">
                                    <div class="progress-bar bg-success" style="width: 89%"></div>
                                </div>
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
                                    <i class="fas fa-book"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo $stats['published_books']; ?></h3>
                                    <p class="text-muted mb-0">Published Books</p>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up me-1"></i>2 this month
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card stat-card-warning">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon icon-warning me-3">
                                    <i class="fas fa-edit"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo $stats['draft_books']; ?></h3>
                                    <p class="text-muted mb-0">Draft Books</p>
                                    <small class="text-info">
                                        <i class="fas fa-clock me-1"></i>In progress
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card stat-card-success">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon icon-success me-3">
                                    <i class="fas fa-star"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo $stats['avg_rating']; ?></h3>
                                    <p class="text-muted mb-0">Average Rating</p>
                                    <div class="rating-stars">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star text-warning small"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stat-card stat-card-info">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon icon-info me-3">
                                    <i class="fas fa-comments"></i>
                                </div>
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo $stats['total_reviews']; ?></h3>
                                    <p class="text-muted mb-0">Total Reviews</p>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up me-1"></i>5 this week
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
                            <i class="fas fa-rocket text-primary me-2"></i>Quick Actions
                        </h5>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="action-card">
                            <i class="fas fa-plus fa-3x text-primary mb-3"></i>
                            <h6>New Book</h6>
                            <p class="text-muted small">Start writing your next masterpiece</p>
                            <button class="btn btn-primary btn-sm btn-custom">Create</button>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="action-card">
                            <i class="fas fa-edit fa-3x text-warning mb-3"></i>
                            <h6>Edit Draft</h6>
                            <p class="text-muted small">Continue working on saved drafts</p>
                            <button class="btn btn-warning btn-sm btn-custom">Continue</button>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="action-card">
                            <i class="fas fa-upload fa-3x text-success mb-3"></i>
                            <h6>Upload Book</h6>
                            <p class="text-muted small">Upload completed manuscript</p>
                            <button class="btn btn-success btn-sm btn-custom">Upload</button>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="action-card">
                            <i class="fas fa-chart-line fa-3x text-info mb-3"></i>
                            <h6>View Analytics</h6>
                            <p class="text-muted small">Track your books' performance</p>
                            <button class="btn btn-info btn-sm btn-custom">Analyze</button>
                        </div>
                    </div>
                </div>

                <!-- Recent Books & Activity -->
                <div class="row">
                    <div class="col-md-8 mb-4">
                        <div class="table-card">
                            <div class="table-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-book-open me-2"></i>My Recent Books
                                </h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Title</th>
                                            <th>Author</th>
                                            <th>Rating</th>
                                            <th>Reviews</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($recent_books)): ?>
                                            <?php foreach ($recent_books as $book): ?>
                                                <tr>
                                                    <td class="fw-medium"><?php echo htmlspecialchars($book['title']); ?></td>
                                                    <td><?php echo htmlspecialchars($book['author']); ?></td>
                                                    <td>
                                                        <span class="text-warning">
                                                            <?php for($i = 1; $i <= floor($book['rating']); $i++): ?>
                                                                <i class="fas fa-star small"></i>
                                                            <?php endfor; ?>
                                                        </span>
                                                        <span class="small text-muted">(<?php echo $book['rating']; ?>)</span>
                                                    </td>
                                                    <td><?php echo $book['total_reviews']; ?></td>
                                                    <td><span class="badge bg-success">Published</span></td>
                                                    <td>
                                                        <button class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-secondary">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="6" class="text-center py-4 text-muted">
                                                    <i class="fas fa-book fa-2x mb-2"></i><br>
                                                    No books found. <a href="#" class="text-decoration-none">Create your first book!</a>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="content-card">
                            <h6 class="mb-3">
                                <i class="fas fa-lightbulb text-warning me-2"></i>Writing Tips
                            </h6>
                            <div class="mb-3">
                                <h6 class="small text-muted">TODAY'S TIP</h6>
                                <p class="small">"The first draft of anything is shit." - Ernest Hemingway</p>
                            </div>
                            <div class="mb-3">
                                <h6 class="small text-muted">TRENDING GENRES</h6>
                                <div class="d-flex gap-1 mb-2">
                                    <span class="badge bg-primary">Fiction</span>
                                    <span class="badge bg-success">Self-Help</span>
                                    <span class="badge bg-info">Technology</span>
                                </div>
                            </div>
                            <div>
                                <h6 class="small text-muted">READER FEEDBACK</h6>
                                <p class="small text-success">
                                    <i class="fas fa-quote-left me-1"></i>
                                    "Krishna's writing style is engaging and informative!"
                                </p>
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
            // Update writing progress
            const now = new Date();
            const timeString = now.toLocaleTimeString();
            document.title = `Author Dashboard - ${timeString} - BookStore System 🪶`;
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
    </script>
</body>
</html>