<?php
/**
 * Authentication Functions
 * Handles user login, logout, session management, and role-based access
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
require_once(__DIR__ . '/../config/database.php');

/**
 * Login user
 * @param string $email User email
 * @param string $password User password
 * @param bool $remember Remember me option
 * @return array Result with status and message
 */
function loginUser($email, $password, $remember = false) {
    global $pdo;

    try {
        // Validate inputs
        if (empty($email) || empty($password)) {
            return ['status' => false, 'message' => 'Please fill in all fields'];
        }

        // Prepare and execute query
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            return ['status' => false, 'message' => 'Invalid email or password'];
        }

        // Verify password
        if (!password_verify($password, $user['password'])) {
            return ['status' => false, 'message' => 'Invalid email or password'];
        }

        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['user_type'];
        $_SESSION['logged_in'] = true;

        // Set remember me cookie if requested
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            setcookie('remember_token', $token, time() + (86400 * 30), '/'); // 30 days

            // Store token in database (you may need to add this column)
            // $stmt = $pdo->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
            // $stmt->execute([$token, $user['id']]);
        }

        return [
            'status' => true, 
            'message' => 'Login successful',
            'redirect' => getDashboardUrl($user['user_type'])
        ];

    } catch (PDOException $e) {
        error_log("Login Error: " . $e->getMessage());
        return ['status' => false, 'message' => 'An error occurred. Please try again.'];
    }
}

/**
 * Register new user
 * @param array $data User registration data
 * @return array Result with status and message
 */
function registerUser($data) {
    global $pdo;

    try {
        // Validate inputs
        $required = ['name', 'email', 'password', 'user_type'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return ['status' => false, 'message' => 'Please fill in all required fields'];
            }
        }

        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$data['email']]);
        if ($stmt->fetch()) {
            return ['status' => false, 'message' => 'Email already registered'];
        }

        // Hash password
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

        // Insert user
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, user_type, phone, created_at) 
            VALUES (?, ?, ?, ?, ?, NOW())
        ");

        $stmt->execute([
            $data['name'],
            $data['email'],
            $hashedPassword,
            $data['user_type'] ?? 'customer',
            $data['phone'] ?? null
        ]);

        return ['status' => true, 'message' => 'Registration successful! Please login.'];

    } catch (PDOException $e) {
        error_log("Registration Error: " . $e->getMessage());
        return ['status' => false, 'message' => 'Registration failed. Please try again.'];
    }
}

/**
 * Logout user
 */
function logoutUser() {
    // Unset all session variables
    $_SESSION = array();

    // Destroy session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }

    // Remove remember me cookie
    if (isset($_COOKIE['remember_token'])) {
        setcookie('remember_token', '', time() - 3600, '/');
    }

    // Destroy session
    session_destroy();

    // Redirect to login
    header('Location: ../login/login.php');
    exit();
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

/**
 * Require login (redirect if not logged in)
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../login/login.php');
        exit();
    }
}

/**
 * Check if user has specific role
 * @param string|array $roles Role(s) to check
 * @return bool
 */
function hasRole($roles) {
    if (!isLoggedIn()) {
        return false;
    }

    $roles = is_array($roles) ? $roles : [$roles];
    return in_array($_SESSION['user_role'], $roles);
}

/**
 * Require specific role (redirect if unauthorized)
 * @param string|array $roles Required role(s)
 */
function requireRole($roles) {
    if (!hasRole($roles)) {
        header('Location: ../login/login.php?error=unauthorized');
        exit();
    }
}

/**
 * Get dashboard URL based on user role
 * @param string $role User role
 * @return string Dashboard URL
 */
function getDashboardUrl($role) {
    $dashboards = [
        'admin' => '../dashboard/admin.php',
        'author' => '../dashboard/author.php',
        'publisher' => '../dashboard/publisher.php',
        'delivery_agent' => '../dashboard/delivery_agent.php',
        'customer' => '../dashboard/user.php'
    ];

    return $dashboards[$role] ?? '../dashboard/user.php';
}

/**
 * Get current user data
 * @return array|null
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }

    return [
        'id' => $_SESSION['user_id'] ?? null,
        'name' => $_SESSION['user_name'] ?? null,
        'email' => $_SESSION['user_email'] ?? null,
        'role' => $_SESSION['user_role'] ?? null
    ];
}

/**
 * Generate CSRF token
 * @return string
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * @param string $token Token to verify
 * @return bool
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitize input
 * @param string $data Input data
 * @return string Sanitized data
 */
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

?>