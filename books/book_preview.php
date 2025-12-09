<?php
session_start();

// Get book ID from URL parameter
$book_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

// Sample books data (in real app, this would come from database)
$books = array(
    1 => array(
        'title' => 'Database Management Systems',
        'author' => 'Prof. Ramesh Gupta',
        'category' => 'Academic',
        'price' => 450,
        'isbn' => '978-81-203-4567-8',
        'pages' => 420,
        'publisher' => 'Academic Publications',
        'language' => 'English',
        'publication_date' => '2023-08-15',
        'description' => 'This comprehensive textbook covers fundamental concepts of database management systems including relational database design, SQL programming, transaction processing, and database administration. Suitable for computer science and engineering students.',
        'image' => 'https://picsum.photos/300/400?random=11',
        'rating' => 4.2,
        'reviews' => 18,
        'stock' => 12,
        'tags' => array('Database', 'SQL', 'Academic', 'Computer Science')
    ),
    2 => array(
        'title' => 'Computer Networks',
        'author' => 'Dr. Anjali Sharma',
        'category' => 'Technology',
        'price' => 520,
        'isbn' => '978-81-203-5678-9',
        'pages' => 380,
        'publisher' => 'Tech Publications',
        'language' => 'English',
        'publication_date' => '2023-09-20',
        'description' => 'A detailed study of computer networks covering network protocols, network security, wireless networking, and network programming. Includes practical examples and case studies for better understanding.',
        'image' => 'https://picsum.photos/300/400?random=12',
        'rating' => 4.5,
        'reviews' => 24,
        'stock' => 8,
        'tags' => array('Networks', 'Protocols', 'Security', 'Engineering')
    ),
    3 => array(
        'title' => 'Software Engineering',
        'author' => 'Prof. Vikram Singh',
        'category' => 'Academic',
        'price' => 680,
        'isbn' => '978-81-203-6789-0',
        'pages' => 520,
        'publisher' => 'Engineering Press',
        'language' => 'English',
        'publication_date' => '2023-07-10',
        'description' => 'Comprehensive coverage of software engineering principles, methodologies, and practices. Includes software development life cycle, project management, testing strategies, and quality assurance.',
        'image' => 'https://picsum.photos/300/400?random=13',
        'rating' => 4.3,
        'reviews' => 31,
        'stock' => 15,
        'tags' => array('Software', 'Engineering', 'SDLC', 'Project Management')
    )
);

