<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookStore System 🪶 - India's Premier Online Bookstore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        .navbar-custom {
            background: #232f3e;
            padding: 0.5rem 0;
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: #ff9900 !important;
        }

        .krishna-feather {
            color: #4CAF50;
            margin-left: 5px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-5px) rotate(5deg); }
        }

        .search-container {
            background: white;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .search-input {
            border: none;
            outline: none;
            padding: 12px 16px;
            font-size: 16px;
            width: 100%;
        }

        .search-btn {
            background: #ff9900;
            border: none;
            padding: 12px 20px;
            color: white;
            cursor: pointer;
            transition: background 0.3s;
        }

        .search-btn:hover {
            background: #e88500;
        }

        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
        }

        .category-card {
            border-radius: 8px;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            border: 1px solid #e5e5e5;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .book-card {
            border-radius: 8px;
            transition: transform 0.3s;
            border: 1px solid #e5e5e5;
            overflow: hidden;
        }

        .book-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .book-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .price-text {
            color: #B12704;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .rating {
            color: #ff9900;
        }

        .btn-primary-custom {
            background: #ff9900;
            border: none;
            border-radius: 4px;
            padding: 10px 24px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary-custom:hover {
            background: #e88500;
            transform: translateY(-1px);
        }

        .footer-custom {
            background: #232f3e;
            color: white;
            padding: 40px 0 20px;
        }

        .badge-bestseller {
            background: #ff4757;
            color: white;
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 3px;
            position: absolute;
            top: 8px;
            left: 8px;
        }

        .navbar-nav .nav-link {
            color: white !important;
            font-weight: 500;
            transition: color 0.3s;
        }

        .navbar-nav .nav-link:hover {
            color: #ff9900 !important;
        }

        .login-required-modal .modal-content {
            border-radius: 15px;
            border: none;
        }

        .login-required-modal .modal-header {
            background: linear-gradient(135deg, #ff6b6b 0%, #ff8e53 100%);
            color: white;
            border-radius: 15px 15px 0 0;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-book-reader me-2"></i>BookStore System<span class="krishna-feather">🪶</span>
            </a>

            <!-- Search Bar -->
            <div class="col-md-4 mx-3">
                <div class="search-container d-flex">
                    <input type="text" class="search-input" placeholder="Search for books, authors, ISBN...">
                    <button class="search-btn">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>

            <div class="navbar-nav ms-auto d-flex flex-row">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a class="nav-link me-3" href="books/view_books.php">
                        <i class="fas fa-book me-1"></i>Books
                    </a>
                    <a class="nav-link me-3" href="cart.php">
                        <i class="fas fa-shopping-cart me-1"></i>Cart (0)
                    </a>
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i><?php echo explode(' ', $_SESSION['user_name'])[0]; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="dashboard/<?php echo $_SESSION['user_role']; ?>.php">My Dashboard</a></li>
                            <li><a class="dropdown-item" href="#">Orders</a></li>
                            <li><a class="dropdown-item" href="#">Wishlist</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="login/logout.php">Sign Out</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a class="nav-link me-3" href="books/view_books.php">
                        <i class="fas fa-book me-1"></i>Books
                    </a>
                    <a class="nav-link me-3" href="login/login.php">
                        <i class="fas fa-sign-in-alt me-1"></i>Sign In
                    </a>
                    <a class="nav-link" href="login/register.php">
                        <i class="fas fa-user-plus me-1"></i>Register
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="display-4 fw-bold mb-4">Discover Your Next Great Read</h1>
                    <p class="lead mb-4">Over 1 million books at your fingertips. Fiction, non-fiction, textbooks, and more. Fast delivery across India.</p>
                    <a href="books/view_books.php" class="btn btn-primary-custom btn-lg me-3">
                        <i class="fas fa-search me-2"></i>Explore Books
                    </a>
                    <a href="#bestsellers" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-star me-2"></i>Best Sellers
                    </a>
                </div>
                <div class="col-md-6 text-center">
                    <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=500&h=400&fit=crop" 
                         alt="Books" class="img-fluid rounded shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Shop by Category</h2>
            <div class="row">
                <div class="col-md-2 col-sm-4 col-6 mb-4">
                    <div class="card category-card h-100 text-center p-3">
                        <i class="fas fa-book fa-3x text-primary mb-2"></i>
                        <h6>Fiction</h6>
                        <small class="text-muted">25,000+ titles</small>
                    </div>
                </div>
                <div class="col-md-2 col-sm-4 col-6 mb-4">
                    <div class="card category-card h-100 text-center p-3">
                        <i class="fas fa-graduation-cap fa-3x text-success mb-2"></i>
                        <h6>Academic</h6>
                        <small class="text-muted">15,000+ titles</small>
                    </div>
                </div>
                <div class="col-md-2 col-sm-4 col-6 mb-4">
                    <div class="card category-card h-100 text-center p-3">
                        <i class="fas fa-laptop-code fa-3x text-info mb-2"></i>
                        <h6>Technology</h6>
                        <small class="text-muted">8,000+ titles</small>
                    </div>
                </div>
                <div class="col-md-2 col-sm-4 col-6 mb-4">
                    <div class="card category-card h-100 text-center p-3">
                        <i class="fas fa-briefcase fa-3x text-warning mb-2"></i>
                        <h6>Business</h6>
                        <small class="text-muted">12,000+ titles</small>
                    </div>
                </div>
                <div class="col-md-2 col-sm-4 col-6 mb-4">
                    <div class="card category-card h-100 text-center p-3">
                        <i class="fas fa-child fa-3x text-danger mb-2"></i>
                        <h6>Children</h6>
                        <small class="text-muted">5,000+ titles</small>
                    </div>
                </div>
                <div class="col-md-2 col-sm-4 col-6 mb-4">
                    <div class="card category-card h-100 text-center p-3">
                        <i class="fas fa-heart fa-3x text-pink mb-2"></i>
                        <h6>Romance</h6>
                        <small class="text-muted">18,000+ titles</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Best Sellers Section -->
    <section class="py-5" id="bestsellers">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h2>Best Sellers</h2>
                    <p class="text-muted">Most popular books this month</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="books/view_books.php" class="btn btn-outline-primary">View All Books</a>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card book-card h-100">
                        <div class="position-relative">
                            <span class="badge-bestseller">#1 Bestseller</span>
                            <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=300&h=200&fit=crop" 
                                 class="book-image" alt="The Alchemist">
                        </div>
                        <div class="card-body">
                            <h6 class="card-title">The Alchemist</h6>
                            <p class="text-muted small">Paulo Coelho</p>
                            <div class="rating mb-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <span class="text-muted">(2,451)</span>
                            </div>
                            <div class="price-text mb-2">₹299 <span class="text-muted text-decoration-line-through">₹399</span></div>
                            <button class="btn btn-primary-custom btn-sm w-100" onclick="handleAddToCart()">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card book-card h-100">
                        <div class="position-relative">
                            <span class="badge-bestseller">#2 Bestseller</span>
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=300&h=200&fit=crop" 
                                 class="book-image" alt="Atomic Habits">
                        </div>
                        <div class="card-body">
                            <h6 class="card-title">Atomic Habits</h6>
                            <p class="text-muted small">James Clear</p>
                            <div class="rating mb-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <span class="text-muted">(3,892)</span>
                            </div>
                            <div class="price-text mb-2">₹349 <span class="text-muted text-decoration-line-through">₹450</span></div>
                            <button class="btn btn-primary-custom btn-sm w-100" onclick="handleAddToCart()">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card book-card h-100">
                        <div class="position-relative">
                            <span class="badge-bestseller">#3 Bestseller</span>
                            <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?w=300&h=200&fit=crop" 
                                 class="book-image" alt="Rich Dad Poor Dad">
                        </div>
                        <div class="card-body">
                            <h6 class="card-title">Rich Dad Poor Dad</h6>
                            <p class="text-muted small">Robert Kiyosaki</p>
                            <div class="rating mb-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                                <span class="text-muted">(1,923)</span>
                            </div>
                            <div class="price-text mb-2">₹199 <span class="text-muted text-decoration-line-through">₹299</span></div>
                            <button class="btn btn-primary-custom btn-sm w-100" onclick="handleAddToCart()">Add to Cart</button>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card book-card h-100">
                        <div class="position-relative">
                            <span class="badge-bestseller">Top Rated</span>
                            <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=300&h=200&fit=crop" 
                                 class="book-image" alt="Think and Grow Rich">
                        </div>
                        <div class="card-body">
                            <h6 class="card-title">Think and Grow Rich</h6>
                            <p class="text-muted small">Napoleon Hill</p>
                            <div class="rating mb-2">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <span class="text-muted">(4,156)</span>
                            </div>
                            <div class="price-text mb-2">₹249 <span class="text-muted text-decoration-line-through">₹350</span></div>
                            <button class="btn btn-primary-custom btn-sm w-100" onclick="handleAddToCart()">Add to Cart</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-3 text-center mb-4">
                    <i class="fas fa-shipping-fast fa-3x text-success mb-3"></i>
                    <h5>Free Delivery</h5>
                    <p class="text-muted">On orders above ₹499</p>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <i class="fas fa-undo fa-3x text-info mb-3"></i>
                    <h5>Easy Returns</h5>
                    <p class="text-muted">15-day return policy</p>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <i class="fas fa-shield-alt fa-3x text-warning mb-3"></i>
                    <h5>Secure Payment</h5>
                    <p class="text-muted">100% secure transactions</p>
                </div>
                <div class="col-md-3 text-center mb-4">
                    <i class="fas fa-headset fa-3x text-danger mb-3"></i>
                    <h5>24/7 Support</h5>
                    <p class="text-muted">Round-the-clock assistance</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Login Required Modal -->
    <div class="modal fade login-required-modal" id="loginRequiredModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-sign-in-alt me-2"></i>Login Required
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                    <h5 class="mb-3">Please sign in to add items to your cart</h5>
                    <p class="text-muted mb-4">Join thousands of book lovers and get access to exclusive deals, fast checkout, and order tracking.</p>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="login/login.php" class="btn btn-primary btn-lg me-2">
                            <i class="fas fa-sign-in-alt me-2"></i>Sign In
                        </a>
                        <a href="login/register.php" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-user-plus me-2"></i>Create Account
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-custom">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <h5 class="text-warning">BookStore System 🪶</h5>
                    <p class="small">India's premier online bookstore with over 1 million books across all categories.</p>
                    <div class="social-links">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-youtube fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-md-2 mb-4">
                    <h6>Categories</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light text-decoration-none">Fiction</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Non-Fiction</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Academic</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Children</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Technology</a></li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h6>Customer Service</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light text-decoration-none">Contact Us</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Track Order</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Returns</a></li>
                        <li><a href="#" class="text-light text-decoration-none">FAQ</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Shipping Info</a></li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h6>My Account</h6>
                    <ul class="list-unstyled">
                        <li><a href="login/login.php" class="text-light text-decoration-none">Sign In</a></li>
                        <li><a href="login/register.php" class="text-light text-decoration-none">Register</a></li>
                        <li><a href="#" class="text-light text-decoration-none">My Orders</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Wishlist</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Account Settings</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h6>Contact Info</h6>
                    <p class="small mb-1"><i class="fas fa-phone me-2"></i>1800-123-4567</p>
                    <p class="small mb-1"><i class="fas fa-envelope me-2"></i>support@bookstore.in</p>
                    <p class="small mb-3"><i class="fas fa-map-marker-alt me-2"></i>Mumbai, Delhi, Bangalore</p>
                    <h6>We Accept</h6>
                    <i class="fab fa-cc-visa fa-2x me-2"></i>
                    <i class="fab fa-cc-mastercard fa-2x me-2"></i>
                    <i class="fas fa-mobile-alt fa-2x"></i>
                </div>
            </div>
            <hr class="my-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="small mb-0">© 2024 BookStore System 🪶. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="#" class="text-light text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-light text-decoration-none me-3">Terms of Service</a>
                    <a href="team.php" class="text-light text-decoration-none">About Team</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Handle Add to Cart with login check
        function handleAddToCart() {
            <?php if (isset($_SESSION['user_id'])): ?>
                // User is logged in - add to cart
                event.target.innerHTML = '<i class="fas fa-check me-2"></i>Added!';
                event.target.classList.remove('btn-primary-custom');
                event.target.classList.add('btn-success');
                setTimeout(() => {
                    event.target.innerHTML = 'Add to Cart';
                    event.target.classList.remove('btn-success');
                    event.target.classList.add('btn-primary-custom');
                }, 2000);
            <?php else: ?>
                // User not logged in - show modal
                const loginModal = new bootstrap.Modal(document.getElementById('loginRequiredModal'));
                loginModal.show();
            <?php endif; ?>
        }

        // Category click handler
        document.querySelectorAll('.category-card').forEach(card => {
            card.addEventListener('click', function() {
                window.location.href = 'books/view_books.php';
            });
        });
    </script>
</body>
</html>