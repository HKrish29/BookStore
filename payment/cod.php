<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <!-- Success Animation -->
                <div class="text-center mb-5">
                    <div class="success-animation">
                        <div class="checkmark">
                            <i class="fas fa-check"></i>
                        </div>
                    </div>
                    <h1 class="text-success mt-4">Order Placed Successfully!</h1>
                    <p class="text-muted">Thank you for your order. We'll deliver your books soon!</p>
                </div>

                <!-- Order Details Card -->
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-receipt me-2"></i>Order Details
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Order ID:</strong> <span id="orderId">#BS-<?php echo rand(100000, 999999); ?></span>
                            </div>
                            <div class="col-md-6">
                                <strong>Order Date:</strong> <?php echo date('M d, Y H:i'); ?>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <strong>Payment Method:</strong> Cash on Delivery
                            </div>
                            <div class="col-md-6">
                                <strong>Estimated Delivery:</strong> <span class="text-success"><?php echo date('M d, Y', strtotime('+2 days')); ?></span>
                            </div>
                        </div>

                        <!-- Shipping Address -->
                        <div class="mb-4">
                            <h6><i class="fas fa-map-marker-alt me-2"></i>Shipping Address</h6>
                            <div class="bg-light p-3 rounded" id="shippingAddress">
                                <!-- Address will be loaded by JavaScript -->
                            </div>
                        </div>

                        <!-- Order Items -->
                        <div class="mb-4">
                            <h6><i class="fas fa-box me-2"></i>Order Items</h6>
                            <div id="orderItems">
                                <!-- Items will be loaded by JavaScript -->
                            </div>
                        </div>

                        <!-- Order Summary -->
                        <div class="bg-light p-3 rounded">
                            <div id="orderSummary">
                                <!-- Summary will be loaded by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delivery Timeline -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-truck me-2"></i>Delivery Timeline</h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item active">
                                <div class="timeline-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6>Order Confirmed</h6>
                                    <p class="text-muted small"><?php echo date('M d, Y H:i'); ?></p>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-icon">
                                    <i class="fas fa-box"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6>Order Packed</h6>
                                    <p class="text-muted small">Within 24 hours</p>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-icon">
                                    <i class="fas fa-truck"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6>Out for Delivery</h6>
                                    <p class="text-muted small"><?php echo date('M d, Y', strtotime('+1 day')); ?></p>
                                </div>
                            </div>
                            <div class="timeline-item">
                                <div class="timeline-icon">
                                    <i class="fas fa-home"></i>
                                </div>
                                <div class="timeline-content">
                                    <h6>Delivered</h6>
                                    <p class="text-muted small"><?php echo date('M d, Y', strtotime('+2 days')); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Important Notes -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-info-circle me-2"></i>Important Notes</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="d-flex mb-3">
                                    <i class="fas fa-money-bill-wave text-success me-3 mt-1"></i>
                                    <div>
                                        <strong>Cash on Delivery</strong>
                                        <p class="text-muted small mb-0">Pay the exact amount when your order arrives</p>
                                    </div>
                                </div>
                                <div class="d-flex mb-3">
                                    <i class="fas fa-shield-alt text-primary me-3 mt-1"></i>
                                    <div>
                                        <strong>Quality Assurance</strong>
                                        <p class="text-muted small mb-0">All books are carefully packed and quality checked</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex mb-3">
                                    <i class="fas fa-phone text-info me-3 mt-1"></i>
                                    <div>
                                        <strong>Order Support</strong>
                                        <p class="text-muted small mb-0">Call us at +91-XXXXX-XXXXX for any queries</p>
                                    </div>
                                </div>
                                <div class="d-flex mb-3">
                                    <i class="fas fa-undo text-warning me-3 mt-1"></i>
                                    <div>
                                        <strong>Easy Returns</strong>
                                        <p class="text-muted small mb-0">7-day easy return policy available</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="text-center mb-5">
                    <a href="../books/view_books.php" class="btn btn-primary btn-lg me-3">
                        <i class="fas fa-book me-2"></i>Continue Shopping
                    </a>
                    <a href="../orders/view_orders.php" class="btn btn-success btn-lg">
                        <i class="fas fa-eye me-2"></i>Track Order
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadOrderConfirmation();
            clearCart();
        });

        function loadOrderConfirmation() {
            const orderData = JSON.parse(localStorage.getItem('currentOrder'));
            if (!orderData) {
                window.location.href = '../books/view_books.php';
                return;
            }

            // Load shipping address
            document.getElementById('shippingAddress').innerHTML = `
                <strong>${orderData.fullName}</strong><br>
                ${orderData.address}<br>
                ${orderData.city}, ${orderData.state} - ${orderData.pincode}<br>
                Phone: ${orderData.phone}<br>
                Email: ${orderData.email}
            `;

            // Load order items
            const total = orderData.items.reduce((sum, item) => sum + (item.price * item.quantity), 0);

            document.getElementById('orderItems').innerHTML = orderData.items.map(item => `
                <div class="d-flex align-items-center mb-3 p-2 border rounded">
                    <img src="${item.image}" class="me-3" style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px;">
                    <div class="flex-grow-1">
                        <h6 class="mb-1">${item.title}</h6>
                        <p class="text-muted small mb-0">by ${item.author}</p>
                        <p class="text-muted small mb-0">Quantity: ${item.quantity}</p>
                    </div>
                    <div class="text-end">
                        <strong>₹${item.price * item.quantity}</strong>
                    </div>
                </div>
            `).join('');

            // Load order summary
            document.getElementById('orderSummary').innerHTML = `
                <div class="d-flex justify-content-between mb-2">
                    <span>Items Total (${orderData.items.reduce((total, item) => total + item.quantity, 0)} items):</span>
                    <span>₹${total}</span>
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
                    <strong>Total Amount (COD):</strong>
                    <strong class="text-success">₹${total}</strong>
                </div>
            `;
        }

        function clearCart() {
            // Clear cart and order data
            localStorage.removeItem('cart');
            localStorage.removeItem('currentOrder');

            // Update cart count in header
            if (window.app) {
                app.updateCartCount();
            }
        }
    </script>

    <style>
        .success-animation {
            display: inline-block;
        }

        .checkmark {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #28a745;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto;
            animation: scaleIn 0.5s ease-out;
        }

        @keyframes scaleIn {
            0% {
                transform: scale(0);
            }
            100% {
                transform: scale(1);
            }
        }

        .timeline {
            position: relative;
        }

        .timeline-item {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
            position: relative;
        }

        .timeline-item:not(:last-child):before {
            content: '';
            position: absolute;
            left: 24px;
            top: 48px;
            width: 2px;
            height: 40px;
            background: #e9ecef;
        }

        .timeline-item.active:not(:last-child):before {
            background: #28a745;
        }

        .timeline-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #e9ecef;
            color: #6c757d;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            position: relative;
            z-index: 1;
        }

        .timeline-item.active .timeline-icon {
            background: #28a745;
            color: white;
        }

        .timeline-content h6 {
            margin-bottom: 0.25rem;
        }
    </style>
</body>
</html>