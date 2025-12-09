<?php
/**
 * Review and Rating Functions
 */

require_once(__DIR__ . '/../config/database.php');

/**
 * Add review for a book
 */
function addReview($userId, $bookId, $rating, $comment) {
    global $pdo;

    try {
        // Check if user already reviewed this book
        $stmt = $pdo->prepare("SELECT id FROM reviews WHERE user_id = ? AND book_id = ?");
        $stmt->execute([$userId, $bookId]);

        if ($stmt->fetch()) {
            return ['status' => false, 'message' => 'You already reviewed this book. You can edit your review instead.'];
        }

        // Add review
        $stmt = $pdo->prepare("
            INSERT INTO reviews (user_id, book_id, rating, comment, created_at)
            VALUES (?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$userId, $bookId, $rating, $comment]);

        return ['status' => true, 'message' => 'Review added successfully'];
    } catch (PDOException $e) {
        return ['status' => false, 'message' => 'Error adding review'];
    }
}

/**
 * Update review
 */
function updateReview($reviewId, $userId, $rating, $comment) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            UPDATE reviews 
            SET rating = ?, comment = ?, updated_at = NOW()
            WHERE id = ? AND user_id = ?
        ");
        $stmt->execute([$rating, $comment, $reviewId, $userId]);

        return ['status' => true, 'message' => 'Review updated successfully'];
    } catch (PDOException $e) {
        return ['status' => false, 'message' => 'Error updating review'];
    }
}

/**
 * Delete review
 */
function deleteReview($reviewId, $userId) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ? AND user_id = ?");
        $stmt->execute([$reviewId, $userId]);

        return ['status' => true, 'message' => 'Review deleted successfully'];
    } catch (PDOException $e) {
        return ['status' => false, 'message' => 'Error deleting review'];
    }
}

/**
 * Get reviews for a book
 */
function getBookReviews($bookId, $limit = 10, $page = 1) {
    global $pdo;

    $offset = ($page - 1) * $limit;

    $sql = "SELECT r.*, u.name as user_name
            FROM reviews r
            JOIN users u ON r.user_id = u.id
            WHERE r.book_id = ?
            ORDER BY r.created_at DESC
            LIMIT $limit OFFSET $offset";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$bookId]);
    return $stmt->fetchAll();
}

/**
 * Get user's review for a book
 */
function getUserBookReview($userId, $bookId) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM reviews WHERE user_id = ? AND book_id = ?");
    $stmt->execute([$userId, $bookId]);
    return $stmt->fetch();
}

/**
 * Get average rating for a book
 */
function getBookRating($bookId) {
    global $pdo;

    $stmt = $pdo->prepare("
        SELECT 
            COALESCE(AVG(rating), 0) as avg_rating,
            COUNT(*) as review_count
        FROM reviews 
        WHERE book_id = ?
    ");
    $stmt->execute([$bookId]);
    return $stmt->fetch();
}

/**
 * Get all reviews by user
 */
function getUserReviews($userId) {
    global $pdo;

    $sql = "SELECT r.*, b.title, b.cover_image
            FROM reviews r
            JOIN books b ON r.book_id = b.id
            WHERE r.user_id = ?
            ORDER BY r.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

?>