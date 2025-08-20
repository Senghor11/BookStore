 
<?php
$conn = new mysqli("localhost", "root", "", "online_bookstoredb");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id = (int)$_GET['id'];
$sql = "SELECT b.*, GROUP_CONCAT(a.name SEPARATOR ', ') AS authors
        FROM books b
        LEFT JOIN book_authors ba ON b.id = ba.book_id
        LEFT JOIN authors a ON ba.author_id = a.id
        WHERE b.id = $id
        GROUP BY b.id";
$result = $conn->query($sql);
$book = $result->fetch_assoc();

include '../header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>View Book</h2>
    </div>
    <div class="card-body">
        <?php if ($book): ?>
            <p><strong>Title:</strong> <?= htmlspecialchars($book['title']) ?></p>
            <p><strong>Authors:</strong> <?= htmlspecialchars($book['authors']) ?></p>
            <p><strong>ISBN:</strong> <?= htmlspecialchars($book['isbn']) ?></p>
            <p><strong>Price:</strong> <?= htmlspecialchars($book['price']) ?></p>
            <a href="index.php" class="btn btn-secondary">Back</a>
        <?php else: ?>
            <div class="alert alert-danger">Book not found.</div>
        <?php endif; ?>
    </div>
</div>