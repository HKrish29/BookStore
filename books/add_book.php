<?php
session_start();

// Check if user is logged in and has permission to add books
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'], ['admin', 'author'])) {
    header('Location: ../login/login.php');
    exit();
}

$message = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'] ?? '';
    $author = $_POST['author'] ?? '';
    $category = $_POST['category'] ?? '';
    $price = $_POST['price'] ?? '';
    $description = $_POST['description'] ?? '';
    $isbn = $_POST['isbn'] ?? '';

    // Handle image upload
    $image_path = '';
    if (isset($_FILES['book_image']) && $_FILES['book_image']['error'] == 0) {
        $upload_dir = '../assets/images/books/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $file_extension = pathinfo($_FILES['book_image']['name'], PATHINFO_EXTENSION);
        $new_filename = uniqid('book_') . '.' . $file_extension;
        $upload_path = $upload_dir . $new_filename;

        if (move_uploaded_file($_FILES['book_image']['tmp_name'], $upload_path)) {
            $image_path = 'assets/images/books/' . $new_filename;
        }
    }

    // Validation
    if (empty($title) || empty($author) || empty($category) || empty($price)) {
        $error = 'Please fill in all required fields.';
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = 'Please enter a valid price.';
    } else {
        // In a real application, you would save this to database
        // For now, we'll just show success message
        $message = 'Book "' . htmlspecialchars($title) . '" has been added successfully! ✨';

        // Clear form
        $title = $author = $category = $price = $description = $isbn = '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Book - Digital Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            transition: all 0.3s ease;
        }
        .form-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 2rem;
        }
        .form-control, .form-select, .form-control:focus, .form-select:focus {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .image-preview {
            max-width: 200px;
            max-height: 250px;
            border-radius: 10px;
            margin-top: 1rem;
        }
        .upload-area {
            border: 2px dashed #667eea;
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            background: rgba(102, 126, 234, 0.05);
        }
        .upload-area:hover {
            background: rgba(102, 126, 234, 0.1);
            border-color: #5a67d8;
        }
        .upload-area.dragover {
            background: rgba(102, 126, 234, 0.15);
            border-color: #5a67d8;
            transform: scale(1.02);
        }

        /* Dark Mode Styles */
        [data-theme="dark"] {
            background-color: #1a1a1a;
            color: #ffffff;
        }
        [data-theme="dark"] .form-container {
            background: #2d2d2d;
            color: #ffffff;
        }
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background-color: #3d3d3d;
            border-color: #555;
            color: #ffffff;
        }
        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {
            background-color: #3d3d3d;
            border-color: #667eea;
            color: #ffffff;
        }
        [data-theme="dark"] .upload-area {
            background: rgba(102, 126, 234, 0.1);
            border-color: #667eea;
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
                <span class="navbar-text text-white me-3">
                    Welcome, <?php echo $_SESSION['user_name']; ?>! (<?php echo $_SESSION['user_position'] ?? ucfirst($_SESSION['user_role']); ?>)
                </span>
                <a href="../dashboard/<?php echo $_SESSION['user_role']; ?>.php" class="btn btn-light me-2">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="../login/logout.php" class="btn btn-outline-light">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="view_books.php">Books</a></li>
                <li class="breadcrumb-item active">Add New Book</li>
            </ol>
        </nav>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="form-container">
                    <div class="text-center mb-4">
                        <h2><i class="fas fa-plus-circle me-3 text-primary"></i>Add New Book</h2>
                        <p class="text-muted">Fill in the details to add a new book to the digital library</p>
                    </div>

                    <?php if ($message): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle me-2"></i><?php echo $message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="title" class="form-label">
                                    <i class="fas fa-book me-2 text-primary"></i>Book Title *
                                </label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo htmlspecialchars($title ?? ''); ?>" 
                                       placeholder="Enter the complete book title" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="author" class="form-label">
                                    <i class="fas fa-user-edit me-2 text-primary"></i>Author Name *
                                </label>
                                <input type="text" class="form-control" id="author" name="author" 
                                       value="<?php echo htmlspecialchars($author ?? ''); ?>"
                                       placeholder="Author's full name" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="category" class="form-label">
                                    <i class="fas fa-tags me-2 text-primary"></i>Category *
                                </label>
                                <select class="form-select" id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="Fiction" <?php echo ($category ?? '') == 'Fiction' ? 'selected' : ''; ?>>Fiction</option>
                                    <option value="Academic" <?php echo ($category ?? '') == 'Academic' ? 'selected' : ''; ?>>Academic</option>
                                    <option value="Technology" <?php echo ($category ?? '') == 'Technology' ? 'selected' : ''; ?>>Technology</option>
                                    <option value="Science" <?php echo ($category ?? '') == 'Science' ? 'selected' : ''; ?>>Science</option>
                                    <option value="History" <?php echo ($category ?? '') == 'History' ? 'selected' : ''; ?>>History</option>
                                    <option value="Biography" <?php echo ($category ?? '') == 'Biography' ? 'selected' : ''; ?>>Biography</option>
                                    <option value="Business" <?php echo ($category ?? '') == 'Business' ? 'selected' : ''; ?>>Business</option>
                                    <option value="Self-Help" <?php echo ($category ?? '') == 'Self-Help' ? 'selected' : ''; ?>>Self-Help</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="price" class="form-label">
                                    <i class="fas fa-rupee-sign me-2 text-primary"></i>Price (₹) *
                                </label>
                                <input type="number" class="form-control" id="price" name="price" min="1" step="0.01"
                                       value="<?php echo htmlspecialchars($price ?? ''); ?>" 
                                       placeholder="0.00" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="isbn" class="form-label">
                                    <i class="fas fa-barcode me-2 text-primary"></i>ISBN (Optional)
                                </label>
                                <input type="text" class="form-control" id="isbn" name="isbn"
                                       value="<?php echo htmlspecialchars($isbn ?? ''); ?>"
                                       placeholder="978-0-123456-78-9">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left me-2 text-primary"></i>Description
                            </label>
                            <textarea class="form-control" id="description" name="description" rows="4"
                                      placeholder="Enter book description, summary, key features, target audience..."><?php echo htmlspecialchars($description ?? ''); ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-image me-2 text-primary"></i>Book Cover Image
                            </label>
                            <div class="upload-area" onclick="document.getElementById('book_image').click()" id="uploadArea">
                                <div id="uploadContent">
                                    <i class="fas fa-cloud-upload-alt fa-4x text-primary mb-3"></i>
                                    <h5>Click to upload book cover</h5>
                                    <p class="text-muted mb-0">Or drag and drop your image here</p>
                                    <small class="text-muted">Supported: JPG, PNG, GIF • Max: 5MB</small>
                                </div>
                            </div>
                            <input type="file" class="d-none" id="book_image" name="book_image" 
                                   accept="image/*" onchange="previewImage(this)">
                            <img id="imagePreview" class="image-preview d-none" alt="Preview">
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg me-3" id="submitBtn">
                                <i class="fas fa-plus me-2"></i>Add Book to Library
                            </button>
                            <a href="view_books.php" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Image preview functionality
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const uploadContent = document.getElementById('uploadContent');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                    uploadContent.innerHTML = '<p class="mb-0 text-success"><i class="fas fa-check me-2"></i>Image uploaded successfully! Click to change.</p>';
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        // Drag and drop functionality
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('book_image');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, unhighlight, false);
        });

        uploadArea.addEventListener('drop', handleDrop, false);

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        function highlight(e) {
            uploadArea.classList.add('dragover');
        }

        function unhighlight(e) {
            uploadArea.classList.remove('dragover');
        }

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;

            if (files.length > 0) {
                fileInput.files = files;
                previewImage(fileInput);
            }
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

        // Form validation and enhancement
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const submitBtn = document.getElementById('submitBtn');

            form.addEventListener('submit', function(e) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Adding Book...';
                submitBtn.disabled = true;
            });
        });
    </script>
</body>
</html>