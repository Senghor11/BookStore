
<?php
$conn = new mysqli("localhost", "root", "", "online_bookstoredb");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id = (int)$_GET['id'];
$sql = "SELECT * FROM authors WHERE id = $id";
$result = $conn->query($sql);
$author = $result->fetch_assoc();

include '../header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>View Author</h2>
    </div>
    <div class="card-body">
        <?php if ($author): ?>
            <p><strong>ID:</strong> <?= $author['id'] ?></p>
            <p><strong>Name:</strong> <?= htmlspecialchars($author['name']) ?></p>
            <a href="index.php" class="btn btn-secondary">Back</a>
        <?php else: ?>
            <div class="alert alert-danger">Author not found.</div>
        <?php endif; ?>
    </div>
</div>