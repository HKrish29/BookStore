<?php
session_start();
require_once('../config/database.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if (!$user) {
                $error = 'Invalid email or password';
            } else {
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['logged_in'] = true;

                    if (!empty($user['user_type'])) {
                        $_SESSION['user_type'] = $user['user_type'];
                    } else {
                        if ($user['role'] == 'admin') {
                            $_SESSION['user_type'] = 'admin';
                        } elseif ($user['role'] == 'author') {
                            $_SESSION['user_type'] = 'author';
                        } elseif ($user['role'] == 'publisher') {
                            $_SESSION['user_type'] = 'publisher';
                        } elseif ($user['role'] == 'delivery_agent' || $user['role'] == 'delivery') {
                            $_SESSION['user_type'] = 'delivery_agent';
                        } else {
                            $_SESSION['user_type'] = 'customer';
                        }
                    }

                    $user_type = $_SESSION['user_type'];

                    if ($user_type === 'admin') {
                        header("Location: ../dashboard/admin.php");
                        exit();
                    } elseif ($user_type === 'author') {
                        header("Location: ../dashboard/author.php");
                        exit();
                    } elseif ($user_type === 'publisher') {
                        header("Location: ../dashboard/publisher.php");
                        exit();
                    } elseif ($user_type === 'delivery_agent') {
                        header("Location: ../dashboard/delivery_agent.php");
                        exit();
                    } else {
                        header("Location: ../index.php");
                        exit();
                    }
                } else {
                    $error = 'Invalid email or password';
                }
            }
        } catch (PDOException $e) {
            $error = 'Login error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookStore - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(-45deg, #1e3a8a, #059669, #7c3aed, #dc2626);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Floating Books Animation */
        .floating-books {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }

        .book {
            position: absolute;
            font-size: 3rem;
            opacity: 0.15;
            animation: float 20s infinite;
        }

        .book:nth-child(1) { left: 10%; animation-delay: 0s; }
        .book:nth-child(2) { left: 20%; animation-delay: 2s; }
        .book:nth-child(3) { left: 30%; animation-delay: 4s; }
        .book:nth-child(4) { left: 40%; animation-delay: 6s; }
        .book:nth-child(5) { left: 50%; animation-delay: 8s; }
        .book:nth-child(6) { left: 60%; animation-delay: 10s; }
        .book:nth-child(7) { left: 70%; animation-delay: 12s; }
        .book:nth-child(8) { left: 80%; animation-delay: 14s; }

        @keyframes float {
            0% {
                transform: translateY(100vh) rotate(0deg);
            }
            100% {
                transform: translateY(-100vh) rotate(360deg);
            }
        }

        .login-container {
            position: relative;
            z-index: 10;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 1100px;
            width: 95%;
            display: flex;
            animation: slideUp 0.8s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .left-section {
            flex: 1;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            padding: 60px 40px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .left-section::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: moveGrid 20s linear infinite;
        }

        @keyframes moveGrid {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .logo-section {
            position: relative;
            z-index: 2;
        }

        .library-icon {
            font-size: 5rem;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
            display: inline-block;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .left-section h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            font-weight: 800;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .left-section p {
            font-size: 1.2rem;
            line-height: 1.8;
            opacity: 0.95;
            animation: fadeIn 1.5s ease;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 40px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: scale(1.05);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .right-section {
            flex: 1;
            padding: 60px 50px;
            background: white;
        }

        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .form-header h2 {
            font-size: 2.5rem;
            color: #1e3a8a;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .form-header p {
            color: #64748b;
            font-size: 1.1rem;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #dc2626;
            border: 2px solid #fca5a5;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: shake 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #1e293b;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .input-group {
            position: relative;
        }

        .input-group i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 1.1rem;
        }

        .form-control {
            width: 100%;
            padding: 16px 20px 16px 50px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s;
            background: #f8fafc;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            background: white;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(59, 130, 246, 0.4);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .quick-login {
            margin-top: 35px;
            padding-top: 35px;
            border-top: 2px solid #e2e8f0;
        }

        .quick-login h3 {
            font-size: 1rem;
            color: #64748b;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .demo-accounts {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .demo-btn {
            padding: 14px;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .demo-btn:hover {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            border-color: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.2);
        }

        .demo-btn .icon {
            font-size: 1.2rem;
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                margin: 20px;
            }

            .left-section {
                padding: 40px 30px;
            }

            .left-section h1 {
                font-size: 2rem;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Floating Books Background -->
    <div class="floating-books">
        <div class="book">📚</div>
        <div class="book">📖</div>
        <div class="book">📕</div>
        <div class="book">📗</div>
        <div class="book">📘</div>
        <div class="book">📙</div>
        <div class="book">📔</div>
        <div class="book">📓</div>
    </div>

    <div class="login-container">
        <div class="left-section">
            <div class="logo-section">
                <div class="library-icon">📚</div>
                <h1>BookStore</h1>
                <p>Discover endless stories, knowledge, and adventures. Your next favorite book is just a click away.</p>
            </div>

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number">1M+</div>
                    <div class="stat-label">Books Available</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">50K+</div>
                    <div class="stat-label">Happy Readers</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Support</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">Fast</div>
                    <div class="stat-label">Delivery</div>
                </div>
            </div>
        </div>

        <div class="right-section">
            <div class="form-header">
                <h2>Welcome Back!</h2>
                <p>Sign in to continue your reading journey</p>
            </div>

            <?php if ($error): ?>
                <div class="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" class="form-control" 
                               placeholder="your@email.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" class="form-control" 
                               placeholder="Enter your password" required>
                    </div>
                </div>

                <button type="submit" name="login" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>

            <div class="quick-login">
                <h3>🚀 Quick Demo Login</h3>
                <div class="demo-accounts">
                    <button class="demo-btn" onclick="fillDemo('admin@bookstore.com', 'password')">
                        <span class="icon">👑</span> Admin
                    </button>
                    <button class="demo-btn" onclick="fillDemo('publisher@bookstore.com', 'password')">
                        <span class="icon">🏢</span> Publisher
                    </button>
                    <button class="demo-btn" onclick="fillDemo('raj.delivery@bookstore.com', 'password')">
                        <span class="icon">🚛</span> Delivery
                    </button>
                    <button class="demo-btn" onclick="fillDemo('customer@bookstore.com', 'password')">
                        <span class="icon">🛍️</span> Customer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function fillDemo(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;

            // Add a little animation
            const form = document.querySelector('form');
            form.style.transform = 'scale(0.98)';
            setTimeout(() => {
                form.style.transform = 'scale(1)';
            }, 100);
        }
    </script>
</body>
</html>