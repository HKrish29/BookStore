<?php
session_start();

// Check if user is logged in
$user_logged_in = isset($_SESSION['user_id']);
$user_name = $user_logged_in ? $_SESSION['user_name'] : 'Guest';
$user_type = $user_logged_in ? ($_SESSION['user_type'] ?? 'customer') : 'guest';
$user_role = $user_logged_in ? ($_SESSION['user_role'] ?? 'user') : 'guest';

// Sample books data with more variety and better images
$sample_books = [
    [
        'id' => 1,
        'title' => 'The Alchemist',
        'author' => 'Paulo Coelho',
        'price' => 299.00,
        'original_price' => 399.00,
        'image' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400&h=600&fit=crop&auto=format',
        'rating' => 4.5,
        'reviews_count' => 1251,
        'category' => 'Fiction',
        'description' => 'A mystical story about Santiago, a young shepherd who travels from Spain to the Egyptian desert in search of treasure, discovering the journey within.',
        'bestseller' => true,
        'sale' => true,
        'new_arrival' => false
    ],
    [
        'id' => 2,
        'title' => 'Atomic Habits',
        'author' => 'James Clear',
        'price' => 349.00,
        'original_price' => 449.00,
        'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400&h=600&fit=crop&auto=format',
        'rating' => 4.8,
        'reviews_count' => 2847,
        'category' => 'Self-Help',
        'description' => 'Tiny changes that create remarkable results. Learn how to build good habits and break bad ones with this revolutionary approach.',
        'bestseller' => true,
        'sale' => true,
        'new_arrival' => false
    ],
    [
        'id' => 3,
        'title' => 'Rich Dad Poor Dad',
        'author' => 'Robert Kiyosaki',
        'price' => 199.00,
        'original_price' => 299.00,
        'image' => 'https://images.unsplash.com/photo-1554415707-6e8cfc93fe23?w=400&h=600&fit=crop&auto=format',
        'rating' => 4.2,
        'reviews_count' => 1893,
        'category' => 'Finance',
        'description' => 'What the rich teach their kids about money that the poor and middle class do not. A personal finance classic.',
        'bestseller' => false,
        'sale' => true,
        'new_arrival' => false
    ],
    [
        'id' => 4,
        'title' => 'The Psychology of Money',
        'author' => 'Morgan Housel',
        'price' => 329.00,
        'original_price' => 399.00,
        'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=600&fit=crop&auto=format',
        'rating' => 4.7,
        'reviews_count' => 1456,
        'category' => 'Finance',
        'description' => 'Timeless lessons on wealth, greed, and happiness that reveal how psychology affects our financial decisions.',
        'bestseller' => true,
        'sale' => false,
        'new_arrival' => true
    ],
    [
        'id' => 5,
        'title' => 'Sapiens',
        'author' => 'Yuval Noah Harari',
        'price' => 449.00,
        'original_price' => 549.00,
        'image' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=400&h=600&fit=crop&auto=format',
        'rating' => 4.6,
        'reviews_count' => 3241,
        'category' => 'History',
        'description' => 'A brief history of humankind - from the Stone Age to the Silicon Age. How did we get here?',
        'bestseller' => true,
        'sale' => true,
        'new_arrival' => false
    ],
    [
        'id' => 6,
        'title' => 'Clean Code',
        'author' => 'Robert C. Martin',
        'price' => 599.00,
        'original_price' => 699.00,
        'image' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=400&h=600&fit=crop&auto=format',
        'rating' => 4.7,
        'reviews_count' => 892,
        'category' => 'Technology',
        'description' => 'A handbook of agile software craftsmanship. Learn to write code that humans can understand.',
        'bestseller' => false,
        'sale' => true,
        'new_arrival' => false
    ],
    [
        'id' => 7,
        'title' => 'The Hobbit',
        'author' => 'J.R.R. Tolkien',
        'price' => 349.00,
        'original_price' => 429.00,
        'image' => 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?w=400&h=600&fit=crop&auto=format',
        'rating' => 4.9,
        'reviews_count' => 4521,
        'category' => 'Fantasy',
        'description' => 'The enchanting prelude to The Lord of the Rings. Follow Bilbo Baggins on an unexpected adventure.',
        'bestseller' => true,
        'sale' => false,
        'new_arrival' => false
    ],
    [
        'id' => 8,
        'title' => 'The Silent Patient',
        'author' => 'Alex Michaelides',
        'price' => 279.00,
        'original_price' => 349.00,
        'image' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?w=400&h=600&fit=crop&auto=format',
        'rating' => 4.4,
        'reviews_count' => 2156,
        'category' => 'Thriller',
        'description' => 'A shocking psychological thriller of a womans act of violence against her husband and the therapist obsessed with uncovering her motive.',
        'bestseller' => false,
        'sale' => true,
        'new_arrival' => true
    ]
];

