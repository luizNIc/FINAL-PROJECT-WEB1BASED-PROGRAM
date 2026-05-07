<?php
// api/borrowings/index.php
require_once '../../config/session.php';
require_once '../../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';
$id     = $_GET['id']     ?? null;

$user = requireAuth();
$db   = getDB();

// ── GET — list borrowings ─────────────────────────────────────
if ($method === 'GET') {
    if ($user['role'] === 'admin') {
        $result = $db->query(
            'SELECT b.*, u.full_name, u.reg_number, bk.title, bk.author
             FROM borrowings b
             JOIN users u  ON b.user_id = u.id
             JOIN books bk ON b.book_id = bk.id
             ORDER BY b.borrow_date DESC'
        );
    } else {
        $stmt = $db->prepare(
            'SELECT b.*, bk.title, bk.author, bk.isbn
             FROM borrowings b
             JOIN books bk ON b.book_id = bk.id
             WHERE b.user_id = ?
             ORDER BY b.borrow_date DESC'
        );
        $stmt->bind_param('i', $user['id']);
        $stmt->execute();
        $result = $stmt->get_result();
    }
    respond($result->fetch_all(MYSQLI_ASSOC));
}

// ── POST — borrow a book ──────────────────────────────────────
if ($method === 'POST' && $action === 'borrow') {
    $body    = getBody();
    $book_id = intval($body['book_id'] ?? 0);
    if (!$book_id) respond(['message' => 'Book ID is required.'], 400);

    // Check book exists and has copies
    $stmt = $db->prepare('SELECT * FROM books WHERE id=?');
    $stmt->bind_param('i', $book_id);
    $stmt->execute();
    $book = $stmt->get_result()->fetch_assoc();
    if (!$book) respond(['message' => 'Book not found.'], 404);
    if ($book['available_copies'] < 1) respond(['message' => 'No copies available for borrowing.'], 400);

    // Check student doesn't already have this book
    $stmt = $db->prepare(
        'SELECT id FROM borrowings WHERE user_id=? AND book_id=? AND status="borrowed"'
    );
    $stmt->bind_param('ii', $user['id'], $book_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0)
        respond(['message' => 'You already have this book borrowed.'], 400);

    // Due date = 14 days from now
    $due_date = date('Y-m-d', strtotime('+14 days'));

    // Insert borrowing record
    $stmt = $db->prepare('INSERT INTO borrowings (user_id, book_id, due_date) VALUES (?,?,?)');
    $stmt->bind_param('iis', $user['id'], $book_id, $due_date);
    if (!$stmt->execute()) respond(['message' => 'Failed to borrow book.'], 500);

    // Decrease available copies
    $db->query("UPDATE books SET available_copies = available_copies - 1 WHERE id = $book_id");

    respond(['message' => 'Book borrowed successfully! Due in 14 days.'], 201);
}

// ── PUT — return a book ───────────────────────────────────────
if ($method === 'PUT' && $action === 'return' && $id) {
    $stmt = $db->prepare('SELECT * FROM borrowings WHERE id=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $borrow = $stmt->get_result()->fetch_assoc();

    if (!$borrow) respond(['message' => 'Borrowing record not found.'], 404);
    if ($user['role'] === 'student' && $borrow['user_id'] != $user['id'])
        respond(['message' => 'You can only return your own books.'], 403);
    if ($borrow['status'] === 'returned')
        respond(['message' => 'This book has already been returned.'], 400);

    // Mark returned
    $stmt = $db->prepare('UPDATE borrowings SET status="returned", return_date=NOW() WHERE id=?');
    $stmt->bind_param('i', $id);
    if (!$stmt->execute()) respond(['message' => 'Failed to return book.'], 500);

    // Increase available copies
    $bid = $borrow['book_id'];
    $db->query("UPDATE books SET available_copies = available_copies + 1 WHERE id = $bid");

    respond(['message' => 'Book returned successfully.']);
}

respond(['message' => 'Invalid request.'], 400);
?>
