<?php
session_start();
$order_id = $_GET['order_id'] ?? 0;

// Fetch order details
try {
    $conn = new PDO("mysql:host=localhost;dbname=bookstore_db", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
} catch(PDOException $e) {
    $order = null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Confetti Animation */
        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            background: #f0f;
            animation: confetti-fall 3s linear infinite;
        }
        
        @keyframes confetti-fall {
            to {
                transform: translateY(100vh) rotate(360deg);
            }
        }
        
        .confetti:nth-child(1) { left: 10%; background: #ff6b6b; animation-delay: 0s; }
        .confetti:nth-child(2) { left: 20%; background: #4ecdc4; animation-delay: 0.2s; }
        .confetti:nth-child(3) { left: 30%; background: #ffe66d; animation-delay: 0.4s; }
        .confetti:nth-child(4) { left: 40%; background: #95e1d3; animation-delay: 0.6s; }
        .confetti:nth-child(5) { left: 50%; background: #f38181; animation-delay: 0.8s; }
        .confetti:nth-child(6) { left: 60%; background: #aa96da; animation-delay: 1s; }
        .confetti:nth-child(7) { left: 70%; background: #fcbad3; animation-delay: 1.2s; }
        .confetti:nth-child(8) { left: 80%; background: #a8e6cf; animation-delay: 1.4s; }
        .confetti:nth-child(9) { left: 90%; background: #ffd3b6; animation-delay: 1.6s; }
        
        .success-container {
            background: white;
            border-radius: 30px;
            padding: 60px 50px;
            max-width: 700px;
            width: 100%;
            box-shadow: 0 30px 90px rgba(0,0,0,0.3);
            position: relative;
            z-index: 10;
            animation: popIn 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        
        @keyframes popIn {
            0% {
                transform: scale(0.5);
                opacity: 0;
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }
        
        .success-icon-wrapper {
            width: 120px;
            height: 120px;
            margin: 0 auto 30px;
            background: linear-gradient(135deg, #16a34a 0%, #059669 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 15px 40px rgba(5, 150, 105, 0.4);
            animation: pulse 2s infinite;
            position: relative;
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 15px 40px rgba(5, 150, 105, 0.4);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 20px 50px rgba(5, 150, 105, 0.6);
            }
        }
        
        .success-icon {
            font-size: 4rem;
            color: white;
            animation: checkMark 1s ease-in-out;
        }
        
        @keyframes checkMark {
            0% {
                transform: scale(0) rotate(-45deg);
            }
            50% {
                transform: scale(1.2) rotate(10deg);
            }
            100% {
                transform: scale(1) rotate(0deg);
            }
        }
        
        .success-title {
            font-size: 2.8rem;
            font-weight: 900;
            background: linear-gradient(135deg, #16a34a 0%, #059669 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
                    background-clip: text; /* unprefixed fallback */
            text-align: center;
            margin-bottom: 15px;
            animation: slideUp 0.8s ease;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .success-subtitle {
            text-align: center;
            color: #6b7280;
            font-size: 1.2rem;
            margin-bottom: 40px;
            line-height: 1.8;
        }
        
        .order-id-card {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
            border: 2px solid #bbf7d0;
        }
        
        .order-id-label {
            font-size: 0.9rem;
            color: #15803d;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }
        
        .order-id-number {
            font-size: 2.2rem;
            font-weight: 900;
            color: #16a34a;
            font-family: 'Courier New', monospace;
        }
        
        .order-details {
            background: #f9fafb;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .detail-row:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            color: #6b7280;
            font-weight: 600;
        }
        
        .detail-value {
            font-weight: 700;
            color: #1f2937;
        }
        
        .delivery-timeline {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            border: 2px solid #fcd34d;
        }
        
        .timeline-icon {
            font-size: 2.5rem;
            color: #f59e0b;
            margin-bottom: 15px;
        }
        
        .timeline-title {
            font-size: 1.3rem;
            font-weight: 800;
            color: #92400e;
            margin-bottom: 10px;
        }
        
        .timeline-text {
            color: #78350f;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .payment-badge {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            padding: 15px 25px;
            border-radius: 12px;
            text-align: center;
            font-weight: 800;
            font-size: 1.1rem;
            margin-bottom: 30px;
            box-shadow: 0 6px 20px rgba(251, 191, 36, 0.4);
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn-home {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 16px 40px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 1.1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-home:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
            color: white;
        }
        
        .btn-track {
            background: white;
            color: #667eea;
            padding: 16px 40px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 1.1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            border: 3px solid #667eea;
        }
        
        .btn-track:hover {
            background: #667eea;
            color: white;
            transform: translateY(-3px);
        }
        
        .support-text {
            text-align: center;
            color: #9ca3af;
            font-size: 0.95rem;
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px solid #f3f4f6;
        }
        
        .support-text strong {
            color: #667eea;
        }
    </style>
</head>
<body>
    <!-- Confetti Elements -->
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>

    <!-- Success Container -->
    <div class="success-container">
        <!-- Success Icon -->
        <div class="success-icon-wrapper">
            <i class="fas fa-check success-icon"></i>
        </div>
        
        <!-- Title -->
        <h1 class="success-title">Order Confirmed!</h1>
        <p class="success-subtitle">
            🎉 Thank you for your order! Your books are being prepared for delivery.
            You will receive a confirmation email shortly.
        </p>
        
        <!-- Order ID Card -->
        <div class="order-id-card">
            <div class="order-id-label">Order ID</div>
            <div class="order-id-number">#<?php echo str_pad($order_id, 6, '0', STR_PAD_LEFT); ?></div>
        </div>
        
        <!-- Order Details -->
        <?php if ($order): ?>
        <div class="order-details">
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-user"></i> Customer Name:</span>
                <span class="detail-value"><?php echo htmlspecialchars($order['customer_name']); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-envelope"></i> Email:</span>
                <span class="detail-value"><?php echo htmlspecialchars($order['customer_email']); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-phone"></i> Phone:</span>
                <span class="detail-value"><?php echo htmlspecialchars($order['customer_phone']); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-rupee-sign"></i> Total Amount:</span>
                <span class="detail-value" style="color: #16a34a; font-size: 1.5rem;">₹<?php echo number_format($order['total_amount'], 2); ?></span>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Payment Badge -->
        <div class="payment-badge">
            <i class="fas fa-money-bill-wave"></i> Payment Method: Cash on Delivery
        </div>
        
        <!-- Delivery Timeline -->
        <div class="delivery-timeline text-center">
            <div class="timeline-icon">
                <i class="fas fa-shipping-fast"></i>
            </div>
            <div class="timeline-title">Estimated Delivery</div>
            <div class="timeline-text">3-5 Business Days</div>
        </div>
        
        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="index.php" class="btn-home">
                <i class="fas fa-home"></i> Back to Home
            </a>
            <a href="#" class="btn-track">
                <i class="fas fa-map-marker-alt"></i> Track Order
            </a>
        </div>
        
        <!-- Support Text -->
        <p class="support-text">
            Need help? Contact us at <strong>support@bookstore.com</strong> or call <strong>+91 98765 43210</strong>
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
