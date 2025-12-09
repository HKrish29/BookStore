<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'delivery_agent') {
    header('Location: ../login/login.php');
    exit();
}

try {
    $conn = new PDO("mysql:host=localhost;dbname=bookstore_db", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$user_id = $_SESSION['user_id'];
$agent_name = $_SESSION['user_name'];

// Get agent
$stmt = $conn->prepare("SELECT * FROM delivery_agents WHERE user_id = ?");
$stmt->execute([$user_id]);
$agent = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$agent) {
    $agent_code = 'DA' . str_pad(rand(100, 999), 3, '0', STR_PAD_LEFT);
    $stmt = $conn->prepare("INSERT INTO delivery_agents (user_id, agent_code, name, email, phone) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $agent_code, $agent_name, $_SESSION['email'] ?? '', $_SESSION['phone'] ?? '']);
    $stmt = $conn->prepare("SELECT * FROM delivery_agents WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $agent = $stmt->fetch(PDO::FETCH_ASSOC);
}

// FIXED: No more rating errors - using COALESCE to handle NULL
$stmt = $conn->prepare("
    SELECT d.*, 
    COALESCE(d.rating, 0) as rating,
    CASE 
        WHEN d.status = 'assigned' THEN 'Assigned'
        WHEN d.status = 'picked_up' THEN 'Picked Up'
        WHEN d.status = 'in_transit' THEN 'In Transit'
        WHEN d.status = 'delivered' THEN 'Delivered'
        WHEN d.status = 'failed' THEN 'Failed'
    END as status_text
    FROM deliveries d
    WHERE d.agent_id = ?
    ORDER BY 
        CASE d.status
            WHEN 'assigned' THEN 1
            WHEN 'picked_up' THEN 2
            WHEN 'in_transit' THEN 3
            WHEN 'delivered' THEN 4
            WHEN 'failed' THEN 5
        END,
        d.assigned_at DESC
    LIMIT 20
");
$stmt->execute([$agent['id']]);
$deliveries = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Statistics
$stats_query = "
    SELECT 
        COUNT(*) as total_deliveries,
        COUNT(CASE WHEN status = 'assigned' THEN 1 END) as pending,
        COUNT(CASE WHEN status IN ('picked_up', 'in_transit') THEN 1 END) as active,
        COUNT(CASE WHEN status = 'delivered' THEN 1 END) as completed,
        COUNT(CASE WHEN status = 'delivered' AND DATE(delivered_at) = CURDATE() THEN 1 END) as today,
        COALESCE(SUM(CASE WHEN status = 'delivered' AND DATE(delivered_at) = CURDATE() THEN delivery_fee ELSE 0 END), 0) as today_earnings,
        COALESCE(AVG(CASE WHEN status = 'delivered' AND rating > 0 THEN rating ELSE NULL END), 0) as avg_rating
    FROM deliveries
    WHERE agent_id = ?
";
$stmt = $conn->prepare($stats_query);
$stmt->execute([$agent['id']]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle status updates
if (($_POST['action'] ?? '') == 'update_status') {
    $delivery_id = $_POST['delivery_id'];
    $new_status = $_POST['new_status'];

    $update_query = "UPDATE deliveries SET status = ?";
    $params = [$new_status, $delivery_id];

    if ($new_status == 'picked_up') {
        $update_query .= ", picked_up_at = NOW()";
    } elseif ($new_status == 'delivered') {
        $update_query .= ", delivered_at = NOW()";
    }

    $update_query .= " WHERE id = ? AND agent_id = ?";
    $params[] = $agent['id'];

    $stmt = $conn->prepare($update_query);
    $stmt->execute($params);

    header('Location: delivery_agent.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f5f5f5; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 15px 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .navbar-container { max-width: 1400px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { font-size: 1.5rem; font-weight: 700; }
        .logout-btn { background: rgba(255,255,255,0.2); color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; }
        .container { max-width: 1400px; margin: 30px auto; padding: 0 30px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .stat-card.primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .stat-card.success { background: linear-gradient(135deg, #16a34a 0%, #059669 100%); color: white; }
        .stat-card.warning { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; }
        .stat-card.info { background: linear-gradient(135deg, #0891b2 0%, #06b6d4 100%); color: white; }
        .stat-icon { font-size: 2.5rem; margin-bottom: 15px; opacity: 0.9; }
        .stat-value { font-size: 2.5rem; font-weight: 800; margin-bottom: 5px; }
        .stat-label { font-size: 1rem; opacity: 0.9; font-weight: 500; }
        .section-title { font-size: 1.8rem; font-weight: 700; color: #1f2937; margin-bottom: 20px; }
        .delivery-card { background: white; border-radius: 20px; padding: 30px; margin-bottom: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .delivery-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 2px solid #f0f2f5; }
        .delivery-id { font-size: 1.3rem; font-weight: 700; color: #1f2937; }
        .status-badge { padding: 8px 16px; border-radius: 20px; font-size: 0.9rem; font-weight: 600; text-transform: uppercase; }
        .status-assigned { background: #fef3c7; color: #92400e; }
        .status-picked-up { background: #dbeafe; color: #1e40af; }
        .status-in-transit { background: #d1fae5; color: #065f46; }
        .status-delivered { background: #dcfce7; color: #166534; }
        .info-item { margin-bottom: 15px; }
        .info-label { font-size: 0.85rem; color: #6b7280; font-weight: 600; text-transform: uppercase; margin-bottom: 5px; }
        .info-value { font-size: 1rem; color: #1f2937; font-weight: 500; }
        .btn-action { padding: 12px 24px; border-radius: 10px; font-weight: 600; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; margin-right: 10px; transition: all 0.3s; }
        .btn-pickup { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; }
        .btn-transit { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; }
        .btn-deliver { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; }
        .btn-call { background: white; color: #667eea; border: 2px solid #667eea; }
        .no-deliveries { text-align: center; padding: 60px; background: white; border-radius: 20px; }
        .no-deliveries-icon { font-size: 4rem; color: #d1d5db; margin-bottom: 20px; }
        .performance-summary { background: white; padding: 30px; border-radius: 20px; margin-bottom: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .rating-stars { color: #f59e0b; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand"><i class="fas fa-truck-fast"></i> Delivery Hub</div>
            <div>
                <span><?php echo htmlspecialchars($agent_name); ?></span> |
                <a href="../login/logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2 style="margin-bottom: 30px;">Welcome, <?php echo htmlspecialchars($agent_name); ?>!</h2>

        <div class="stats-grid">
            <div class="stat-card warning">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-value"><?php echo $stats['pending']; ?></div>
                <div class="stat-label">Pending Pickups</div>
            </div>
            <div class="stat-card info">
                <div class="stat-icon"><i class="fas fa-truck-moving"></i></div>
                <div class="stat-value"><?php echo $stats['active']; ?></div>
                <div class="stat-label">Active Deliveries</div>
            </div>
            <div class="stat-card success">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-value"><?php echo $stats['completed']; ?></div>
                <div class="stat-label">Total Completed</div>
            </div>
            <div class="stat-card primary">
                <div class="stat-icon"><i class="fas fa-rupee-sign"></i></div>
                <div class="stat-value">₹<?php echo number_format($stats['today_earnings'], 0); ?></div>
                <div class="stat-label">Today's Earnings</div>
            </div>
        </div>

        <!-- Performance Summary - FIXED RATING DISPLAY -->
        <div class="performance-summary">
            <h3 style="margin-bottom: 20px;"><i class="fas fa-trophy"></i> Performance Summary</h3>
            <div class="info-item">
                <div class="info-label">Success Rate</div>
                <div class="info-value"><?php echo $stats['completed'] > 0 ? round(($stats['completed'] / $stats['total_deliveries']) * 100) : 0; ?>%</div>
            </div>
            <div class="info-item">
                <div class="info-label">Total Deliveries</div>
                <div class="info-value"><?php echo $stats['total_deliveries']; ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Average Fee per Delivery</div>
                <div class="info-value">₹<?php echo number_format($stats['today_earnings'] / max($stats['today'], 1), 2); ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Customer Rating</div>
                <div class="info-value">
                    <?php if ($stats['avg_rating'] > 0): ?>
                        <span class="rating-stars">
                            <?php for($i=1; $i<=5; $i++): ?>
                                <i class="fas fa-star<?php echo $i <= round($stats['avg_rating']) ? '' : '-o'; ?>"></i>
                            <?php endfor; ?>
                        </span>
                        <?php echo number_format($stats['avg_rating'], 1); ?>/5
                    <?php else: ?>
                        <span style="color: #9ca3af;">No ratings yet</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <h3 class="section-title"><i class="fas fa-list-check"></i> My Deliveries (<?php echo count($deliveries); ?>)</h3>

        <?php if (empty($deliveries)): ?>
            <div class="no-deliveries">
                <div class="no-deliveries-icon"><i class="fas fa-box-open"></i></div>
                <h3>No Deliveries Assigned</h3>
                <p>You don't have any deliveries at the moment. Check back later or contact dispatch.</p>
            </div>
        <?php else: ?>
            <?php foreach ($deliveries as $delivery): ?>
            <div class="delivery-card">
                <div class="delivery-header">
                    <div class="delivery-id">Order #<?php echo $delivery['order_id']; ?></div>
                    <span class="status-badge status-<?php echo str_replace('_', '-', $delivery['status']); ?>">
                        <?php echo $delivery['status_text']; ?>
                    </span>
                </div>

                <div class="info-item">
                    <div class="info-label"><i class="fas fa-user"></i> Customer</div>
                    <div class="info-value"><?php echo htmlspecialchars($delivery['customer_name']); ?> - <?php echo htmlspecialchars($delivery['customer_phone']); ?></div>
                </div>

                <div class="info-item">
                    <div class="info-label"><i class="fas fa-location-dot"></i> Delivery Address</div>
                    <div class="info-value"><?php echo htmlspecialchars($delivery['delivery_address']); ?></div>
                </div>

                <div class="info-item">
                    <div class="info-label"><i class="fas fa-rupee-sign"></i> Fee</div>
                    <div class="info-value">₹<?php echo number_format($delivery['delivery_fee'], 2); ?></div>
                </div>

                <div style="margin-top: 20px;">
                    <?php if ($delivery['status'] == 'assigned'): ?>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="delivery_id" value="<?php echo $delivery['id']; ?>">
                            <input type="hidden" name="new_status" value="picked_up">
                            <button type="submit" class="btn-action btn-pickup">
                                <i class="fas fa-box-open"></i> Mark as Picked Up
                            </button>
                        </form>
                    <?php elseif ($delivery['status'] == 'picked_up'): ?>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="delivery_id" value="<?php echo $delivery['id']; ?>">
                            <input type="hidden" name="new_status" value="in_transit">
                            <button type="submit" class="btn-action btn-transit">
                                <i class="fas fa-truck-fast"></i> Start Delivery
                            </button>
                        </form>
                    <?php elseif ($delivery['status'] == 'in_transit'): ?>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="delivery_id" value="<?php echo $delivery['id']; ?>">
                            <input type="hidden" name="new_status" value="delivered">
                            <button type="submit" class="btn-action btn-deliver">
                                <i class="fas fa-circle-check"></i> Mark as Delivered
                            </button>
                        </form>
                    <?php endif; ?>

                    <a href="tel:<?php echo $delivery['customer_phone']; ?>" class="btn-action btn-call">
                        <i class="fas fa-phone-volume"></i> Call Customer
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>