$books = $sample_books; // Use sample data as default

// Try to get books from database if available
try {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "bookstore_db";

    // Try different connection methods
    $connection_methods = [
        ['password' => ''],
        ['password' => 'password'],
        ['password' => 'root'],
        ['password' => '123'],
        ['password' => 'admin']
    ];

    foreach ($connection_methods as $method) {
        try {
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $method['password']);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->query("SELECT * FROM books WHERE status = 'available' ORDER BY bestseller DESC, title ASC");
            $db_books = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($db_books) {
                // Enhance database books with additional display properties
                foreach ($db_books as &$book) {
                    $book['original_price'] = $book['price'] * 1.25;
                    $book['sale'] = rand(0, 1) == 1;
                    $book['new_arrival'] = rand(0, 1) == 1;
                    $book['reviews_count'] = rand(100, 5000);
                }
                $books = $db_books;
            }
            break;
        } catch(PDOException $e) {
            continue;
        }
    }
} catch(Exception $e) {
    // Continue with sample data
}

// Separate books by categories
$categories = array_unique(array_column($books, 'category'));
$bestsellers = array_filter($books, function($book) { return $book['bestseller']; });
$new_arrivals = array_filter($books, function($book) { return $book['new_arrival'] ?? false; });
$on_sale = array_filter($books, function($book) { return $book['sale'] ?? false; });
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Books - BookStore System 🪶</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            --dark-gradient: linear-gradient(135deg, #232f3e 0%, #37475a 100%);
            --card-shadow: 0 10px 40px rgba(0,0,0,0.1);
            --card-hover-shadow: 0 20px 60px rgba(0,0,0,0.15);
            --border-radius: 16px;
        }

        body {
            background: #f8fafc;
            overflow-x: hidden;
        }

        .navbar-custom {
            background: var(--dark-gradient);
            backdrop-filter: blur(20px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ff9900, #ffb84d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .krishna-feather {
            color: #4CAF50;
            margin-left: 8px;
            filter: drop-shadow(0 0 10px rgba(76, 175, 80, 0.3));
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg) scale(1); }
            50% { transform: translateY(-8px) rotate(8deg) scale(1.1); }
        }

        .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            padding: 0.75rem 1.25rem !important;
            border-radius: 8px;
            margin: 0 4px;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, #ff9900, #ffb84d);
            border-radius: 8px;
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: -1;
        }

        .nav-link:hover::before {
            opacity: 1;
            transform: scale(1);
        }

        .nav-link:hover {
            color: white !important;
            transform: translateY(-2px);
        }

        .hero-section {
            background: var(--primary-gradient);
            position: relative;
            padding: 80px 0;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><radialGradient id="a"><stop offset="0%" stop-color="%23ffffff" stop-opacity="0.1"/><stop offset="100%" stop-color="%23ffffff" stop-opacity="0"/></radialGradient></defs><circle cx="200" cy="200" r="180" fill="url(%23a)"/><circle cx="800" cy="300" r="120" fill="url(%23a)"/><circle cx="400" cy="700" r="150" fill="url(%23a)"/></svg>');
            opacity: 0.1;
        }

        .welcome-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            padding: 2rem;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }

        .welcome-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--success-gradient);
        }

        .stats-section {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            padding: 2rem;
            margin-bottom: 3rem;
        }

        .stat-item {
            text-align: center;
            padding: 1rem;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            font-size: 1.5rem;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 3rem;
            text-align: center;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--primary-gradient);
            border-radius: 2px;
        }

        .filter-tabs {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            padding: 1.5rem 2rem;
            margin-bottom: 3rem;
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: center;
        }

        .filter-btn {
            background: #f8fafc;
            border: 2px solid transparent;
            color: #64748b;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .filter-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--primary-gradient);
            transition: left 0.3s ease;
            z-index: -1;
        }

        .filter-btn:hover, .filter-btn.active {
            color: white;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .filter-btn:hover::before, .filter-btn.active::before {
            left: 0;
        }

        .book-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            position: relative;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .book-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: var(--card-hover-shadow);
            border-color: rgba(102, 126, 234, 0.2);
        }

        .book-image-container {
            position: relative;
            overflow: hidden;
            height: 280px;
        }

        .book-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.4s ease;
        }

        .book-card:hover .book-image {
            transform: scale(1.08);
        }

        .book-badges {
            position: absolute;
            top: 15px;
            left: 15px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .badge-bestseller {
            background: var(--secondary-gradient);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(240, 147, 251, 0.4);
        }

        .badge-sale {
            background: var(--warning-gradient);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(250, 112, 154, 0.4);
        }

        .badge-new {
            background: var(--success-gradient);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(79, 172, 254, 0.4);
        }

        .wishlist-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: #64748b;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .wishlist-btn:hover {
            background: var(--secondary-gradient);
            color: white;
            transform: scale(1.1);
        }

        .book-content {
            padding: 1.5rem;
        }

        .book-category {
            background: #e2e8f0;
            color: #475569;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .book-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .book-author {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 1rem;
            font-weight: 500;
        }

        .book-description {
            color: #64748b;
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .book-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .stars {
            color: #fbbf24;
            font-size: 0.9rem;
        }

        .rating-number {
            font-weight: 600;
            color: #1e293b;
        }

        .reviews-count {
            color: #64748b;
            font-size: 0.85rem;
        }

        .book-pricing {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .current-price {
            font-size: 1.5rem;
            font-weight: 800;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .original-price {
            font-size: 1rem;
            color: #94a3b8;
            text-decoration: line-through;
        }

        .discount-percentage {
            background: #ef4444;
            color: white;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .book-actions {
            display: flex;
            gap: 0.75rem;
        }

        .btn-cart {
            flex: 1;
            background: var(--primary-gradient);
            border: none;
            color: white;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-cart::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #ff9900, #ffb84d);
            transition: left 0.3s ease;
            z-index: -1;
        }

        .btn-cart:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-cart:hover::before {
            left: 0;
        }

        .btn-view {
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            color: #64748b;
            padding: 0.75rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-view:hover {
            background: var(--success-gradient);
            border-color: transparent;
            color: white;
            transform: translateY(-2px);
        }

        .search-section {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            padding: 2rem;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }

        .search-section::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 200px;
            height: 100%;
            background: var(--success-gradient);
            opacity: 0.05;
            border-radius: 50%;
            transform: translateX(50px);
        }

        .search-input {
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            padding: 1rem 1.5rem;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .search-input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: white;
        }

        .search-btn {
            background: var(--primary-gradient);
            border: none;
            border-radius: 15px;
            padding: 1rem 2rem;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .footer-custom {
            background: var(--dark-gradient);
            color: white;
            padding: 4rem 0 2rem;
            margin-top: 6rem;
            position: relative;
            overflow: hidden;
        }

        .footer-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        }

        .footer-section h5 {
            background: linear-gradient(135deg, #ff9900, #ffb84d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.5rem;
        }

        .footer-link {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            display: block;
            padding: 0.25rem 0;
        }

        .footer-link:hover {
            color: #ff9900;
            transform: translateX(5px);
        }

        .loading-animation {
            display: none;
            text-align: center;
            padding: 2rem;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 6px solid #f3f4f6;
            border-top: 6px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .fade-in {
            animation: fadeIn 0.6s ease-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.5rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .hero-section {
                padding: 60px 0;
            }

            .filter-tabs {
                padding: 1rem;
            }

            .filter-btn {
                font-size: 0.9rem;
                padding: 0.5rem 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <i class="fas fa-book-reader me-2"></i>BookStore System<span class="krishna-feather">🪶</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="border: none;">
                <span class="text-white"><i class="fas fa-bars"></i></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">
                            <i class="fas fa-home me-2"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="view_books.php">
                            <i class="fas fa-book me-2"></i>Browse Books
                        </a>
                    </li>
                    <?php if ($user_logged_in): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="../dashboard/<?php echo $user_role; ?>.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-2"></i><?php echo htmlspecialchars($user_name); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="../dashboard/<?php echo $user_role; ?>.php">
                                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                </a></li>
                                <li><a class="dropdown-item" href="#">
                                    <i class="fas fa-heart me-2"></i>Wishlist
                                </a></li>
                                <li><a class="dropdown-item" href="#">
                                    <i class="fas fa-shopping-cart me-2"></i>Cart
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="../logout.php">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="../login/login.php">
                                <i class="fas fa-sign-in-alt me-2"></i>Sign In
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../login/register.php">
                                <i class="fas fa-user-plus me-2"></i>Register
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <!-- Welcome Section -->
        <?php if ($user_logged_in): ?>
        <div class="welcome-card fade-in">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="mb-3">
                        <i class="fas fa-sparkles me-3" style="color: #667eea;"></i>
                        Welcome back, <?php echo htmlspecialchars($user_name); ?>! ✨
                    </h2>
                    <p class="lead mb-4">Discover your next favorite book from our carefully curated collection of bestsellers, new arrivals, and hidden gems.</p>
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-crown me-2" style="color: #ff9900;"></i>
                                <span>Premium Member Benefits</span>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-shipping-fast me-2" style="color: #4CAF50;"></i>
                                <span>Free Express Delivery</span>
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-percent me-2" style="color: #e91e63;"></i>
                                <span>Exclusive Discounts</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <a href="../dashboard/<?php echo $user_role; ?>.php" class="btn btn-lg" style="background: var(--primary-gradient); color: white; border-radius: 15px; padding: 1rem 2rem; font-weight: 600; text-decoration: none; box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);">
                        <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                    </a>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="welcome-card fade-in">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="mb-3">
                        <i class="fas fa-book-heart me-3" style="color: #667eea;"></i>
                        Welcome to BookStore System 🪶
                    </h2>
                    <p class="lead mb-4">Discover thousands of books across all genres. Join our community of book lovers and unlock exclusive member benefits.</p>
                </div>
                <div class="col-lg-4 text-center">
                    <a href="../login/register.php" class="btn btn-lg me-2" style="background: var(--primary-gradient); color: white; border-radius: 15px; padding: 1rem 2rem; font-weight: 600; text-decoration: none; box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);">
                        <i class="fas fa-user-plus me-2"></i>Join Now
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Stats Section -->
        <div class="stats-section fade-in">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="stat-number"><?php echo count($books); ?>+</div>
                        <div class="text-muted">Books Available</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stat-number"><?php echo count($bestsellers); ?></div>
                        <div class="text-muted">Bestsellers</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-tags"></i>
                        </div>
                        <div class="stat-number"><?php echo count($on_sale); ?></div>
                        <div class="text-muted">On Sale</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="stat-number"><?php echo count($new_arrivals); ?></div>
                        <div class="text-muted">New Arrivals</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Section -->
        <div class="search-section fade-in">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h4 class="mb-3">
                        <i class="fas fa-search me-3" style="color: #667eea;"></i>
                        Find Your Perfect Book
                    </h4>
                    <div class="input-group">
                        <input type="text" class="form-control search-input" placeholder="Search by title, author, or category..." id="searchInput">
                        <button class="btn search-btn" type="button">
                            <i class="fas fa-search me-2"></i>Search
                        </button>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div style="background: var(--success-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-size: 3rem; margin-bottom: 1rem;">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h6 class="text-muted">Smart Search Technology</h6>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="filter-tabs fade-in">
            <div class="filter-btn active" data-filter="all">
                <i class="fas fa-th-large me-2"></i>All Books
            </div>
            <div class="filter-btn" data-filter="bestsellers">
                <i class="fas fa-crown me-2"></i>Bestsellers
            </div>
            <div class="filter-btn" data-filter="new_arrivals">
                <i class="fas fa-plus me-2"></i>New Arrivals
            </div>
            <div class="filter-btn" data-filter="on_sale">
                <i class="fas fa-percent me-2"></i>On Sale
            </div>
            <?php foreach ($categories as $category): ?>
                <div class="filter-btn" data-filter="category-<?php echo strtolower($category); ?>">
                    <i class="fas fa-tag me-2"></i><?php echo $category; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Loading Animation -->
        <div class="loading-animation" id="loadingAnimation">
            <div class="spinner"></div>
            <p class="text-muted">Loading amazing books...</p>
        </div>

        <!-- Books Grid -->
        <div class="row" id="booksContainer">
            <?php foreach ($books as $book): ?>
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4 book-item fade-in" 
                 data-title="<?php echo strtolower($book['title']); ?>"
                 data-author="<?php echo strtolower($book['author']); ?>"
                 data-category="<?php echo strtolower($book['category'] ?? 'general'); ?>"
                 data-bestseller="<?php echo ($book['bestseller'] ?? false) ? '1' : '0'; ?>"
                 data-new-arrival="<?php echo ($book['new_arrival'] ?? false) ? '1' : '0'; ?>"
                 data-on-sale="<?php echo ($book['sale'] ?? false) ? '1' : '0'; ?>">
                <div class="card book-card">
                    <div class="book-image-container">
                        <img src="<?php echo $book['image_url'] ?? $book['image'] ?? 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400&h=600&fit=crop&auto=format'; ?>" 
                             class="book-image" alt="<?php echo htmlspecialchars($book['title']); ?>"
                             loading="lazy">

                        <div class="book-badges">
                            <?php if (($book['bestseller'] ?? false) == 1 || ($book['bestseller'] ?? false) === true): ?>
                                <span class="badge-bestseller">
                                    <i class="fas fa-crown me-1"></i>Bestseller
                                </span>
                            <?php endif; ?>
                            <?php if (($book['sale'] ?? false)): ?>
                                <span class="badge-sale">
                                    <i class="fas fa-percent me-1"></i>Sale
                                </span>
                            <?php endif; ?>
                            <?php if (($book['new_arrival'] ?? false)): ?>
                                <span class="badge-new">
                                    <i class="fas fa-plus me-1"></i>New
                                </span>
                            <?php endif; ?>
                        </div>

                        <button class="wishlist-btn" onclick="toggleWishlist(<?php echo $book['id']; ?>)">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>

                    <div class="book-content">
                        <span class="book-category"><?php echo htmlspecialchars($book['category'] ?? 'General'); ?></span>
                        <h6 class="book-title"><?php echo htmlspecialchars($book['title']); ?></h6>
                        <p class="book-author">by <?php echo htmlspecialchars($book['author']); ?></p>
                        <p class="book-description">
                            <?php 
                            $description = $book['description'] ?? 'A captivating book that will take you on an unforgettable journey through its pages.';
                            echo htmlspecialchars(substr($description, 0, 120) . (strlen($description) > 120 ? '...' : ''));
                            ?>
                        </p>

                        <div class="book-rating">
                            <div class="stars">
                                <?php 
                                $rating = $book['rating'] ?? 4.0;
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= $rating) {
                                        echo '<i class="fas fa-star"></i>';
                                    } elseif ($i <= $rating + 0.5) {
                                        echo '<i class="fas fa-star-half-alt"></i>';
                                    } else {
                                        echo '<i class="far fa-star"></i>';
                                    }
                                }
                                ?>
                            </div>
                            <span class="rating-number"><?php echo $rating; ?></span>
                            <span class="reviews-count">(<?php echo $book['reviews_count'] ?? rand(100, 2000); ?>)</span>
                        </div>

                        <div class="book-pricing">
                            <span class="current-price">₹<?php echo number_format($book['price'], 0); ?></span>
                            <?php if (isset($book['original_price']) && $book['original_price'] > $book['price']): ?>
                                <span class="original-price">₹<?php echo number_format($book['original_price'], 0); ?></span>
                                <span class="discount-percentage">
                                    <?php echo round((($book['original_price'] - $book['price']) / $book['original_price']) * 100); ?>% OFF
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="book-actions">
                            <?php if ($user_logged_in): ?>
                                <button class="btn-cart" onclick="addToCart(<?php echo $book['id']; ?>)">
                                    <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                </button>
                            <?php else: ?>
                                <button class="btn-cart" onclick="loginPrompt()">
                                    <i class="fas fa-sign-in-alt me-2"></i>Login to Buy
                                </button>
                            <?php endif; ?>
                            <button class="btn-view" onclick="viewBook(<?php echo $book['id']; ?>)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-custom">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-section">
                        <h5><i class="fas fa-book-reader me-2"></i>BookStore System 🪶</h5>
                        <p class="text-muted mb-4">Your gateway to endless stories and knowledge. Discover, read, and grow with our extensive collection of books from around the world.</p>
                        <div class="d-flex gap-3">
                            <a href="#" class="text-white" style="font-size: 1.5rem;"><i class="fab fa-facebook"></i></a>
                            <a href="#" class="text-white" style="font-size: 1.5rem;"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-white" style="font-size: 1.5rem;"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="text-white" style="font-size: 1.5rem;"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-section">
                        <h6>Quick Links</h6>
                        <a href="../index.php" class="footer-link">Home</a>
                        <a href="view_books.php" class="footer-link">Browse Books</a>
                        <a href="#" class="footer-link">Categories</a>
                        <a href="#" class="footer-link">Bestsellers</a>
                        <a href="#" class="footer-link">New Arrivals</a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <div class="footer-section">
                        <h6>Account</h6>
                        <?php if ($user_logged_in): ?>
                            <a href="../dashboard/<?php echo $user_role; ?>.php" class="footer-link">Dashboard</a>
                            <a href="#" class="footer-link">My Orders</a>
                            <a href="#" class="footer-link">Wishlist</a>
                            <a href="../logout.php" class="footer-link">Logout</a>
                        <?php else: ?>
                            <a href="../login/login.php" class="footer-link">Sign In</a>
                            <a href="../login/register.php" class="footer-link">Register</a>
                        <?php endif; ?>
                        <a href="#" class="footer-link">Help & Support</a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-section">
                        <h6>Contact Info</h6>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-map-marker-alt me-3" style="color: #ff9900;"></i>
                            <span class="text-muted">L.J. Polytechnic, Nr. Nagdev Mandir, Nr. Sarkhej-Sanand Cross Road, S.G. Highway, Ahmedabad, Gujarat, India, 382210</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-phone me-3" style="color: #ff9900;"></i>
                            <span class="text-muted">+91 989999999</span>
                        </div>
                        <div class="d-flex align-items-center mb-4">
                            <i class="fas fa-envelope me-3" style="color: #ff9900;"></i>
                            <span class="text-muted">Moonlight@bookstoresystem.com</span>
                        </div>
                    </div>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.1); margin: 2rem 0 1rem;">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="text-muted mb-0">© 2024 BookStore System. All rights reserved. | Academic Project by Team Krishna 🪶</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="#" class="footer-link d-inline">Privacy Policy</a>
                    <a href="#" class="footer-link d-inline ms-3">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Enhanced search functionality with real-time results
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const bookItems = document.querySelectorAll('.book-item');
            let visibleCount = 0;

            bookItems.forEach(item => {
                const title = item.dataset.title;
                const author = item.dataset.author;
                const category = item.dataset.category;

                if (title.includes(searchTerm) || author.includes(searchTerm) || category.includes(searchTerm)) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            // Show loading animation briefly for better UX
            if (searchTerm.length > 0) {
                showLoadingAnimation();
                setTimeout(() => {
                    hideLoadingAnimation();
                }, 300);
            }
        });

        // Filter functionality
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Update active state
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const filter = this.dataset.filter;
                const bookItems = document.querySelectorAll('.book-item');

                showLoadingAnimation();

                setTimeout(() => {
                    bookItems.forEach(item => {
                        let shouldShow = false;

                        if (filter === 'all') {
                            shouldShow = true;
                        } else if (filter === 'bestsellers') {
                            shouldShow = item.dataset.bestseller === '1';
                        } else if (filter === 'new_arrivals') {
                            shouldShow = item.dataset.newArrival === '1';
                        } else if (filter === 'on_sale') {
                            shouldShow = item.dataset.onSale === '1';
                        } else if (filter.startsWith('category-')) {
                            const category = filter.replace('category-', '');
                            shouldShow = item.dataset.category === category;
                        }

                        if (shouldShow) {
                            item.style.display = 'block';
                            item.classList.add('fade-in');
                        } else {
                            item.style.display = 'none';
                        }
                    });

                    hideLoadingAnimation();
                }, 500);
            });
        });

        function showLoadingAnimation() {
            document.getElementById('loadingAnimation').style.display = 'block';
            document.getElementById('booksContainer').style.opacity = '0.3';
        }

        function hideLoadingAnimation() {
            document.getElementById('loadingAnimation').style.display = 'none';
            document.getElementById('booksContainer').style.opacity = '1';
        }

        // Enhanced add to cart with animation
        function addToCart(bookId) {
            const btn = event.target.closest('button');
            const originalText = btn.innerHTML;

            // Add loading state
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Adding...';
            btn.disabled = true;

            // Simulate API call
            setTimeout(() => {
                btn.innerHTML = '<i class="fas fa-check me-2"></i>Added!';
                btn.style.background = 'linear-gradient(135deg, #10b981, #059669)';

                // Show success notification
                showNotification('Book added to cart successfully!', 'success');

                // Reset button after 2 seconds
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.style.background = 'var(--primary-gradient)';
                    btn.disabled = false;
                }, 2000);
            }, 1000);
        }

        // Wishlist toggle functionality
        function toggleWishlist(bookId) {
            const btn = event.target.closest('button');
            const icon = btn.querySelector('i');

            if (icon.classList.contains('far')) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                btn.style.background = 'linear-gradient(135deg, #f093fb, #f5576c)';
                btn.style.color = 'white';
                showNotification('Added to wishlist!', 'success');
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                btn.style.background = 'rgba(255, 255, 255, 0.9)';
                btn.style.color = '#64748b';
                showNotification('Removed from wishlist', 'info');
            }
        }

        // View book details
        function viewBook(bookId) {
            showNotification('Opening book details...', 'info');
            // Here you would typically navigate to book detail page
        }

        // Login prompt for non-logged in users
        function loginPrompt() {
            if (confirm('Please login to add books to your cart. Would you like to go to the login page?')) {
                window.location.href = '../login/login.php';
            }
        }

        // Notification system
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;
            notification.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
                ${message}
            `;

            // Add styles
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${type === 'success' ? 'linear-gradient(135deg, #10b981, #059669)' : 
                            type === 'error' ? 'linear-gradient(135deg, #ef4444, #dc2626)' : 
                            'linear-gradient(135deg, #3b82f6, #2563eb)'};
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 10px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.1);
                z-index: 10000;
                animation: slideInRight 0.3s ease;
                font-weight: 500;
            `;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.3s ease';
                setTimeout(() => {
                    if (document.body.contains(notification)) {
                        document.body.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        // Add CSS animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideInRight {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }

            @keyframes slideOutRight {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({behavior: 'smooth'});
                }
            });
        });

        // Lazy loading for better performance
        const images = document.querySelectorAll('img[loading="lazy"]');
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.classList.add('fade-in');
                        observer.unobserve(img);
                    }
                });
            });

            images.forEach(img => imageObserver.observe(img));
        }

        // Initialize fade-in animations on scroll
        const observeElements = document.querySelectorAll('.fade-in');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationDelay = Math.random() * 0.3 + 's';
                }
            });
        });

        observeElements.forEach(el => observer.observe(el));
    </script>
</body>
</html>