// Get book data or default to first book
$book = isset($books[$book_id]) ? $books[$book_id] : $books[1];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($book['title']); ?> - Digital Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            transition: all 0.3s ease;
        }
        .book-image {
            max-width: 100%;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .book-details {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .rating-stars {
            color: #ffc107;
        }
        .price-tag {
            font-size: 2rem;
            font-weight: 700;
            color: #28a745;
        }
        .book-tag {
            background: #e9ecef;
            color: #495057;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            margin: 0.2rem;
            display: inline-block;
        }
        .stock-indicator {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 600;
        }
        .in-stock {
            background: #d4edda;
            color: #155724;
        }
        .low-stock {
            background: #fff3cd;
            color: #856404;
        }

        /* Dark Mode Styles */
        [data-theme="dark"] {
            background-color: #1a1a1a;
            color: #ffffff;
        }
        [data-theme="dark"] .book-details {
            background: #2d2d2d;
            color: #ffffff;
        }
        [data-theme="dark"] .book-tag {
            background: #495057;
            color: #ffffff;
        }
    </style>
</head>
<body data-theme="light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../index.php">
                <i class="fas fa-book me-2"></i>Digital Library
            </a>
            <div class="navbar-nav ms-auto">
                <!-- Theme Toggle -->
                <button class="btn btn-outline-light me-3" onclick="toggleTheme()" id="themeToggle">
                    <i class="fas fa-moon"></i>
                </button>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="navbar-text text-white me-3">
                        Welcome, <?php echo $_SESSION['user_name']; ?>!
                    </span>
                    <a href="../cart.php" class="btn btn-warning me-2">
                        <i class="fas fa-shopping-cart"></i> Cart
                    </a>
                    <a href="../dashboard/<?php echo $_SESSION['user_role']; ?>.php" class="btn btn-light me-2">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                <?php else: ?>
                    <a href="../login/login.php" class="btn btn-light me-2">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="view_books.php">Books</a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($book['title']); ?></li>
            </ol>
        </nav>

        <div class="row">
            <!-- Book Image -->
            <div class="col-md-4 mb-4">
                <img src="<?php echo $book['image']; ?>" alt="<?php echo htmlspecialchars($book['title']); ?>" class="book-image">
            </div>

            <!-- Book Details -->
            <div class="col-md-8">
                <div class="book-details">
                    <h1 class="mb-3"><?php echo htmlspecialchars($book['title']); ?></h1>
                    <h5 class="text-muted mb-3">by <?php echo htmlspecialchars($book['author']); ?></h5>

                    <!-- Rating -->
                    <div class="mb-3">
                        <span class="rating-stars">
                            <?php
                            $rating = $book['rating'];
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= floor($rating)) {
                                    echo '<i class="fas fa-star"></i>';
                                } elseif ($i <= ceil($rating)) {
                                    echo '<i class="fas fa-star-half-alt"></i>';
                                } else {
                                    echo '<i class="far fa-star"></i>';
                                }
                            }
                            ?>
                        </span>
                        <span class="ms-2"><?php echo $book['rating']; ?>/5 (<?php echo $book['reviews']; ?> reviews)</span>
                    </div>

                    <!-- Price -->
                    <div class="mb-4">
                        <span class="price-tag">₹<?php echo $book['price']; ?></span>
                        <span class="text-muted ms-2">Free delivery on orders above ₹500</span>
                    </div>

                    <!-- Stock Status -->
                    <div class="mb-4">
                        <?php if ($book['stock'] > 5): ?>
                            <span class="stock-indicator in-stock">
                                <i class="fas fa-check-circle me-2"></i>In Stock (<?php echo $book['stock']; ?> available)
                            </span>
                        <?php else: ?>
                            <span class="stock-indicator low-stock">
                                <i class="fas fa-exclamation-triangle me-2"></i>Only <?php echo $book['stock']; ?> left in stock
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mb-4">
                        <button class="btn btn-success btn-lg me-3" onclick="addToCart(<?php echo $book_id; ?>)">
                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                        </button>
                        <button class="btn btn-outline-danger" onclick="addToWishlist(<?php echo $book_id; ?>)">
                            <i class="fas fa-heart me-2"></i>Add to Wishlist
                        </button>
                    </div>

                    <!-- Book Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <h6><strong>Book Details</strong></h6>
                            <ul class="list-unstyled">
                                <li><strong>ISBN:</strong> <?php echo $book['isbn']; ?></li>
                                <li><strong>Pages:</strong> <?php echo $book['pages']; ?></li>
                                <li><strong>Publisher:</strong> <?php echo $book['publisher']; ?></li>
                                <li><strong>Language:</strong> <?php echo $book['language']; ?></li>
                                <li><strong>Publication Date:</strong> <?php echo date('F j, Y', strtotime($book['publication_date'])); ?></li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6><strong>Category & Tags</strong></h6>
                            <p><strong>Category:</strong> <?php echo $book['category']; ?></p>
                            <div>
                                <?php foreach ($book['tags'] as $tag): ?>
                                    <span class="book-tag"><?php echo $tag; ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="book-details">
                    <h4 class="mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>Description</h4>
                    <p class="lead"><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
                </div>
            </div>
        </div>

        <!-- Related Books -->
        <div class="row mt-5">
            <div class="col-12">
                <h4 class="mb-4"><i class="fas fa-book-open me-2 text-primary"></i>Other Books in <?php echo $book['category']; ?></h4>
                <div class="row">
                    <?php
                    $related_books = array();
                    foreach ($books as $id => $related_book) {
                        if ($related_book['category'] == $book['category'] && $id != $book_id) {
                            $related_books[] = array('id' => $id, 'book' => $related_book);
                        }
                    }

                    foreach (array_slice($related_books, 0, 3) as $related): ?>
                        <div class="col-md-4 mb-3">
                            <div class="card border-0 shadow-sm">
                                <img src="<?php echo $related['book']['image']; ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                                <div class="card-body">
                                    <h6 class="card-title"><?php echo htmlspecialchars($related['book']['title']); ?></h6>
                                    <p class="card-text text-muted"><?php echo $related['book']['author']; ?></p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-success fw-bold">₹<?php echo $related['book']['price']; ?></span>
                                        <a href="book_preview.php?id=<?php echo $related['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function addToCart(bookId) {
            // Show success message
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed';
            alertDiv.style.top = '20px';
            alertDiv.style.right = '20px';
            alertDiv.style.zIndex = '9999';
            alertDiv.innerHTML = `
                <i class="fas fa-check-circle me-2"></i>Book added to cart successfully!
                <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
            `;
            document.body.appendChild(alertDiv);

            setTimeout(() => {
                if (alertDiv.parentElement) {
                    alertDiv.remove();
                }
            }, 4000);
        }

        function addToWishlist(bookId) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-info alert-dismissible fade show position-fixed';
            alertDiv.style.top = '20px';
            alertDiv.style.right = '20px';
            alertDiv.style.zIndex = '9999';
            alertDiv.innerHTML = `
                <i class="fas fa-heart me-2"></i>Book added to wishlist!
                <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
            `;
            document.body.appendChild(alertDiv);

            setTimeout(() => {
                if (alertDiv.parentElement) {
                    alertDiv.remove();
                }
            }, 4000);
        }

        // Theme toggle
        function toggleTheme() {
            const body = document.body;
            const themeToggle = document.getElementById('themeToggle');
            const currentTheme = body.getAttribute('data-theme');

            if (currentTheme === 'light') {
                body.setAttribute('data-theme', 'dark');
                themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
            } else {
                body.setAttribute('data-theme', 'light');
                themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
            }
        }
    </script>
</body>
</html>