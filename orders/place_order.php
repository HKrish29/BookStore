<?php
session_start();
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login/login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Place Order - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="../books/view_books.php">Books</a></li>
                <li class="breadcrumb-item active">Place Order</li>
            </ol>
        </nav>

        <!-- Order Steps -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="step active">
                                    <div class="step-icon">
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <div class="step-title">Cart Review</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="step active">
                                    <div class="step-icon">
                                        <i class="fas fa-map-marker-alt"></i>
                                    </div>
                                    <div class="step-title">Shipping Info</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="step active">
                                    <div class="step-icon">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <div class="step-title">Payment</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="step">
                                    <div class="step-icon">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="step-title">Confirmation</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Order Form -->
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-map-marker-alt me-2"></i>Shipping Information</h5>
                    </div>
                    <div class="card-body">
                        <form id="orderForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="fullName" value="<?php echo $_SESSION['user_name']; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control" id="phone" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" value="<?php echo $_SESSION['user_email']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Complete Address *</label>
                                <textarea class="form-control" id="address" rows="3" placeholder="House/Flat number, Building name, Street, Area" required></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">City *</label>
                                    <input type="text" class="form-control" id="city" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">State *</label>
                                    <select class="form-select" id="state" required>
                                        <option value="">Select State</option>
                                        <option value="Maharashtra">Maharashtra</option>
                                        <option value="Delhi">Delhi</option>
                                        <option value="Karnataka">Karnataka</option>
                                        <option value="Tamil Nadu">Tamil Nadu</option>
                                        <option value="Gujarat">Gujarat</option>
                                        <option value="Rajasthan">Rajasthan</option>
                                        <option value="Uttar Pradesh">Uttar Pradesh</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">PIN Code *</label>
                                    <input type="text" class="form-control" id="pincode" maxlength="6" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Order Notes (Optional)</label>
                                <textarea class="form-control" id="notes" rows="2" placeholder="Any special instructions for delivery"></textarea>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-credit-card me-2"></i>Payment Method</h5>
                    </div>
                    <div class="card-body">
                        <div class="payment-method active" data-method="cod">
                            <div class="d-flex align-items-center">
                                <input type="radio" name="payment" id="cod" value="cod" checked class="me-3">
                                <div class="flex-grow-1">
                                    <label for="cod" class="form-label mb-1">
                                        <i class="fas fa-money-bill-wave text-success me-2"></i>
                                        <strong>Cash on Delivery</strong>
                                    </label>
                                    <p class="text-muted small mb-0">Pay when your order is delivered to your doorstep. No advance payment required.</p>
                                </div>
                                <div class="payment-icon">
                                    <i class="fas fa-truck text-success fa-2x"></i>
                                </div>
                            </div>
                        </div>

                        <div class="payment-method mt-3" data-method="online">
                            <div class="d-flex align-items-center">
                                <input type="radio" name="payment" id="online" value="online" class="me-3" disabled>
                                <div class="flex-grow-1">
                                    <label for="online" class="form-label mb-1">
                                        <i class="fas fa-credit-card text-primary me-2"></i>
                                        <strong>Online Payment</strong>
                                        <span class="badge bg-secondary ms-2">Coming Soon</span>
                                    </label>
                                    <p class="text-muted small mb-0">Pay online using UPI, Card, or Net Banking. (Feature coming soon)</p>
                                </div>
                                <div class="payment-icon opacity-50">
                                    <i class="fas fa-credit-card text-primary fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-md-4">
                <div class="card sticky-top" style="top: 100px;">
                    <div class="card-header">
                        <h5><i class="fas fa-receipt me-2"></i>Order Summary</h5>
                    </div>
                    <div class="card-body" id="orderSummary">
                        <!-- Order summary will be loaded by JavaScript -->
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-success btn-lg w-100" onclick="placeOrder()">
                            <i class="fas fa-check-circle me-2"></i>Place Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadOrderSummary();

            // Add payment method selection
            document.querySelectorAll('.payment-method').forEach(method => {
                method.addEventListener('click', function() {
                    if (!this.querySelector('input[type="radio"]').disabled) {
                        document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('active'));
                        this.classList.add('active');
                        this.querySelector('input[type="radio"]').checked = true;
                    }
                });
            });
        });

        function loadOrderSummary() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const summaryContainer = document.getElementById('orderSummary');

            if (cart.length === 0) {
                summaryContainer.innerHTML = `
                    <div class="text-center py-4">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <h5>Your cart is empty</h5>
                        <a href="../books/view_books.php" class="btn btn-primary">Browse Books</a>
                    </div>
                `;
                return;
            }

            const subtotal = cart.reduce((total, item) => total + (item.price * item.quantity), 0);
            const deliveryCharges = 0; // Free delivery
            const total = subtotal + deliveryCharges;

            summaryContainer.innerHTML = `
                <div class="order-items mb-3">
                    ${cart.map(item => `
                        <div class="d-flex align-items-center mb-2">
                            <img src="${item.image}" class="me-3" style="width: 40px; height: 56px; object-fit: cover; border-radius: 4px;">
                            <div class="flex-grow-1">
                                <h6 class="mb-0">${item.title}</h6>
                                <small class="text-muted">Qty: ${item.quantity}</small>
                            </div>
                            <div class="text-end">
                                <strong>₹${item.price * item.quantity}</strong>
                            </div>
                        </div>
                    `).join('')}
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal (${cart.reduce((total, item) => total + item.quantity, 0)} items):</span>
                    <span>₹${subtotal}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Delivery Charges:</span>
                    <span class="text-success">FREE</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Taxes:</span>
                    <span>Included</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total Amount:</strong>
                    <strong class="text-primary">₹${total}</strong>
                </div>
                <div class="mt-3 p-2 bg-light rounded">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt text-success me-2"></i>
                        Your order is secured and will be delivered safely
                    </small>
                </div>
            `;
        }

        function placeOrder() {
            // Validate form
            const form = document.getElementById('orderForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            // Get form data
            const orderData = {
                fullName: document.getElementById('fullName').value,
                phone: document.getElementById('phone').value,
                email: document.getElementById('email').value,
                address: document.getElementById('address').value,
                city: document.getElementById('city').value,
                state: document.getElementById('state').value,
                pincode: document.getElementById('pincode').value,
                notes: document.getElementById('notes').value,
                paymentMethod: document.querySelector('input[name="payment"]:checked').value,
                items: JSON.parse(localStorage.getItem('cart')) || []
            };

            // Store order data for confirmation page
            localStorage.setItem('currentOrder', JSON.stringify(orderData));

            // Redirect to confirmation page
            window.location.href = '../payment/cod.php';
        }
    </script>

    <style>
        .step {
            position: relative;
        }

        .step-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #e9ecef;
            color: #6c757d;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-size: 1.2rem;
        }

        .step.active .step-icon {
            background: #0d6efd;
            color: white;
        }

        .step-title {
            font-size: 0.9rem;
            color: #6c757d;
        }

        .step.active .step-title {
            color: #0d6efd;
            font-weight: 600;
        }

        .payment-method {
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .payment-method:hover:not(.payment-method:has(input:disabled)) {
            border-color: #0d6efd;
            background-color: #f8f9fa;
        }

        .payment-method.active {
            border-color: #0d6efd;
            background-color: #f8f9fa;
        }

        .payment-method:has(input:disabled) {
            opacity: 0.6;
            cursor: not-allowed;
        }
    </style>
</body>
</html>