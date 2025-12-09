// BookStore Management System - Enhanced JavaScript

// Theme Management
class ThemeManager {
    constructor() {
        this.currentTheme = localStorage.getItem('theme') || 'light';
        this.init();
    }

    init() {
        this.applyTheme(this.currentTheme);
        this.bindEvents();
    }

    bindEvents() {
        const themeToggle = document.getElementById('themeToggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', () => this.toggleTheme());
        }
    }

    toggleTheme() {
        this.currentTheme = this.currentTheme === 'light' ? 'dark' : 'light';
        this.applyTheme(this.currentTheme);
        localStorage.setItem('theme', this.currentTheme);
    }

    applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        const themeIcon = document.getElementById('themeIcon');
        if (themeIcon) {
            themeIcon.className = theme === 'light' ? 'fas fa-moon' : 'fas fa-sun';
        }
    }
}

// BookStore Application Class
class BookStoreApp {
    constructor() {
        this.books = [
            {
                id: 1,
                title: "The Great Adventure",
                author: "John Smith",
                category: "Fiction",
                price: 299,
                image: "https://picsum.photos/200/300?random=1",
                description: "An epic tale of courage and discovery"
            },
            {
                id: 2,
                title: "Data Structures Fundamentals",
                author: "Dr. Sarah Johnson",
                category: "Academic",
                price: 599,
                image: "https://picsum.photos/200/300?random=2",
                description: "Complete guide to data structures"
            },
            {
                id: 3,
                title: "Modern Web Development",
                author: "Mike Chen",
                category: "Technology",
                price: 449,
                image: "https://picsum.photos/200/300?random=3",
                description: "Learn modern web technologies"
            },
            {
                id: 4,
                title: "The Mystery of Silent Hills",
                author: "Emma Watson",
                category: "Mystery",
                price: 199,
                image: "https://picsum.photos/200/300?random=4",
                description: "A thrilling mystery novel"
            },
            {
                id: 5,
                title: "Business Strategy Essentials",
                author: "Robert Brown",
                category: "Business",
                price: 799,
                image: "https://picsum.photos/200/300?random=5",
                description: "Master business planning"
            },
            {
                id: 6,
                title: "Love in the Time of Coffee",
                author: "Lisa Parker",
                category: "Romance",
                price: 249,
                image: "https://picsum.photos/200/300?random=6",
                description: "A heartwarming love story"
            },
            {
                id: 7,
                title: "Journey to Mars",
                author: "Alex Turner",
                category: "Science Fiction",
                price: 349,
                image: "https://picsum.photos/200/300?random=7",
                description: "An incredible sci-fi adventure"
            },
            {
                id: 8,
                title: "The Art of Success",
                author: "Maria Garcia",
                category: "Self-Help",
                price: 399,
                image: "https://picsum.photos/200/300?random=8",
                description: "Transform your life"
            }
        ];

        this.categories = [
            { name: 'Fiction', count: 25, icon: 'fas fa-book' },
            { name: 'Academic', count: 18, icon: 'fas fa-graduation-cap' },
            { name: 'Technology', count: 32, icon: 'fas fa-laptop-code' },
            { name: 'Mystery', count: 15, icon: 'fas fa-search' },
            { name: 'Business', count: 21, icon: 'fas fa-briefcase' },
            { name: 'Romance', count: 12, icon: 'fas fa-heart' },
            { name: 'Science Fiction', count: 19, icon: 'fas fa-rocket' },
            { name: 'Self-Help', count: 14, icon: 'fas fa-user-check' }
        ];

        this.cart = JSON.parse(localStorage.getItem('cart')) || [];
        this.currentUser = JSON.parse(localStorage.getItem('currentUser')) || null;

        this.init();
    }

    init() {
        this.bindEvents();
        this.updateCartCount();
        this.checkLoginStatus();
    }

