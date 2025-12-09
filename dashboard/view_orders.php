<?php
session_start();

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add') {
        $book_id = $_POST['book_id'];
        if (isset($_SESSION['cart'][$book_id])) {
            $_SESSION['cart'][$book_id]++;
        } else {
            $_SESSION['cart'][$book_id] = 1;
        }
    } elseif ($action == 'update') {
        $book_id = $_POST['book_id'];
        $quantity = max(1, intval($_POST['quantity']));
        $_SESSION['cart'][$book_id] = $quantity;
    } elseif ($action == 'remove') {
        $book_id = $_POST['book_id'];
        unset($_SESSION['cart'][$book_id]);
    } elseif ($action == 'clear') {
        $_SESSION['cart'] = [];
    }
    
    header('Location: cart.php');
    exit();
}

// Get cart items
$cart_items = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    try {
        $conn = new PDO("mysql:host=localhost;dbname=bookstore_db", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $ids = array_keys($_SESSION['cart']);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $conn->prepare("SELECT * FROM books WHERE id IN ($placeholders)");
        $stmt->execute($ids);
        $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($books as $book) {
            $quantity = $_SESSION['cart'][$book['id']];
            $subtotal = $book['price'] * $quantity;
            $total += $subtotal;
            
            $cart_items[] = [
                'book' => $book,
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
        }
    } catch(PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}

$cart_count = array_sum($_SESSION['cart'] ?? []);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding-bottom: 40px;
        }
        
        .navbar-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px 0;
            box-shadow: 0 5px 30px rgba(0,0,0,0.15);
        }
        
        .navbar-brand {
            color: white !important;
            font-weight: 800;
            font-size: 1.8rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .nav-link-custom {
            color: white !important;
            margin: 0 10px;
            padding: 8px 20px;
            border-radius: 25px;
            transition: all 0.3s;
            font-weight: 600;
        }
        
        .nav-link-custom:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }
        
        .cart-header {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            margin: 40px auto 30px;
            max-width: 1400px;
            animation: slideDown 0.6s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .cart-title {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text; /* unprefixed fallback */
            color: transparent;    /* ensure gradient shows in non-supporting browsers */
            margin-bottom: 10px;
        }
        
        .cart-subtitle {
            color: #6b7280;
            font-size: 1.1rem;
        }
        
        .cart-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .cart-item {
            background: white;
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: fadeInUp 0.5s ease forwards;
            opacity: 0;
        }
        
        .cart-item:nth-child(1) { animation-delay: 0.1s; }
        .cart-item:nth-child(2) { animation-delay: 0.2s; }
        .cart-item:nth-child(3) { animation-delay: 0.3s; }
        .cart-item:nth-child(4) { animation-delay: 0.4s; }
        .cart-item:nth-child(5) { animation-delay: 0.5s; }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .cart-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .book-thumbnail {
            width: 120px;
            height: 160px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .book-details h5 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 10px;
        }
        
        .book-author {
            color: #6b7280;
            font-size: 1rem;
            margin-bottom: 15px;
        }
        
        .book-price {
            font-size: 1.8rem;
            font-weight: 800;
            color: #16a34a;
        }
        
        .quantity-control {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #f9fafb;
            padding: 10px 20px;
            border-radius: 12px;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.06);
        }
        
        .quantity-input {
            width: 80px;
            text-align: center;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 8px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s;
        }
        
        .quantity-input:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn-remove {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }
        
        .btn-remove:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
        }
        
        .cart-summary {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            position: sticky;
            top: 20px;
            animation: fadeInRight 0.6s ease;
        }
        
        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .summary-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: #1f2937;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px solid #f3f4f6;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            font-size: 1.1rem;
        }
        
        .summary-label {
            color: #6b7280;
            font-weight: 600;
        }
        
        .summary-value {
            font-weight: 700;
            color: #1f2937;
        }
        
        .summary-total {
            border-top: 3px solid #f3f4f6;
            margin-top: 20px;
            padding-top: 20px;
        }
        
        .total-amount {
            font-size: 2rem;
            font-weight: 800;
            color: #16a34a;
        }
        
        .payment-badge {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            text-align: center;
            font-weight: 700;
            margin: 20px 0;
            box-shadow: 0 4px 15px rgba(251, 191, 36, 0.3);
        }
        
        .btn-checkout {
            background: linear-gradient(135deg, #16a34a 0%, #059669 100%);
            color: white;
            border: none;
            padding: 18px;
            border-radius: 12px;
            font-size: 1.3rem;
            font-weight: 800;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 8px 25px rgba(5, 150, 105, 0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .btn-checkout:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(5, 150, 105, 0.4);
        }
        
        .btn-clear {
            background: transparent;
            border: 2px solid #ef4444;
            color: #ef4444;
            padding: 12px;
            border-radius: 12px;
            font-weight: 700;
            width: 100%;
            margin-top: 15px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-clear:hover {
            background: #ef4444;
            color: white;
            transform: translateY(-2px);
        }
        
        .empty-cart {
            text-align: center;
            padding: 100px 40px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            animation: fadeIn 0.6s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .empty-icon {
            font-size: 6rem;
            color: #d1d5db;
            margin-bottom: 30px;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        .empty-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #1f2937;
            margin-bottom: 15px;
        }
        
        .empty-text {
            color: #6b7280;
            font-size: 1.2rem;
            margin-bottom: 40px;
        }
        
        .btn-browse {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }
        
        .btn-browse:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a href="index.php" class="navbar-brand">
                <i class="fas fa-book"></i> BookStore
            </a>
            <div>
                <a href="index.php" class="nav-link-custom">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="cart.php" class="nav-link-custom">
                    <i class="fas fa-shopping-cart"></i> Cart (<?php echo $cart_count; ?>)
                </a>
                <a href="team.php" class="nav-link-custom">
                    <i class="fas fa-users"></i> Team
                </a>
            </div>
        </div>
    </nav>

    <!-- Cart Header -->
    <div class="cart-header text-center">
        <h1 class="cart-title">
            <i class="fas fa-shopping-cart"></i> Your Shopping Cart
        </h1>
        <p class="cart-subtitle">
            <?php if (!empty($cart_items)): ?>
                You have <?php echo count($cart_items); ?> item(s) in your cart
            <?php else: ?>
                Your cart is waiting to be filled with amazing books!
            <?php endif; ?>
        </p>
    </div>

    <div class="cart-container">
        <?php if (empty($cart_items)): ?>
            <!-- Empty Cart -->
            <div class="empty-cart">
                <div class="empty-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h2 class="empty-title">Your Cart is Empty</h2>
                <p class="empty-text">Looks like you haven't added any books yet. Start exploring our collection!</p>
                <a href="index.php" class="btn-browse">
                    <i class="fas fa-book-open"></i> Browse Books
                </a>
            </div>
        <?php else: ?>
            <!-- Cart Items & Summary -->
            <div class="row">
                <!-- Items List -->
                <div class="col-lg-8">
                    <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center">
                                <img src="<?php echo htmlspecialchars($item['book']['image_url']); ?>" alt="" class="book-thumbnail">
                            </div>
                            <div class="col-md-4 book-details">
                                <h5><?php echo htmlspecialchars($item['book']['title']); ?></h5>
                                <p class="book-author">by <?php echo htmlspecialchars($item['book']['author']); ?></p>
                                <div class="book-price">₹<?php echo number_format($item['book']['price'], 2); ?></div>
                            </div>
                            <div class="col-md-3">
                                <form method="POST" class="quantity-control">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="book_id" value="<?php echo $item['book']['id']; ?>">
                                    <label><strong>Qty:</strong></label>
                                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="10" class="quantity-input" onchange="this.form.submit()">
                                </form>
                            </div>
                            <div class="col-md-3 text-end">
                                <div style="font-size: 1.5rem; font-weight: 800; color: #16a34a; margin-bottom: 15px;">
                                    ₹<?php echo number_format($item['subtotal'], 2); ?>
                                </div>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="book_id" value="<?php echo $item['book']['id']; ?>">
                                    <button type="submit" class="btn-remove">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Summary Card -->
                <div class="col-lg-4">
                    <div class="cart-summary">
                        <h3 class="summary-title">
                            <i class="fas fa-receipt"></i> Order Summary
                        </h3>
                        
                        <div class="summary-row">
                            <span class="summary-label">Subtotal:</span>
                            <span class="summary-value">₹<?php echo number_format($total, 2); ?></span>
                        </div>
                        
                        <div class="summary-row">
                            <span class="summary-label">Shipping:</span>
                            <span class="summary-value" style="color: #16a34a; font-weight: 800;">FREE</span>
                        </div>
                        
                        <div class="summary-row">
                            <span class="summary-label">Tax (0%):</span>
                            <span class="summary-value">₹0.00</span>
                        </div>
                        
                        <div class="summary-row summary-total">
                            <span class="summary-label" style="font-size: 1.3rem;">Total:</span>
                            <span class="total-amount">₹<?php echo number_format($total, 2); ?></span>
                        </div>
                        
                        <div class="payment-badge">
                            <i class="fas fa-money-bill-wave"></i> Cash on Delivery Available
                        </div>
                        
                        <a href="checkout.php" class="btn-checkout">
                            <i class="fas fa-lock"></i> Proceed to Checkout
                        </a>
                        
                        <form method="POST">
                            <input type="hidden" name="action" value="clear">
                            <button type="submit" class="btn-clear" onclick="return confirm('Are you sure you want to clear your cart?')">
                                <i class="fas fa-trash-alt"></i> Clear Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
