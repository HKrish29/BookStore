<?php
/**
 * Book Management Functions
 * Handles all book-related operations: CRUD, search, filter, pagination
 */

require_once(__DIR__ . '/../config/database.php');

/**
 * Get all books with pagination and filters
 * @param int $page Current page number
 * @param int $limit Items per page
 * @param array $filters Search and filter options
 * @return array Books and pagination info
 */
function getBooks($page = 1, $limit = 12, $filters = []) {
    global $pdo;

    $offset = ($page - 1) * $limit;
    $where = ['1=1'];
    $params = [];

    // Apply filters
    if (!empty($filters['search'])) {
        $where[] = "(title LIKE ? OR author LIKE ? OR description LIKE ?)";
        $searchTerm = '%' . $filters['search'] . '%';
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }

    if (!empty($filters['genre'])) {
        $where[] = "genre = ?";
        $params[] = $filters['genre'];
    }

    if (!empty($filters['author_id'])) {
        $where[] = "author_id = ?";
        $params[] = $filters['author_id'];
    }

    if (!empty($filters['publisher_id'])) {
        $where[] = "publisher_id = ?";
        $params[] = $filters['publisher_id'];
    }

    if (!empty($filters['min_price'])) {
        $where[] = "price >= ?";
        $params[] = $filters['min_price'];
    }

    if (!empty($filters['max_price'])) {
        $where[] = "price <= ?";
        $params[] = $filters['max_price'];
    }

    $whereClause = implode(' AND ', $where);

    // Get total count
    $countSql = "SELECT COUNT(*) FROM books WHERE $whereClause";
    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($params);
    $totalBooks = $countStmt->fetchColumn();

    // Get books
    $sql = "SELECT b.*, 
            COALESCE(AVG(r.rating), 0) as avg_rating,
            COUNT(r.id) as review_count
            FROM books b
            LEFT JOIN reviews r ON b.id = r.book_id
            WHERE $whereClause
            GROUP BY b.id
            ORDER BY b.created_at DESC
            LIMIT $limit OFFSET $offset";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $books = $stmt->fetchAll();

    return [
        'books' => $books,
        'total' => $totalBooks,
        'page' => $page,
        'limit' => $limit,
        'total_pages' => ceil($totalBooks / $limit)
    ];
}

/**
 * Get single book by ID
 */
function getBookById($id) {
    global $pdo;

    $sql = "SELECT b.*, 
            u_author.name as author_name,
            u_publisher.name as publisher_name,
            COALESCE(AVG(r.rating), 0) as avg_rating,
            COUNT(r.id) as review_count
            FROM books b
            LEFT JOIN users u_author ON b.author_id = u_author.id
            LEFT JOIN users u_publisher ON b.publisher_id = u_publisher.id
            LEFT JOIN reviews r ON b.id = r.book_id
            WHERE b.id = ?
            GROUP BY b.id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Add new book
 */
function addBook($data) {
    global $pdo;

    try {
        // Handle file upload
        $coverImage = null;
        if (!empty($_FILES['cover_image']['name'])) {
            $coverImage = uploadBookCover($_FILES['cover_image']);
        }

        $sql = "INSERT INTO books (title, author_id, publisher_id, isbn, genre, 
                description, price, stock_quantity, cover_image, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $data['title'],
            $data['author_id'],
            $data['publisher_id'],
            $data['isbn'],
            $data['genre'],
            $data['description'],
            $data['price'],
            $data['stock_quantity'],
            $coverImage
        ]);

        return ['status' => true, 'message' => 'Book added successfully', 'id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        return ['status' => false, 'message' => 'Error adding book: ' . $e->getMessage()];
    }
}

/**
 * Update book
 */
function updateBook($id, $data) {
    global $pdo;

    try {
        // Handle file upload if provided
        $coverImage = $data['current_cover'] ?? null;
        if (!empty($_FILES['cover_image']['name'])) {
            $coverImage = uploadBookCover($_FILES['cover_image']);
        }

        $sql = "UPDATE books SET 
                title = ?, author_id = ?, publisher_id = ?, isbn = ?, 
                genre = ?, description = ?, price = ?, stock_quantity = ?, 
                cover_image = ?, updated_at = NOW()
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $data['title'],
            $data['author_id'],
            $data['publisher_id'],
            $data['isbn'],
            $data['genre'],
            $data['description'],
            $data['price'],
            $data['stock_quantity'],
            $coverImage,
            $id
        ]);

        return ['status' => true, 'message' => 'Book updated successfully'];
    } catch (PDOException $e) {
        return ['status' => false, 'message' => 'Error updating book: ' . $e->getMessage()];
    }
}

/**
 * Delete book
 */
function deleteBook($id) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
        $stmt->execute([$id]);
        return ['status' => true, 'message' => 'Book deleted successfully'];
    } catch (PDOException $e) {
        return ['status' => false, 'message' => 'Error deleting book'];
    }
}

/**
 * Upload book cover
 */
function uploadBookCover($file) {
    $uploadDir = __DIR__ . '/../uploads/books/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('book_') . '.' . $extension;
    $filepath = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return 'uploads/books/' . $filename;
    }

    return null;
}

/**
 * Get all genres
 */
function getAllGenres() {
    global $pdo;
    $stmt = $pdo->query("SELECT DISTINCT genre FROM books ORDER BY genre");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

?>