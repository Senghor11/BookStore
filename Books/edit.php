< 
<?php
$conn = new mysqli("localhost", "root", "", "online_bookstoredb");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id = (int)$_GET['id'];
// Fetch book
$sql = "SELECT * FROM books WHERE id = $id";
$result = $conn->query($sql);
$book = $result->fetch_assoc();

// Fetch authors
$authors = $conn->query("SELECT id, name FROM authors");

// Fetch selected authors
$selected_authors = [];
$res = $conn->query("SELECT author_id FROM book_authors WHERE book_id = $id");
while($row = $res->fetch_assoc()) $selected_authors[] = $row['author_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title  = $conn->real_escape_string($_POST['title']);
    $isbn   = $conn->real_escape_string($_POST['isbn']);
    $price  = (float)$_POST['price'];
    $author_ids = $_POST['author_id'];

    $conn->begin_transaction();
    try {
        $sql = "UPDATE books SET title='$title', isbn='$isbn', price=$price WHERE id=$id";
        if (!$conn->query($sql)) throw new Exception($conn->error);

        $conn->query("DELETE FROM book_authors WHERE book_id=$id");
        foreach ($author_ids as $author_id) {
            $author_id = (int)$author_id;
            $sql = "INSERT INTO book_authors (book_id, author_id) VALUES ($id, $author_id)";
            if (!$conn->query($sql)) throw new Exception($conn->error);
        }
        $conn->commit();
        header("Location: index.php");
        exit;
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Error: " . $e->getMessage();
    }
}

include '../header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Edit Book</h2>
    </div>
    <div class="card-body">
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <?php if ($book): ?>
        <form method="post" action="">
            <div class="form-group">
                <label>Title:</label>
                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($book['title']) ?>" required>
            </div>
            <div class="form-group">
                <label>ISBN:</label>
                <input type="text" name="isbn" class="form-control" value="<?= htmlspecialchars($book['isbn']) ?>" required>
            </div>
            <div class="form-group">
                <label>Price:</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?= htmlspecialchars($book['price']) ?>" required>
            </div>
            <div class="form-group">
                <label>Authors:</label>
                <select name="author_id[]" class="form-control" multiple required>
                    <?php while($a = $authors->fetch_assoc()): ?>
                        <option value="<?= $a['id'] ?>" <?= in_array($a['id'], $selected_authors) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Book</button>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </form>
        <?php else: ?>
            <div class="alert alert-danger">Book not found.</div>
        <?php endif; ?>
    </div>
</div>