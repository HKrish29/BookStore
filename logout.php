<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <div class="login-card text-center">
            <div class="login-body">
                <i class="fas fa-sign-out-alt fa-4x text-success mb-4"></i>
                <h2>Logged Out Successfully</h2>
                <p class="text-muted mb-4">Thank you for using BookStore!</p>
                <a href="../index.php" class="btn btn-primary">
                    <i class="fas fa-home me-2"></i>Back to Home
                </a>
            </div>
        </div>
    </div>

    <script>
        // Auto redirect after 3 seconds
        setTimeout(function() {
            window.location.href = 'C:/xampp/htdocs/bookstore1/login/index.php';
        }, 3000);
    </script>
</body>
</html>