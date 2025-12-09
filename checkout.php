<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    
    if (!empty($_SESSION['cart'])) {
        try {
            $conn = new PDO("mysql:host=localhost;dbname=bookstore_db", "root", "");
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Calculate total
            $ids = array_keys($_SESSION['cart']);
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $conn->prepare("SELECT * FROM books WHERE id IN ($placeholders)");
            $stmt->execute($ids);
            $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $total = 0;
            foreach ($books as $book) {
                $total += $book['price'] * $_SESSION['cart'][$book['id']];
            }
            
            // Create order
            $stmt = $conn->prepare("INSERT INTO orders (customer_name, customer_email, customer_phone, delivery_address, total_amount, payment_method, status) VALUES (?, ?, ?, ?, ?, 'cash', 'pending')");
            $stmt->execute([$name, $email, $phone, $address, $total]);
            $order_id = $conn->lastInsertId();
            
            // Create order items
            foreach ($books as $book) {
                $quantity = $_SESSION['cart'][$book['id']];
                $price = $book['price'];
                $stmt = $conn->prepare("INSERT INTO order_items (order_id, book_id, quantity, price) VALUES (?, ?, ?, ?)");
                $stmt->execute([$order_id, $book['id'], $quantity, $price]);
            }
            
            // Clear cart
            $_SESSION['cart'] = [];
            
            header('Location: order_success.php?order_id=' . $order_id);
            exit();
            
        } catch(PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f5f5f5; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 15px 0; }
        .navbar-brand { color: white !important; font-weight: 700; font-size: 1.5rem; }
        .navbar a { color: white !important; margin: 0 15px; text-decoration: none; }
        .checkout-container { max-width: 800px; margin: 40px auto; background: white; border-radius: 20px; padding: 40px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
        .form-label { font-weight: 600; color: #374151; }
        .form-control { border-radius: 8px; padding: 12px; }
        .btn-place-order { background: linear-gradient(135deg, #16a34a 0%, #059669 100%); color: white; padding: 15px; font-size: 1.2rem; font-weight: 600; border: none; border-radius: 10px; width: 100%; }
        .payment-method { background: #f9fafb; padding: 20px; border-radius: 10px; border: 2px solid #e5e7eb; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="navbar-brand"><i class="fas fa-book"></i> BookStore</a>
            <div>
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <a href="cart.php"><i class="fas fa-shopping-cart"></i> Cart</a>
                <a href="team.php"><i class="fas fa-users"></i> Team</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="checkout-container">
            <h1 class="mb-4"><i class="fas fa-credit-card"></i> Checkout</h1>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Phone Number *</label>
                    <input type="tel" name="phone" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Delivery Address *</label>
                    <textarea name="address" class="form-control" rows="3" required></textarea>
                </div>
                
                <div class="payment-method mb-4">
                    <h5 class="mb-3"><i class="fas fa-money-bill-wave"></i> Payment Method</h5>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cash" checked>
                        <label class="form-check-label" for="cod">
                            <strong>Cash on Delivery</strong><br>
                            <small class="text-muted">Pay when you receive your order</small>
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="btn-place-order"><i class="fas fa-check-circle"></i> Place Order</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
