<?php
/**
 * Cart and Order Management Functions
 */

require_once(__DIR__ . '/../config/database.php');

/**
 * Add item to cart
 */
function addToCart($userId, $bookId, $quantity = 1) {
    global $pdo;

    try {
        // Check if item already in cart
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND book_id = ?");
        $stmt->execute([$userId, $bookId]);
        $existing = $stmt->fetch();

        if ($existing) {
            // Update quantity
            $newQty = $existing['quantity'] + $quantity;
            $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $stmt->execute([$newQty, $existing['id']]);
        } else {
            // Add new item
            $stmt = $pdo->prepare("INSERT INTO cart (user_id, book_id, quantity, added_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$userId, $bookId, $quantity]);
        }

        return ['status' => true, 'message' => 'Added to cart'];
    } catch (PDOException $e) {
        return ['status' => false, 'message' => 'Error adding to cart'];
    }
}

/**
 * Get cart items for user
 */
function getCartItems($userId) {
    global $pdo;

    $sql = "SELECT c.*, b.title, b.price, b.cover_image, b.stock_quantity,
            (c.quantity * b.price) as subtotal
            FROM cart c
            JOIN books b ON c.book_id = b.id
            WHERE c.user_id = ?
            ORDER BY c.added_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    $items = $stmt->fetchAll();

    $total = array_sum(array_column($items, 'subtotal'));

    return [
        'items' => $items,
        'total' => $total,
        'item_count' => count($items)
    ];
}

/**
 * Update cart item quantity
 */
function updateCartQuantity($cartId, $quantity) {
    global $pdo;

    try {
        if ($quantity <= 0) {
            return removeFromCart($cartId);
        }

        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $stmt->execute([$quantity, $cartId]);
        return ['status' => true, 'message' => 'Cart updated'];
    } catch (PDOException $e) {
        return ['status' => false, 'message' => 'Error updating cart'];
    }
}

/**
 * Remove item from cart
 */
function removeFromCart($cartId) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ?");
        $stmt->execute([$cartId]);
        return ['status' => true, 'message' => 'Item removed'];
    } catch (PDOException $e) {
        return ['status' => false, 'message' => 'Error removing item'];
    }
}

/**
 * Clear entire cart
 */
function clearCart($userId) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$userId]);
        return ['status' => true, 'message' => 'Cart cleared'];
    } catch (PDOException $e) {
        return ['status' => false, 'message' => 'Error clearing cart'];
    }
}

/**
 * Create order from cart
 */
function placeOrder($userId, $shippingAddress, $paymentMethod = 'COD') {
    global $pdo;

    try {
        $pdo->beginTransaction();

        // Get cart items
        $cart = getCartItems($userId);
        if (empty($cart['items'])) {
            throw new Exception('Cart is empty');
        }

        // Create order
        $orderNumber = 'ORD-' . time() . '-' . rand(1000, 9999);
        $stmt = $pdo->prepare("
            INSERT INTO orders (order_number, user_id, total_amount, shipping_address, 
                              payment_method, status, order_date)
            VALUES (?, ?, ?, ?, ?, 'pending', NOW())
        ");
        $stmt->execute([$orderNumber, $userId, $cart['total'], $shippingAddress, $paymentMethod]);
        $orderId = $pdo->lastInsertId();

        // Add order items
        $stmt = $pdo->prepare("
            INSERT INTO order_items (order_id, book_id, quantity, price)
            VALUES (?, ?, ?, ?)
        ");

        foreach ($cart['items'] as $item) {
            $stmt->execute([$orderId, $item['book_id'], $item['quantity'], $item['price']]);

            // Update book stock
            $updateStock = $pdo->prepare("UPDATE books SET stock_quantity = stock_quantity - ? WHERE id = ?");
            $updateStock->execute([$item['quantity'], $item['book_id']]);
        }

        // Clear cart
        clearCart($userId);

        // Auto-assign delivery agent (simple round-robin)
        assignDeliveryAgent($orderId);

        $pdo->commit();

        return [
            'status' => true,
            'message' => 'Order placed successfully',
            'order_number' => $orderNumber,
            'order_id' => $orderId
        ];

    } catch (Exception $e) {
        $pdo->rollBack();
        return ['status' => false, 'message' => $e->getMessage()];
    }
}

/**
 * Get user orders
 */
function getUserOrders($userId, $limit = 10) {
    global $pdo;

    $sql = "SELECT o.*, 
            COUNT(oi.id) as item_count,
            d.name as delivery_agent_name,
            del.status as delivery_status
            FROM orders o
            LEFT JOIN order_items oi ON o.id = oi.order_id
            LEFT JOIN deliveries del ON o.order_number = del.order_id
            LEFT JOIN delivery_agents da ON del.agent_id = da.id
            LEFT JOIN users d ON da.user_id = d.id
            WHERE o.user_id = ?
            GROUP BY o.id
            ORDER BY o.order_date DESC
            LIMIT $limit";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

/**
 * Get order details
 */
function getOrderDetails($orderId) {
    global $pdo;

    // Get order
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();

    if (!$order) return null;

    // Get order items
    $stmt = $pdo->prepare("
        SELECT oi.*, b.title, b.cover_image
        FROM order_items oi
        JOIN books b ON oi.book_id = b.id
        WHERE oi.order_id = ?
    ");
    $stmt->execute([$orderId]);
    $order['items'] = $stmt->fetchAll();

    return $order;
}

/**
 * Auto-assign delivery agent
 */
function assignDeliveryAgent($orderId) {
    global $pdo;

    // Get available delivery agent
    $stmt = $pdo->query("
        SELECT da.id FROM delivery_agents da
        WHERE da.status = 'available'
        ORDER BY da.total_deliveries ASC
        LIMIT 1
    ");
    $agent = $stmt->fetch();

    if ($agent) {
        // Get order details
        $orderStmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $orderStmt->execute([$orderId]);
        $order = $orderStmt->fetch();

        // Create delivery record
        $stmt = $pdo->prepare("
            INSERT INTO deliveries (order_id, agent_id, customer_name, customer_phone,
                                  delivery_address, pickup_address, status, assigned_at)
            VALUES (?, ?, ?, ?, ?, 'BookStore Warehouse', 'assigned', NOW())
        ");
        $stmt->execute([
            $order['order_number'],
            $agent['id'],
            $order['customer_name'] ?? 'Customer',
            $order['customer_phone'] ?? '',
            $order['shipping_address']
        ]);
    }
}

?>