    bindEvents() {
        // Search functionality
        const searchInput = document.getElementById('searchBooks');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => this.searchBooks(e.target.value));
        }

        // Category filter
        const categoryFilter = document.getElementById('categoryFilter');
        if (categoryFilter) {
            categoryFilter.addEventListener('change', (e) => this.filterByCategory(e.target.value));
        }

        // Sort functionality
        const sortSelect = document.getElementById('sortBooks');
        if (sortSelect) {
            sortSelect.addEventListener('change', (e) => this.sortBooks(e.target.value));
        }
    }

    searchBooks(query) {
        const filteredBooks = this.books.filter(book => 
            book.title.toLowerCase().includes(query.toLowerCase()) ||
            book.author.toLowerCase().includes(query.toLowerCase()) ||
            book.category.toLowerCase().includes(query.toLowerCase())
        );
        this.displayBooks(filteredBooks);
    }

    filterByCategory(category) {
        if (category === 'all') {
            this.displayBooks(this.books);
        } else {
            const filteredBooks = this.books.filter(book => book.category === category);
            this.displayBooks(filteredBooks);
        }
    }

    sortBooks(sortBy) {
        let sortedBooks = [...this.books];

        switch(sortBy) {
            case 'title':
                sortedBooks.sort((a, b) => a.title.localeCompare(b.title));
                break;
            case 'author':
                sortedBooks.sort((a, b) => a.author.localeCompare(b.author));
                break;
            case 'price-low':
                sortedBooks.sort((a, b) => a.price - b.price);
                break;
            case 'price-high':
                sortedBooks.sort((a, b) => b.price - a.price);
                break;
            default:
                sortedBooks = this.books;
        }

        this.displayBooks(sortedBooks);
    }

    displayBooks(books) {
        const booksContainer = document.getElementById('booksContainer');
        if (!booksContainer) return;

        booksContainer.innerHTML = books.map(book => `
            <div class="col-md-3 mb-4">
                <div class="book-card fade-in" onclick="app.viewBookDetails(${book.id})">
                    <img src="${book.image}" alt="${book.title}" class="book-image">
                    <div class="book-info">
                        <div class="book-category">${book.category}</div>
                        <h5 class="book-title">${book.title}</h5>
                        <p class="book-author">by ${book.author}</p>
                        <p class="book-price">₹${book.price}</p>
                        <button class="btn btn-primary btn-sm w-100" onclick="event.stopPropagation(); app.addToCart(${book.id})">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        `).join('');
    }

    displayCategories() {
        const categoriesContainer = document.getElementById('categoriesContainer');
        if (!categoriesContainer) return;

        categoriesContainer.innerHTML = this.categories.map(category => `
            <div class="col-md-3 mb-4">
                <div class="category-card" onclick="app.filterByCategory('${category.name}')">
                    <div class="category-icon">
                        <i class="${category.icon}"></i>
                    </div>
                    <h5 class="category-name">${category.name}</h5>
                    <p class="category-count">${category.count} books</p>
                </div>
            </div>
        `).join('');
    }

    addToCart(bookId) {
        const book = this.books.find(b => b.id === bookId);
        if (book) {
            const existingItem = this.cart.find(item => item.id === bookId);
            if (existingItem) {
                existingItem.quantity++;
            } else {
                this.cart.push({ ...book, quantity: 1 });
            }
            this.saveCart();
            this.updateCartCount();
            this.showNotification('Book added to cart!', 'success');
        }
    }

    removeFromCart(bookId) {
        this.cart = this.cart.filter(item => item.id !== bookId);
        this.saveCart();
        this.updateCartCount();
        this.displayCart();
    }

    updateCartCount() {
        const cartCount = document.getElementById('cartCount');
        if (cartCount) {
            cartCount.textContent = this.cart.reduce((total, item) => total + item.quantity, 0);
        }
    }

    saveCart() {
        localStorage.setItem('cart', JSON.stringify(this.cart));
    }

    displayCart() {
        const cartContainer = document.getElementById('cartContainer');
        if (!cartContainer) return;

        if (this.cart.length === 0) {
            cartContainer.innerHTML = `
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <h4>Your cart is empty</h4>
                    <p class="text-muted">Add some books to get started!</p>
                    <a href="books/view_books.php" class="btn btn-primary">Browse Books</a>
                </div>
            `;
            return;
        }

        const total = this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

        cartContainer.innerHTML = `
            <div class="row">
                <div class="col-md-8">
                    ${this.cart.map(item => `
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <img src="${item.image}" class="img-fluid" alt="${item.title}">
                                    </div>
                                    <div class="col-md-6">
                                        <h5>${item.title}</h5>
                                        <p class="text-muted">by ${item.author}</p>
                                        <p class="text-primary fw-bold">₹${item.price}</p>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="d-flex align-items-center">
                                            <button class="btn btn-sm btn-outline-secondary" onclick="app.updateQuantity(${item.id}, ${item.quantity - 1})">-</button>
                                            <span class="mx-2">${item.quantity}</span>
                                            <button class="btn btn-sm btn-outline-secondary" onclick="app.updateQuantity(${item.id}, ${item.quantity + 1})">+</button>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <button class="btn btn-sm btn-danger" onclick="app.removeFromCart(${item.id})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `).join('')}
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>₹${total}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span>Free</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total: ₹${total}</strong>
                            </div>
                            <button class="btn btn-primary w-100" onclick="app.proceedToCheckout()">
                                Proceed to Checkout
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    updateQuantity(bookId, newQuantity) {
        if (newQuantity <= 0) {
            this.removeFromCart(bookId);
            return;
        }

        const item = this.cart.find(item => item.id === bookId);
        if (item) {
            item.quantity = newQuantity;
            this.saveCart();
            this.updateCartCount();
            this.displayCart();
        }
    }

    proceedToCheckout() {
        if (this.cart.length === 0) {
            this.showNotification('Your cart is empty!', 'warning');
            return;
        }

        if (!this.currentUser) {
            this.showNotification('Please login to continue!', 'warning');
            window.location.href = 'login/login.php';
            return;
        }

        window.location.href = 'orders/place_order.php';
    }

    viewBookDetails(bookId) {
        const book = this.books.find(b => b.id === bookId);
        if (book) {
            // Store book data for details page
            localStorage.setItem('selectedBook', JSON.stringify(book));
            window.location.href = `books/book_details.php?id=${bookId}`;
        }
    }

    // Login functionality
    login(email, password, role) {
        // Simulate login - in real app, this would be an API call
        const users = {
            'admin@bookstore.com': { name: 'Admin User', role: 'admin' },
            'john.author@bookstore.com': { name: 'John Author', role: 'author' },
            'sarah.publisher@bookstore.com': { name: 'Sarah Publisher', role: 'publisher' },
            'mike.customer@bookstore.com': { name: 'Mike Customer', role: 'user' },
            'tom.delivery@bookstore.com': { name: 'Tom Delivery', role: 'delivery' }
        };

        if (users[email] && users[email].role === role) {
            this.currentUser = { email, ...users[email] };
            localStorage.setItem('currentUser', JSON.stringify(this.currentUser));
            this.showNotification('Login successful!', 'success');
            this.redirectToDashboard(role);
            return true;
        } else {
            this.showNotification('Invalid credentials!', 'danger');
            return false;
        }
    }

    logout() {
        this.currentUser = null;
        localStorage.removeItem('currentUser');
        this.showNotification('Logged out successfully!', 'info');
        window.location.href = '../index.php';
    }

    checkLoginStatus() {
        const loginBtn = document.getElementById('loginBtn');
        const userMenu = document.getElementById('userMenu');

        if (this.currentUser) {
            if (loginBtn) loginBtn.style.display = 'none';
            if (userMenu) {
                userMenu.style.display = 'block';
                userMenu.innerHTML = `
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            ${this.currentUser.name}
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="dashboard/${this.currentUser.role}.php">Dashboard</a></li>
                            <li><a class="dropdown-item" href="#" onclick="app.logout()">Logout</a></li>
                        </ul>
                    </div>
                `;
            }
        } else {
            if (loginBtn) loginBtn.style.display = 'block';
            if (userMenu) userMenu.style.display = 'none';
        }
    }

    redirectToDashboard(role) {
        setTimeout(() => {
            window.location.href = `../dashboard/${role}.php`;
        }, 1000);
    }

    // Notification system
    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 5000);
    }

    // Form validation
    validateForm(formId) {
        const form = document.getElementById(formId);
        if (!form) return false;

        const inputs = form.querySelectorAll('input[required], select[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!input.value.trim()) {
                input.classList.add('is-invalid');
                isValid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });

        return isValid;
    }

    // Initialize page-specific functionality
    initPage() {
        const path = window.location.pathname;

        if (path.includes('index.php') || path.endsWith('/')) {
            this.displayBooks(this.books);
            this.displayCategories();
        } else if (path.includes('view_books.php')) {
            this.displayBooks(this.books);
        } else if (path.includes('cart.php')) {
            this.displayCart();
        }
    }

    // Dashboard data
    getDashboardData(role) {
        const data = {
            admin: {
                stats: [
                    { label: 'Total Users', value: 1247, icon: 'fas fa-users', color: 'primary' },
                    { label: 'Total Books', value: 856, icon: 'fas fa-book', color: 'success' },
                    { label: 'Total Orders', value: 432, icon: 'fas fa-shopping-bag', color: 'warning' },
                    { label: 'Revenue', value: '₹1,25,000', icon: 'fas fa-rupee-sign', color: 'info' }
                ]
            },
            author: {
                stats: [
                    { label: 'My Books', value: 12, icon: 'fas fa-book', color: 'primary' },
                    { label: 'Books Sold', value: 234, icon: 'fas fa-shopping-cart', color: 'success' },
                    { label: 'Earnings', value: '₹45,600', icon: 'fas fa-rupee-sign', color: 'warning' },
                    { label: 'Reviews', value: 89, icon: 'fas fa-star', color: 'info' }
                ]
            },
            publisher: {
                stats: [
                    { label: 'Published Books', value: 156, icon: 'fas fa-book', color: 'primary' },
                    { label: 'Pending Approval', value: 8, icon: 'fas fa-clock', color: 'warning' },
                    { label: 'Authors', value: 45, icon: 'fas fa-users', color: 'success' },
                    { label: 'Revenue', value: '₹78,900', icon: 'fas fa-rupee-sign', color: 'info' }
                ]
            },
            user: {
                stats: [
                    { label: 'Books Purchased', value: 23, icon: 'fas fa-book', color: 'primary' },
                    { label: 'Orders', value: 18, icon: 'fas fa-shopping-bag', color: 'success' },
                    { label: 'Wishlist', value: 12, icon: 'fas fa-heart', color: 'danger' },
                    { label: 'Reviews Given', value: 15, icon: 'fas fa-star', color: 'warning' }
                ]
            },
            delivery: {
                stats: [
                    { label: 'Assigned Orders', value: 34, icon: 'fas fa-truck', color: 'primary' },
                    { label: 'Completed', value: 28, icon: 'fas fa-check-circle', color: 'success' },
                    { label: 'In Transit', value: 6, icon: 'fas fa-shipping-fast', color: 'warning' },
                    { label: 'Rating', value: '4.8/5', icon: 'fas fa-star', color: 'info' }
                ]
            }
        };

        return data[role] || data.user;
    }

    displayDashboard(role) {
        const dashboardData = this.getDashboardData(role);
        const statsContainer = document.getElementById('dashboardStats');

        if (statsContainer && dashboardData.stats) {
            statsContainer.innerHTML = dashboardData.stats.map(stat => `
                <div class="col-md-3 mb-4">
                    <div class="stats-card">
                        <div class="stats-icon text-${stat.color} mb-2">
                            <i class="${stat.icon} fa-2x"></i>
                        </div>
                        <div class="stats-number">${stat.value}</div>
                        <div class="stats-label">${stat.label}</div>
                    </div>
                </div>
            `).join('');
        }
    }
}

// Initialize application when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize theme manager
    window.themeManager = new ThemeManager();

    // Initialize BookStore app
    window.app = new BookStoreApp();

    // Initialize page-specific functionality
    app.initPage();

    // Add smooth scrolling to all anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
});

// Global functions for inline event handlers
function toggleTheme() {
    if (window.themeManager) {
        window.themeManager.toggleTheme();
    }
}

function loginUser() {
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const role = document.getElementById('role').value;

    if (app.validateForm('loginForm')) {
        app.login(email, password, role);
    }
}

function registerUser() {
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;

    if (app.validateForm('registerForm')) {
        if (password !== confirmPassword) {
            app.showNotification('Passwords do not match!', 'danger');
            return;
        }

        // Simulate registration
        app.showNotification('Registration successful! Please login.', 'success');
        setTimeout(() => {
            window.location.href = 'login.php';
        }, 2000);
    }
}
