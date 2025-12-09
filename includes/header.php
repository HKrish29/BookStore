<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/') !== false && strpos($_SERVER['REQUEST_URI'], 'index.php') === false) ? '../' : ''; ?>index.php">
            <i class="fas fa-book-reader"></i>
            BookStore
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/') !== false && strpos($_SERVER['REQUEST_URI'], 'index.php') === false) ? '../' : ''; ?>index.php">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/') !== false && strpos($_SERVER['REQUEST_URI'], 'index.php') === false) ? '../' : ''; ?>books/view_books.php">
                        <i class="fas fa-book"></i> Books
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-list"></i> Categories
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-book"></i> Fiction</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-graduation-cap"></i> Academic</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-laptop-code"></i> Technology</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-search"></i> Mystery</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-briefcase"></i> Business</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-heart"></i> Romance</a></li>
                    </ul>
                </li>
            </ul>

            <div class="navbar-nav d-flex align-items-center">
                <!-- Cart -->
                <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/') !== false && strpos($_SERVER['REQUEST_URI'], 'index.php') === false) ? '../' : ''; ?>orders/cart.php" class="btn btn-outline-primary me-2 position-relative">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartCount">
                        0
                    </span>
                </a>

                <!-- Theme Toggle -->
                <button class="theme-toggle me-3" id="themeToggle" onclick="toggleTheme()">
                    <i class="fas fa-moon" id="themeIcon"></i>
                </button>

                <!-- User Menu -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo $_SESSION['user_name']; ?>
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/') !== false && strpos($_SERVER['REQUEST_URI'], 'index.php') === false) ? '../' : ''; ?>dashboard/<?php echo $_SESSION['user_role']; ?>.php">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/') !== false && strpos($_SERVER['REQUEST_URI'], 'index.php') === false) ? '../' : ''; ?>orders/view_orders.php">
                                <i class="fas fa-shopping-bag"></i> My Orders
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/') !== false && strpos($_SERVER['REQUEST_URI'], 'index.php') === false) ? '../' : ''; ?>login/logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/') !== false && strpos($_SERVER['REQUEST_URI'], 'index.php') === false) ? '../' : ''; ?>login/login.php" class="btn btn-primary me-2" id="loginBtn">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/') !== false && strpos($_SERVER['REQUEST_URI'], 'index.php') === false) ? '../' : ''; ?>login/register.php" class="btn btn-outline-primary">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>