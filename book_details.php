<?php
session_start();
$book_id = $_GET['id'] ?? 0;

try {
    $conn = new PDO("mysql:host=localhost;dbname=bookstore_db", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get book details
    $stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$book_id]);
    $book = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$book) {
        header('Location: index.php');
        exit();
    }
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($book['title']); ?> - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f5f5f5; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 15px 0; }
        .navbar-brand { color: white !important; font-weight: 700; font-size: 1.5rem; }
        .navbar a { color: white !important; margin: 0 15px; text-decoration: none; }
        .book-detail-container { max-width: 1200px; margin: 40px auto; background: white; border-radius: 20px; padding: 40px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
        .book-image { max-width: 100%; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .book-title { font-size: 2.5rem; font-weight: 800; color: #1f2937; margin-bottom: 10px; }
        .book-author { font-size: 1.3rem; color: #6b7280; margin-bottom: 20px; }
        .book-price { font-size: 2rem; font-weight: 700; color: #16a34a; margin: 20px 0; }
        .book-description { font-size: 1.1rem; line-height: 1.8; color: #4b5563; margin: 30px 0; }
        .btn-add-cart { background: linear-gradient(135deg, #16a34a 0%, #059669 100%); color: white; padding: 15px 40px; font-size: 1.2rem; font-weight: 600; border: none; border-radius: 10px; box-shadow: 0 10px 20px rgba(16,163,74,0.3); transition: all 0.3s; }
        .btn-add-cart:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(16,163,74,0.4); }
        .book-info-item { padding: 15px 0; border-bottom: 1px solid #e5e7eb; }
        .book-info-label { font-weight: 600; color: #6b7280; }
        .book-info-value { color: #1f2937; }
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

    <!-- Book Detail -->
    <div class="container">
        <div class="book-detail-container">
            <div class="row">
                <div class="col-md-5">
                    <img src="<?php echo htmlspecialchars($book['image_url']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>" class="book-image">
                </div>
                <div class="col-md-7">
                    <h1 class="book-title"><?php echo htmlspecialchars($book['title']); ?></h1>
                    <p class="book-author">by <?php echo htmlspecialchars($book['author']); ?></p>
                    
                    <div class="book-price">₹<?php echo number_format($book['price'], 2); ?></div>
                    
                    <div class="book-info-item">
                        <span class="book-info-label">ISBN:</span>
                        <span class="book-info-value"><?php echo htmlspecialchars($book['isbn']); ?></span>
                    </div>
                    
                    <div class="book-info-item">
                        <span class="book-info-label">Publisher:</span>
                        <span class="book-info-value"><?php echo htmlspecialchars($book['publisher']); ?></span>
                    </div>
                    
                    <div class="book-info-item">
                        <span class="book-info-label">Category:</span>
                        <span class="book-info-value"><?php echo htmlspecialchars($book['category']); ?></span>
                    </div>
                    
                    <div class="book-info-item">
                        <span class="book-info-label">Stock:</span>
                        <span class="book-info-value"><?php echo $book['stock_quantity']; ?> available</span>
                    </div>
                    
                    <p class="book-description"><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
                    
                    <form method="POST" action="cart.php">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                        <button type="submit" class="btn-add-cart">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
