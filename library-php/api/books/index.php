<?php
// api/books/index.php
require_once '../../config/session.php';
require_once '../../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$id     = $_GET['id'] ?? null;
$search = $_GET['search'] ?? '';

requireAuth(); // All book routes need login
$db = getDB();

// ── GET — list all / search ───────────────────────────────────
if ($method === 'GET' && !$id) {
    $like = "%$search%";
    $stmt = $db->prepare(
        'SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR category LIKE ? ORDER BY title'
    );
    $stmt->bind_param('sss', $like, $like, $like);
    $stmt->execute();
    $books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    respond($books);
}

// ── GET — single book ─────────────────────────────────────────
if ($method === 'GET' && $id) {
    $stmt = $db->prepare('SELECT * FROM books WHERE id=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $book = $stmt->get_result()->fetch_assoc();
    if (!$book) respond(['message' => 'Book not found.'], 404);
    respond($book);
}

// ── POST — add book (admin) ───────────────────────────────────
if ($method === 'POST') {
    requireAdmin();
    $body     = getBody();
    $title    = trim($body['title']    ?? '');
    $author   = trim($body['author']   ?? '');
    $isbn     = trim($body['isbn']     ?? '');
    $category = trim($body['category'] ?? 'General');
    $copies   = intval($body['total_copies'] ?? 1);

    if (!$title || !$author || !$isbn)
        respond(['message' => 'Title, author and ISBN are required.'], 400);

    $stmt = $db->prepare(
        'INSERT INTO books (title, author, isbn, category, total_copies, available_copies) VALUES (?,?,?,?,?,?)'
    );
    $stmt->bind_param('ssssi i', $title, $author, $isbn, $category, $copies, $copies);
    // fix bind — use correct types
    $stmt->close();
    $stmt = $db->prepare(
        'INSERT INTO books (title, author, isbn, category, total_copies, available_copies) VALUES (?,?,?,?,?,?)'
    );
    $stmt->bind_param('ssssii', $title, $author, $isbn, $category, $copies, $copies);

    if ($stmt->execute())
        respond(['message' => 'Book added successfully.', 'id' => $db->insert_id], 201);
    elseif ($db->errno === 1062)
        respond(['message' => 'A book with this ISBN already exists.'], 400);
    else
        respond(['message' => 'Failed to add book.'], 500);
}

// ── PUT — edit book (admin) ───────────────────────────────────
if ($method === 'PUT' && $id) {
    requireAdmin();
    $body     = getBody();
    $title    = trim($body['title']    ?? '');
    $author   = trim($body['author']   ?? '');
    $isbn     = trim($body['isbn']     ?? '');
    $category = trim($body['category'] ?? 'General');
    $copies   = intval($body['total_copies'] ?? 1);

    if (!$title || !$author || !$isbn)
        respond(['message' => 'Title, author and ISBN are required.'], 400);

    // Calculate new available copies (preserve borrowed count)
    $stmt = $db->prepare('SELECT total_copies, available_copies FROM books WHERE id=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $old = $stmt->get_result()->fetch_assoc();
    if (!$old) respond(['message' => 'Book not found.'], 404);

    $borrowed  = $old['total_copies'] - $old['available_copies'];
    $newAvail  = max(0, $copies - $borrowed);

    $stmt = $db->prepare(
        'UPDATE books SET title=?, author=?, isbn=?, category=?, total_copies=?, available_copies=? WHERE id=?'
    );
    $stmt->bind_param('ssssiis', $title, $author, $isbn, $category, $copies, $newAvail, $id);
    // fix types
    $stmt->close();
    $stmt = $db->prepare(
        'UPDATE books SET title=?, author=?, isbn=?, category=?, total_copies=?, available_copies=? WHERE id=?'
    );
    $stmt->bind_param('ssssiii', $title, $author, $isbn, $category, $copies, $newAvail, $id);

    if ($stmt->execute())
        respond(['message' => 'Book updated successfully.']);
    else
        respond(['message' => 'Failed to update book.'], 500);
}

// ── DELETE — delete book (admin) ──────────────────────────────
if ($method === 'DELETE' && $id) {
    requireAdmin();
    $stmt = $db->prepare('DELETE FROM books WHERE id=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    if ($stmt->affected_rows > 0)
        respond(['message' => 'Book deleted successfully.']);
    else
        respond(['message' => 'Book not found.'], 404);
}

respond(['message' => 'Invalid request.'], 400);
?>
