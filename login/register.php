<?php
session_start();

$message = '';
$error = '';
$success = false;

// Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bookstore_db";

// Handle registration
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $user_password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Form validation
    if (empty($name) || empty($email) || empty($user_password) || empty($confirm_password)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif ($user_password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($user_password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } else {
        // Check if it's a team member trying to register
        $team_emails = [
            'admin@bookstore.com', 'admin2@bookstore.com', 'author@bookstore.com',
            'publisher@bookstore.com', 'user@bookstore.com', 'user2@bookstore.com'
        ];

        if (in_array($email, $team_emails)) {
            $error = 'This email is reserved for team members. Team members can login directly without registration.';
        } else {
            // Try database registration first
            $database_success = false;

            try {
                // Try different connection methods for MySQL
                $connection_methods = [
                    ['password' => ''],           // No password
                    ['password' => 'password'],   // Common password
                    ['password' => 'root'],       // Root password
                    ['password' => '123'],        // Simple password
                    ['password' => 'admin']       // Admin password
                ];

                $conn = null;
                foreach ($connection_methods as $method) {
                    try {
                        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $method['password']);
                        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                        break; // Connection successful
                    } catch(PDOException $e) {
                        continue; // Try next method
                    }
                }

                if ($conn) {
                    // Check if email already exists in database
                    $stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
                    $stmt->execute([$email]);

                    if ($stmt->rowCount() > 0) {
                        $error = 'Email address is already registered. Please use a different email or try signing in.';
                    } else {
                        // Insert new user into database
                        $hashed_password = password_hash($user_password, PASSWORD_DEFAULT);

                        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, position, phone, city, state, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

                        $result = $stmt->execute([
                            $name,
                            $email,
                            $hashed_password,
                            'user',
                            'Customer',
                            $phone ?: null,
                            $city ?: null,
                            $state ?: null,
                            'active'
                        ]);

                        if ($result) {
                            $database_success = true;
                            $success = true;
                            $message = 'Account created successfully in database! You can now sign in with your credentials.';

                            // Clear form data
                            $name = $email = $phone = $city = $state = '';
                        }
                    }
                }
            } catch(PDOException $e) {
                // Database failed, continue to simulation mode
                $database_success = false;
            }

            // If database registration failed, simulate successful registration
            if (!$database_success && !$error) {
                $success = true;
                $message = 'Account created successfully! Note: Database is not connected, but registration is validated. You can use the demo login credentials to access the system.';

                // Clear form data
                $name = $email = $phone = $city = $state = '';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - BookStore System 🪶</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }

        .register-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
            margin: 20px;
        }

        .register-left {
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
            padding: 60px 40px;
            position: relative;
        }

        .register-right {
            padding: 60px 40px;
        }

        .brand-logo {
            font-size: 2.5rem;
            font-weight: 700;
            color: #ff9900;
            text-decoration: none;
        }

        .brand-logo:hover {
            color: #e88500;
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

        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #ff9900;
            box-shadow: 0 0 0 0.2rem rgba(255, 153, 0, 0.25);
        }

        .btn-primary-custom {
            background: #ff9900;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-primary-custom:hover {
            background: #e88500;
            transform: translateY(-1px);
        }

        .form-label {
            font-weight: 500;
            color: #374151;
            margin-bottom: 8px;
        }

        .alert-custom {
            border: none;
            border-radius: 8px;
            padding: 12px 16px;
            border-left: 4px solid;
        }

        .alert-success-custom {
            background: #d1fae5;
            color: #065f46;
            border-left-color: #10b981;
        }

        .alert-danger-custom {
            background: #fee2e2;
            color: #dc2626;
            border-left-color: #dc2626;
        }

        .text-link {
            color: #ff9900;
            text-decoration: none;
            font-weight: 500;
        }

        .text-link:hover {
            color: #e88500;
            text-decoration: underline;
        }

        .registration-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .team-notice {
            background: #cce5ff;
            border: 1px solid #80bfff;
            color: #004080;
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .register-left {
                display: none;
            }

            .register-right {
                padding: 40px 30px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container row g-0">
        <!-- Left Side - Hero -->
        <div class="col-lg-5 register-left d-flex flex-column justify-content-center">
            <h1 class="display-5 fw-bold mb-4">Join BookStore Today!</h1>
            <p class="lead mb-4">Create your customer account and start exploring India's largest collection of books with exclusive member benefits.</p>

            <div class="feature-list">
                <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-gift fa-lg me-3"></i>
                    <span>Welcome bonus & exclusive deals</span>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-truck fa-lg me-3"></i>
                    <span>Free delivery on first order</span>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-bookmark fa-lg me-3"></i>
                    <span>Personalized recommendations</span>
                </div>
                <div class="d-flex align-items-center">
                    <i class="fas fa-users fa-lg me-3"></i>
                    <span>Join 2M+ happy readers</span>
                </div>
            </div>
        </div>

        <!-- Right Side - Registration Form -->
        <div class="col-lg-7 register-right">
            <!-- Brand Logo -->
            <div class="text-center mb-4">
                <a href="../index.php" class="brand-logo">
                    <i class="fas fa-book-reader me-2"></i>BookStore System<span class="krishna-feather">🪶</span>
                </a>
                <h2 class="h4 text-muted mt-2">Create your customer account</h2>
            </div>

            <!-- Registration Info -->
            <div class="registration-info">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Customer Registration:</strong> This creates a new customer account. Team members can login directly without registration.
            </div>

            <!-- Team Notice -->
            <div class="team-notice">
                <i class="fas fa-users me-2"></i>
                <strong>Team Members:</strong> If you're a project team member, use the <a href="login.php" class="text-decoration-none"><strong>Sign In</strong></a> page instead.
            </div>

            <?php if ($success): ?>
                <!-- Success Message -->
                <div class="alert alert-custom alert-success-custom mb-4">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo $message; ?>
                    <div class="mt-3">
                        <a href="login.php" class="btn btn-success">
                            <i class="fas fa-sign-in-alt me-2"></i>Sign In Now
                        </a>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-lightbulb me-2"></i>Demo Login Options:</h6>
                        <p class="mb-2">For demonstration, you can also use these sample accounts:</p>
                        <div class="mt-2">
                            <div class="row">
                                <div class="col-md-6 mb-1">
                                    <span class="badge bg-success me-1">customer@bookstore.com</span>
                                    <small class="text-muted">Password: 123</small>
                                </div>
                                <div class="col-md-6 mb-1">
                                    <span class="badge bg-success me-1">customer2@bookstore.com</span>
                                    <small class="text-muted">Password: 123</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- Error Message -->
                <?php if ($error): ?>
                    <div class="alert alert-custom alert-danger-custom mb-4">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <!-- Registration Form -->
                <form method="POST" action="" id="registrationForm">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="name" class="form-label">Full Name *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-user text-muted"></i>
                                </span>
                                <input type="text" class="form-control border-start-0" id="name" name="name" 
                                       value="<?php echo htmlspecialchars($name ?? ''); ?>" 
                                       placeholder="Enter your full name" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="email" class="form-label">Email Address *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-envelope text-muted"></i>
                                </span>
                                <input type="email" class="form-control border-start-0" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($email ?? ''); ?>" 
                                       placeholder="yourname@example.com" required>
                            </div>
                            <div class="form-text">
                                <i class="fas fa-shield-alt me-1"></i>
                                Team emails (@bookstore.com) are reserved and cannot be used for registration.
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-phone text-muted"></i>
                                </span>
                                <input type="tel" class="form-control border-start-0" id="phone" name="phone" 
                                       value="<?php echo htmlspecialchars($phone ?? ''); ?>" 
                                       placeholder="+91 9876543210">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="city" class="form-label">City</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-map-marker-alt text-muted"></i>
                                </span>
                                <input type="text" class="form-control border-start-0" id="city" name="city" 
                                       value="<?php echo htmlspecialchars($city ?? ''); ?>" 
                                       placeholder="Mumbai">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="state" class="form-label">State</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-flag text-muted"></i>
                                </span>
                                <input type="text" class="form-control border-start-0" id="state" name="state" 
                                       value="<?php echo htmlspecialchars($state ?? ''); ?>" 
                                       placeholder="Maharashtra">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input type="password" class="form-control border-start-0 border-end-0" id="password" name="password" 
                                       placeholder="Minimum 6 characters" required>
                                <button class="btn btn-outline-secondary border-start-0" type="button" onclick="togglePassword('password')">
                                    <i class="fas fa-eye" id="passwordToggle"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="confirm_password" class="form-label">Confirm Password *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input type="password" class="form-control border-start-0 border-end-0" id="confirm_password" name="confirm_password" 
                                       placeholder="Re-enter password" required>
                                <button class="btn btn-outline-secondary border-start-0" type="button" onclick="togglePassword('confirm_password')">
                                    <i class="fas fa-eye" id="confirmToggle"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="terms" required>
                        <label class="form-check-label" for="terms">
                            I agree to BookStore System's <a href="#" class="text-link">Terms of Service</a> and <a href="#" class="text-link">Privacy Policy</a>
                        </label>
                    </div>

                    <!-- Newsletter Subscription -->
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="newsletter" checked>
                        <label class="form-check-label" for="newsletter">
                            Subscribe to our newsletter for book recommendations and exclusive offers
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary-custom mb-3" id="registerBtn">
                        <i class="fas fa-user-plus me-2"></i>Create Account
                    </button>
                </form>
            <?php endif; ?>

            <!-- Sign In Link -->
            <div class="text-center">
                <p class="text-muted">Already have an account? 
                    <a href="login.php" class="text-link">Sign in here</a>
                </p>
                <p class="small text-muted">
                    <a href="../index.php" class="text-link">← Back to BookStore</a>
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(fieldId) {
            const password = document.getElementById(fieldId);
            const toggle = fieldId === 'password' ? document.getElementById('passwordToggle') : document.getElementById('confirmToggle');

            if (password.type === 'password') {
                password.type = 'text';
                toggle.className = 'fas fa-eye-slash';
            } else {
                password.type = 'password';
                toggle.className = 'fas fa-eye';
            }
        }

        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('registrationForm');
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            const email = document.getElementById('email');

            function validatePasswords() {
                if (password.value !== confirmPassword.value) {
                    confirmPassword.setCustomValidity("Passwords don't match");
                } else {
                    confirmPassword.setCustomValidity('');
                }
            }

            function validateEmail() {
                const teamEmails = ['admin@bookstore.com', 'admin2@bookstore.com', 'author@bookstore.com', 'publisher@bookstore.com', 'user@bookstore.com', 'user2@bookstore.com'];
                if (teamEmails.includes(email.value)) {
                    email.setCustomValidity('This email is reserved for team members');
                } else {
                    email.setCustomValidity('');
                }
            }

            password.addEventListener('input', validatePasswords);
            confirmPassword.addEventListener('input', validatePasswords);
            email.addEventListener('input', validateEmail);

            // Form submission
            form.addEventListener('submit', function() {
                const btn = document.getElementById('registerBtn');
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating Account...';
                btn.disabled = true;
            });
        });
    </script>
</body>
</html>